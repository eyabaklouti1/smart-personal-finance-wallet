<?php

namespace Tests\Feature;

use App\Enums\OrigineTransaction;
use App\Enums\TypeCategorie;
use App\Enums\TypeTransaction;
use App\Models\Categorie;
use App\Models\User;
use App\Services\BudgetService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BudgetTest extends TestCase
{
    use RefreshDatabase;


    private function categorie(): Categorie
    {
        return Categorie::create([
            'nom' =>
                'Alimentation test',

            'type' =>
                TypeCategorie::GLOBALE->value,

            'user_id' =>
                null,

            'is_system' =>
                false,
        ]);
    }


    public function test_user_can_create_budget(): void
    {
        $user =
            User::factory()->create();


        $categorie =
            $this->categorie();


        $this
            ->actingAs($user)
            ->post(
                route('budgets.store'),
                [
                    'categorie_id' =>
                        $categorie->id,

                    'montant_limite' =>
                        '500.000',

                    'mois' =>
                        '2026-10',
                ]
            )
            ->assertSessionHasNoErrors();


        $this->assertDatabaseHas(
            'budgets',
            [
                'user_id' =>
                    $user->id,

                'categorie_id' =>
                    $categorie->id,

                'mois' =>
                    '2026-10',
            ]
        );
    }


    public function test_duplicate_budget_is_rejected(): void
    {
        $user =
            User::factory()->create();


        $categorie =
            $this->categorie();


        $user
            ->budgets()
            ->create([
                'categorie_id' =>
                    $categorie->id,

                'montant_limite' =>
                    '500.000',

                'mois' =>
                    '2026-10',
            ]);


        $this
            ->actingAs($user)
            ->post(
                route('budgets.store'),
                [
                    'categorie_id' =>
                        $categorie->id,

                    'montant_limite' =>
                        '700.000',

                    'mois' =>
                        '2026-10',
                ]
            )
            ->assertSessionHasErrors([
                'categorie_id',
            ]);
    }


    public function test_budget_does_not_change_balance(): void
    {
        $user =
            User::factory()->create([
                'solde' =>
                    '1000.000',
            ]);


        $categorie =
            $this->categorie();


        $this
            ->actingAs($user)
            ->post(
                route('budgets.store'),
                [
                    'categorie_id' =>
                        $categorie->id,

                    'montant_limite' =>
                        '500.000',

                    'mois' =>
                        '2026-10',
                ]
            );


        $this->assertSame(
            '1000.000',
            (string) app(
                \App\Services\FinancialOverviewService::class
            )->currentBalance(
                $user
            )
        );
    }


    public function test_budget_calculates_manual_expenses_only(): void
    {
        $user =
            User::factory()->create();


        $categorie =
            $this->categorie();


        $budget =
            $user
                ->budgets()
                ->create([
                    'categorie_id' =>
                        $categorie->id,

                    'montant_limite' =>
                        '500.000',

                    'mois' =>
                        '2026-10',
                ]);


        /*
         * Dépense réelle :
         * compte dans le budget.
         */
        $user
            ->transactions()
            ->create([
                'categorie_id' =>
                    $categorie->id,

                'montant' =>
                    '100.000',

                'date' =>
                    '2026-10-05',

                'type' =>
                    TypeTransaction::DEPENSE->value,

                'origine' =>
                    OrigineTransaction::MANUELLE->value,

                'description' =>
                    'Courses',
            ]);


        /*
         * Épargne :
         * ne doit PAS compter.
         */
        $user
            ->transactions()
            ->create([
                'categorie_id' =>
                    $categorie->id,

                'montant' =>
                    '200.000',

                'date' =>
                    '2026-10-06',

                'type' =>
                    TypeTransaction::DEPENSE->value,

                'origine' =>
                    OrigineTransaction::OBJECTIF_EPARGNE->value,

                'description' =>
                    'Épargne test',
            ]);


        $indicateurs =
            app(
                BudgetService::class
            )->indicators(
                $budget
            );


        $this->assertSame(
            '100.000',
            $indicateurs[
                'montant_utilise'
            ]
        );


        $this->assertSame(
            '400.000',
            $indicateurs[
                'montant_restant'
            ]
        );


        $this->assertSame(
            '20.00',
            $indicateurs[
                'progression'
            ]
        );
    }


    public function test_budget_overrun_is_detected(): void
    {
        $user =
            User::factory()->create();


        $categorie =
            $this->categorie();


        $budget =
            $user
                ->budgets()
                ->create([
                    'categorie_id' =>
                        $categorie->id,

                    'montant_limite' =>
                        '500.000',

                    'mois' =>
                        '2026-10',
                ]);


        $user
            ->transactions()
            ->create([
                'categorie_id' =>
                    $categorie->id,

                'montant' =>
                    '600.000',

                'date' =>
                    '2026-10-15',

                'type' =>
                    TypeTransaction::DEPENSE->value,

                'origine' =>
                    OrigineTransaction::MANUELLE->value,

                'description' =>
                    'Dépassement test',
            ]);


        $indicateurs =
            app(
                BudgetService::class
            )->indicators(
                $budget
            );


        $this->assertTrue(
            $indicateurs[
                'est_depasse'
            ]
        );


        $this->assertSame(
            '100.000',
            $indicateurs[
                'depassement'
            ]
        );
    }


    public function test_user_cannot_delete_another_users_budget(): void
    {
        $user1 =
            User::factory()->create();


        $user2 =
            User::factory()->create();


        $categorie =
            $this->categorie();


        $budget =
            $user1
                ->budgets()
                ->create([
                    'categorie_id' =>
                        $categorie->id,

                    'montant_limite' =>
                        '500.000',

                    'mois' =>
                        '2026-10',
                ]);


        $this
            ->actingAs($user2)
            ->delete(
                route(
                    'budgets.destroy',
                    $budget->id
                )
            )
            ->assertNotFound();
    }


    public function test_deleting_budget_uses_soft_delete(): void
    {
        $user =
            User::factory()->create();


        $categorie =
            $this->categorie();


        $budget =
            $user
                ->budgets()
                ->create([
                    'categorie_id' =>
                        $categorie->id,

                    'montant_limite' =>
                        '500.000',

                    'mois' =>
                        '2026-10',
                ]);


        $this
            ->actingAs($user)
            ->delete(
                route(
                    'budgets.destroy',
                    $budget->id
                )
            )
            ->assertSessionHasNoErrors();


        $this->assertSoftDeleted(
            'budgets',
            [
                'id' =>
                    $budget->id,
            ]
        );
    }
}