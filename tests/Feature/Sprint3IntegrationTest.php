<?php

namespace Tests\Feature;

use App\Enums\OrigineTransaction;
use App\Enums\RoleEnum;
use App\Enums\TypeCategorie;
use App\Enums\TypeTransaction;
use App\Models\Categorie;
use App\Models\User;
use App\Services\FinancialOverviewService;
use App\Services\ObjectifEpargneService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Sprint3IntegrationTest extends TestCase
{
    use RefreshDatabase;

    private function systemCategory(): Categorie
    {
        return Categorie::create([
            'nom' => Categorie::NOM_CATEGORIE_EPARGNE,

            'type' => TypeCategorie::GLOBALE->value,

            'user_id' => null,

            'is_system' => true,
        ]);
    }

    public function test_savings_changes_balance_but_not_real_expenses(): void
    {
        $this->systemCategory();

        $user =
            User::factory()->create([
                'solde' => '1000.000',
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
            '300.000'
        );

        $service =
            app(
                FinancialOverviewService::class
            );

        /*
         * Disponible :
         * 1000 - 300
         */
        $this->assertSame(
            '700.000',
            (string) $service
                ->currentBalance(
                    $user
                )
        );

        /*
         * Mais ce n'est pas une
         * dépense de consommation.
         */
        $overview =
            $service->getForUser(
                $user
            );

        $this->assertSame(
            '0.000',
            $overview['depenses']
        );
    }

    public function test_automatic_saving_transaction_cannot_be_edited(): void
    {
        $categorie =
            $this->systemCategory();

        $user =
            User::factory()->create([
                'solde' => '1000.000',
            ]);

        $objectif =
            $user
                ->objectifsEpargne()
                ->create([
                    'nom' => 'Voyage',

                    'montant_cible' => '2000.000',

                    'date_limite' => '2027-01-01',
                ]);

        $transaction =
            $user
                ->transactions()
                ->create([
                    'categorie_id' => $categorie->id,

                    'objectif_epargne_id' => $objectif->id,

                    'montant' => '100.000',

                    'date' => now()->toDateString(),

                    'type' => TypeTransaction::DEPENSE->value,

                    'origine' => OrigineTransaction::OBJECTIF_EPARGNE->value,

                    'description' => 'Objectif : Voyage',
                ]);

        $this
            ->actingAs($user)
            ->get(
                route(
                    'transactions.edit',
                    $transaction->id
                )
            )
            ->assertNotFound();
    }

    public function test_automatic_saving_transaction_cannot_be_deleted_manually(): void
    {
        $categorie =
            $this->systemCategory();

        $user =
            User::factory()->create([
                'solde' => '1000.000',
            ]);

        $objectif =
            $user
                ->objectifsEpargne()
                ->create([
                    'nom' => 'Voyage',

                    'montant_cible' => '2000.000',

                    'date_limite' => '2027-01-01',
                ]);

        $transaction =
            $user
                ->transactions()
                ->create([
                    'categorie_id' => $categorie->id,

                    'objectif_epargne_id' => $objectif->id,

                    'montant' => '100.000',

                    'date' => now()->toDateString(),

                    'type' => TypeTransaction::DEPENSE->value,

                    'origine' => OrigineTransaction::OBJECTIF_EPARGNE->value,

                    'description' => 'Objectif : Voyage',
                ]);

        $this
            ->actingAs($user)
            ->delete(
                route(
                    'transactions.destroy',
                    $transaction->id
                )
            )
            ->assertNotFound();

        $this->assertDatabaseHas(
            'transactions',
            [
                'id' => $transaction->id,

                'deleted_at' => null,
            ]
        );
    }

    public function test_system_category_cannot_be_used_for_manual_transaction(): void
    {
        $categorie =
            $this->systemCategory();

        $user =
            User::factory()->create([
                'solde' => '1000.000',
            ]);

        $this
            ->actingAs($user)
            ->post(
                route(
                    'transactions.store'
                ),
                [
                    'categorie_id' => $categorie->id,

                    'montant' => '100.000',

                    'date' => now()->toDateString(),

                    'type' => TypeTransaction::DEPENSE->value,

                    'description' => 'Tentative manuelle',
                ]
            )
            ->assertSessionHasErrors([
                'categorie_id',
            ]);
    }

    public function test_user_cannot_define_transaction_origin_manually(): void
    {
        $categorie =
            Categorie::create([
                'nom' => 'Alimentation test',

                'type' => TypeCategorie::GLOBALE->value,

                'user_id' => null,

                'is_system' => false,
            ]);

        $user =
            User::factory()->create([
                'solde' => '1000.000',
            ]);

        $this
            ->actingAs($user)
            ->post(
                route(
                    'transactions.store'
                ),
                [
                    'categorie_id' => $categorie->id,

                    'montant' => '100.000',

                    'date' => now()->toDateString(),

                    'type' => TypeTransaction::DEPENSE->value,

                    'description' => 'Test',

                    'origine' => OrigineTransaction::OBJECTIF_EPARGNE->value,
                ]
            )
            ->assertSessionHasErrors([
                'origine',
            ]);
    }

    public function test_admin_cannot_delete_system_category(): void
    {
        $categorie =
            $this->systemCategory();

        $admin =
            User::factory()->create([
                'role' => RoleEnum::ADMINISTRATEUR->value,
            ]);

        $this
            ->actingAs($admin)
            ->delete(
                route(
                    'admin.categories-globales.destroy',
                    $categorie->id
                )
            )
            ->assertForbidden();

        $this->assertDatabaseHas(
            'categories',
            [
                'id' => $categorie->id,

                'is_system' => true,
            ]
        );
    }
}
