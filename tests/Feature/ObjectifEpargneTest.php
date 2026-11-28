<?php

namespace Tests\Feature;

use App\Enums\OrigineTransaction;
use App\Enums\TypeCategorie;
use App\Enums\TypeTransaction;
use App\Models\Categorie;
use App\Models\User;
use App\Services\FinancialOverviewService;
use App\Services\ObjectifEpargneService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ObjectifEpargneTest extends TestCase
{
    use RefreshDatabase;

    private function categorieSysteme(): Categorie
    {
        return Categorie::create([
            'nom' => Categorie::NOM_CATEGORIE_EPARGNE,

            'type' => TypeCategorie::GLOBALE->value,

            'user_id' => null,

            'is_system' => true,
        ]);
    }

    public function test_creation_of_goal_does_not_change_balance(): void
    {
        $user =
            User::factory()->create([
                'solde' => '1500.000',
            ]);

        $this
            ->actingAs($user)
            ->post(
                route(
                    'objectifs-epargne.store'
                ),
                [
                    'nom' => 'PC Gaming',

                    'montant_cible' => '2000.000',

                    'date_limite' => '2026-12-31',
                ]
            )
            ->assertSessionHasNoErrors();

        $objectif =
            $user
                ->objectifsEpargne()
                ->firstOrFail();

        $this->assertSame(
            '0.000',
            $objectif->montant_actuel
        );

        $solde =
            app(
                FinancialOverviewService::class
            )->currentBalance(
                $user
            );

        $this->assertSame(
            '1500.000',
            (string) $solde
        );
    }

    public function test_saving_creates_automatic_expense(): void
    {
        $this->categorieSysteme();

        $user =
            User::factory()->create([
                'solde' => '1500.000',
            ]);

        $objectif =
            $user
                ->objectifsEpargne()
                ->create([
                    'nom' => 'PC Gaming',

                    'montant_cible' => '2000.000',

                    'date_limite' => '2026-12-31',
                ]);

        $this
            ->actingAs($user)
            ->post(
                route(
                    'objectifs-epargne.epargner',
                    $objectif->id
                ),
                [
                    'montant' => '300.000',
                ]
            )
            ->assertSessionHasNoErrors();

        $objectif->refresh();

        $this->assertSame(
            '300.000',
            $objectif->montant_actuel
        );

        $transaction =
            $user
                ->transactions()
                ->latest('id')
                ->firstOrFail();

        $this->assertSame(
            TypeTransaction::DEPENSE,
            $transaction->type
        );

        $this->assertSame(
            OrigineTransaction::OBJECTIF_EPARGNE,
            $transaction->origine
        );

        $this->assertSame(
            $objectif->id,
            $transaction->objectif_epargne_id
        );

        $solde =
            app(
                FinancialOverviewService::class
            )->currentBalance(
                $user
            );

        $this->assertSame(
            '1200.000',
            (string) $solde
        );
    }

    public function test_saving_is_rejected_when_balance_is_insufficient(): void
    {
        $this->categorieSysteme();

        $user =
            User::factory()->create([
                'solde' => '100.000',
            ]);

        $objectif =
            $user
                ->objectifsEpargne()
                ->create([
                    'nom' => 'Voyage',

                    'montant_cible' => '1000.000',

                    'date_limite' => '2027-01-01',
                ]);

        $this
            ->actingAs($user)
            ->post(
                route(
                    'objectifs-epargne.epargner',
                    $objectif->id
                ),
                [
                    'montant' => '200.000',
                ]
            )
            ->assertSessionHasErrors([
                'montant',
            ]);

        $this->assertSame(
            '0.000',
            $objectif
                ->refresh()
                ->montant_actuel
        );

        $this->assertDatabaseCount(
            'transactions',
            0
        );
    }

    public function test_withdrawal_creates_automatic_income(): void
    {
        $this->categorieSysteme();

        $user =
            User::factory()->create([
                'solde' => '1500.000',
            ]);

        $objectif =
            $user
                ->objectifsEpargne()
                ->create([
                    'nom' => 'PC Gaming',

                    'montant_cible' => '2000.000',

                    'date_limite' => '2026-12-31',
                ]);

        $service =
            app(
                ObjectifEpargneService::class
            );

        $service->epargner(
            $user,
            $objectif,
            '300.000'
        );

        $this
            ->actingAs($user)
            ->post(
                route(
                    'objectifs-epargne.retirer',
                    $objectif->id
                ),
                [
                    'montant' => '100.000',
                ]
            )
            ->assertSessionHasNoErrors();

        $objectif->refresh();

        $this->assertSame(
            '200.000',
            $objectif->montant_actuel
        );

        $transaction =
            $user
                ->transactions()
                ->latest('id')
                ->firstOrFail();

        $this->assertSame(
            TypeTransaction::REVENU,
            $transaction->type
        );

        $this->assertSame(
            OrigineTransaction::OBJECTIF_EPARGNE,
            $transaction->origine
        );

        $solde =
            app(
                FinancialOverviewService::class
            )->currentBalance(
                $user
            );

        $this->assertSame(
            '1300.000',
            (string) $solde
        );
    }

    public function test_user_cannot_withdraw_more_than_saved(): void
    {
        $this->categorieSysteme();

        $user =
            User::factory()->create([
                'solde' => '1500.000',
            ]);

        $objectif =
            $user
                ->objectifsEpargne()
                ->create([
                    'nom' => 'Voyage',

                    'montant_cible' => '2000.000',

                    'date_limite' => '2027-01-01',
                ]);

        app(
            ObjectifEpargneService::class
        )->epargner(
            $user,
            $objectif,
            '100.000'
        );

        $this
            ->actingAs($user)
            ->post(
                route(
                    'objectifs-epargne.retirer',
                    $objectif->id
                ),
                [
                    'montant' => '200.000',
                ]
            )
            ->assertSessionHasErrors([
                'montant',
            ]);

        $this->assertSame(
            '100.000',
            $objectif
                ->refresh()
                ->montant_actuel
        );
    }

    public function test_deleting_goal_returns_remaining_money(): void
    {
        $this->categorieSysteme();

        $user =
            User::factory()->create([
                'solde' => '1500.000',
            ]);

        $objectif =
            $user
                ->objectifsEpargne()
                ->create([
                    'nom' => 'PC Gaming',

                    'montant_cible' => '2000.000',

                    'date_limite' => '2026-12-31',
                ]);

        app(
            ObjectifEpargneService::class
        )->epargner(
            $user,
            $objectif,
            '300.000'
        );

        /*
         * Solde = 1200
         */
        $this
            ->actingAs($user)
            ->delete(
                route(
                    'objectifs-epargne.destroy',
                    $objectif->id
                )
            )
            ->assertSessionHasNoErrors();

        $this->assertSoftDeleted(
            'objectifs_epargne',
            [
                'id' => $objectif->id,
            ]
        );

        /*
         * 1500 - 300 + 300 = 1500
         */
        $solde =
            app(
                FinancialOverviewService::class
            )->currentBalance(
                $user
            );

        $this->assertSame(
            '1500.000',
            (string) $solde
        );
    }

    public function test_current_amount_cannot_be_modified_directly(): void
    {
        $user =
            User::factory()->create();

        $objectif =
            $user
                ->objectifsEpargne()
                ->create([
                    'nom' => 'Projet',

                    'montant_cible' => '1000.000',

                    'date_limite' => '2027-01-01',
                ]);

        $this
            ->actingAs($user)
            ->put(
                route(
                    'objectifs-epargne.update',
                    $objectif->id
                ),
                [
                    'nom' => 'Projet',

                    'montant_cible' => '1000.000',

                    'date_limite' => '2027-01-01',

                    'montant_actuel' => '999.000',
                ]
            )
            ->assertSessionHasErrors([
                'montant_actuel',
            ]);

        $this->assertSame(
            '0.000',
            $objectif
                ->refresh()
                ->montant_actuel
        );
    }

    public function test_goal_progression_and_reached_state_are_calculated(): void
    {
        $user =
            User::factory()->create();

        $objectif =
            $user
                ->objectifsEpargne()
                ->create([
                    'nom' => 'PC Gaming',

                    'montant_cible' => '2000.000',

                    'date_limite' => '2026-12-31',
                ]);

        $objectif
            ->forceFill([
                'montant_actuel' => '300.000',
            ])
            ->save();

        $service =
            app(
                ObjectifEpargneService::class
            );

        /*
         * 300 / 2000 × 100 = 15 %
         */
        $this->assertSame(
            '15.00',
            $service->progression(
                $objectif
            )
        );

        $this->assertFalse(
            $service->estAtteint(
                $objectif
            )
        );

        /*
         * Objectif atteint.
         */
        $objectif
            ->forceFill([
                'montant_actuel' => '2000.000',
            ])
            ->save();

        $objectif->refresh();

        $this->assertSame(
            '100.00',
            $service->progression(
                $objectif
            )
        );

        $this->assertTrue(
            $service->estAtteint(
                $objectif
            )
        );
    }
    public function test_user_can_view_own_goal_details(): void
{
    $user =
        User::factory()->create();

    $objectif =
        $user
            ->objectifsEpargne()
            ->create([
                'nom' =>
                    'PC Gaming',

                'montant_cible' =>
                    '2000.000',

                'date_limite' =>
                    '2026-12-31',
            ]);


    $this
        ->actingAs($user)
        ->get(
            route(
                'objectifs-epargne.show',
                $objectif->id
            )
        )
        ->assertOk()
        ->assertSee(
            'PC Gaming'
        )
        ->assertSee(
            'Historique des mouvements'
        );
}

public function test_user_cannot_view_another_users_goal(): void
{
    $user =
        User::factory()->create();

    $otherUser =
        User::factory()->create();


    $objectif =
        $otherUser
            ->objectifsEpargne()
            ->create([
                'nom' =>
                    'Objectif privé',

                'montant_cible' =>
                    '2000.000',

                'date_limite' =>
                    '2026-12-31',
            ]);


    $this
        ->actingAs($user)
        ->get(
            route(
                'objectifs-epargne.show',
                $objectif->id
            )
        )
        ->assertNotFound();
}
}
