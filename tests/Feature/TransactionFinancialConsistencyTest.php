<?php

namespace Tests\Feature;

use App\Enums\TypeCategorie;
use App\Enums\TypeTransaction;
use App\Models\Categorie;
use App\Models\User;
use App\Services\FinancialOverviewService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransactionFinancialConsistencyTest extends TestCase
{
    use RefreshDatabase;


    private function globalCategory(): Categorie
    {
        return Categorie::create([
            'nom' =>
                'Catégorie financière test',

            'type' =>
                TypeCategorie::GLOBALE->value,

            'user_id' =>
                null,
        ]);
    }


    /**
     * Ajouter un revenu doit
     * augmenter le solde disponible.
     */
    public function test_revenue_increases_available_balance(): void
    {
        $user =
            User::factory()->create([
                'solde' =>
                    '1000.000',
            ]);


        $categorie =
            $this->globalCategory();


        $this
            ->actingAs($user)
            ->post(
                route('transactions.store'),
                [
                    'description' =>
                        'Salaire',

                    'montant' =>
                        '500.125',

                    'date' =>
                        now()->toDateString(),

                    'type' =>
                        TypeTransaction::REVENU->value,

                    'categorie_id' =>
                        $categorie->id,
                ]
            )
            ->assertSessionHasNoErrors();


        $solde =
            app(
                FinancialOverviewService::class
            )->currentBalance($user);


        $this->assertSame(
            '1500.125',
            (string) $solde
        );
    }


    /**
     * Supprimer une dépense doit
     * restituer son montant au solde.
     */
    public function test_deleting_expense_restores_available_balance(): void
    {
        $user =
            User::factory()->create([
                'solde' =>
                    '1000.000',
            ]);


        $categorie =
            $this->globalCategory();


        $transaction =
            $user
                ->transactions()
                ->create([
                    'description' =>
                        'Courses',

                    'montant' =>
                        '250.125',

                    'date' =>
                        now()->toDateString(),

                    'type' =>
                        TypeTransaction::DEPENSE->value,

                    'categorie_id' =>
                        $categorie->id,
                ]);


        /*
         * Avant suppression :
         *
         * 1000.000 - 250.125
         * = 749.875
         */

        $soldeAvant =
            app(
                FinancialOverviewService::class
            )->currentBalance($user);


        $this->assertSame(
            '749.875',
            (string) $soldeAvant
        );


        /*
         * Suppression.
         */
        $this
            ->actingAs($user)
            ->delete(
                route(
                    'transactions.destroy',
                    $transaction->id
                )
            )
            ->assertSessionHasNoErrors();


        /*
         * Après suppression :
         *
         * la dépense n'existe plus
         * dans le calcul.
         *
         * Solde = 1000.000
         */
        $soldeApres =
            app(
                FinancialOverviewService::class
            )->currentBalance($user);


        $this->assertSame(
            '1000.000',
            (string) $soldeApres
        );
    }


    /**
     * Modifier le montant d'une dépense
     * doit recalculer correctement le solde.
     */
    public function test_updating_expense_recalculates_balance_correctly(): void
    {
        $user =
            User::factory()->create([
                'solde' =>
                    '1000.000',
            ]);


        $categorie =
            $this->globalCategory();


        $transaction =
            $user
                ->transactions()
                ->create([
                    'description' =>
                        'Courses',

                    'montant' =>
                        '100.000',

                    'date' =>
                        now()->toDateString(),

                    'type' =>
                        TypeTransaction::DEPENSE->value,

                    'categorie_id' =>
                        $categorie->id,
                ]);


        /*
         * Avant :
         *
         * 1000 - 100
         * = 900
         */

        $this
            ->actingAs($user)
            ->put(
                route(
                    'transactions.update',
                    $transaction->id
                ),
                [
                    'description' =>
                        'Courses modifiées',

                    'montant' =>
                        '250.000',

                    'date' =>
                        now()->toDateString(),

                    'type' =>
                        TypeTransaction::DEPENSE->value,

                    'categorie_id' =>
                        $categorie->id,
                ]
            )
            ->assertSessionHasNoErrors();


        /*
         * Après :
         *
         * 1000 - 250
         * = 750
         */

        $solde =
            app(
                FinancialOverviewService::class
            )->currentBalance($user);


        $this->assertSame(
            '750.000',
            (string) $solde
        );
    }


    /**
     * Transformer un revenu en dépense
     * doit recalculer correctement le solde.
     */
    public function test_changing_revenue_to_expense_recalculates_balance_correctly(): void
    {
        $user =
            User::factory()->create([
                'solde' =>
                    '1000.000',
            ]);


        $categorie =
            $this->globalCategory();


        $transaction =
            $user
                ->transactions()
                ->create([
                    'description' =>
                        'Opération',

                    'montant' =>
                        '100.000',

                    'date' =>
                        now()->toDateString(),

                    'type' =>
                        TypeTransaction::REVENU->value,

                    'categorie_id' =>
                        $categorie->id,
                ]);


        /*
         * Avant :
         *
         * 1000 + 100
         * = 1100
         */

        $soldeAvant =
            app(
                FinancialOverviewService::class
            )->currentBalance($user);


        $this->assertSame(
            '1100.000',
            (string) $soldeAvant
        );


        /*
         * Le revenu devient une dépense.
         */
        $this
            ->actingAs($user)
            ->put(
                route(
                    'transactions.update',
                    $transaction->id
                ),
                [
                    'description' =>
                        'Opération corrigée',

                    'montant' =>
                        '100.000',

                    'date' =>
                        now()->toDateString(),

                    'type' =>
                        TypeTransaction::DEPENSE->value,

                    'categorie_id' =>
                        $categorie->id,
                ]
            )
            ->assertSessionHasNoErrors();


        /*
         * Après :
         *
         * 1000 - 100
         * = 900
         *
         * et surtout pas 1000 ou 800.
         */

        $soldeApres =
            app(
                FinancialOverviewService::class
            )->currentBalance($user);


        $this->assertSame(
            '900.000',
            (string) $soldeApres
        );
    }


    /**
     * Modifier une dépense en revenu
     * doit aussi être cohérent.
     */
    public function test_changing_expense_to_revenue_recalculates_balance_correctly(): void
    {
        $user =
            User::factory()->create([
                'solde' =>
                    '1000.000',
            ]);


        $categorie =
            $this->globalCategory();


        $transaction =
            $user
                ->transactions()
                ->create([
                    'description' =>
                        'Erreur de saisie',

                    'montant' =>
                        '100.000',

                    'date' =>
                        now()->toDateString(),

                    'type' =>
                        TypeTransaction::DEPENSE->value,

                    'categorie_id' =>
                        $categorie->id,
                ]);


        /*
         * Avant :
         *
         * 1000 - 100
         * = 900
         */

        $this
            ->actingAs($user)
            ->put(
                route(
                    'transactions.update',
                    $transaction->id
                ),
                [
                    'description' =>
                        'Revenu corrigé',

                    'montant' =>
                        '100.000',

                    'date' =>
                        now()->toDateString(),

                    'type' =>
                        TypeTransaction::REVENU->value,

                    'categorie_id' =>
                        $categorie->id,
                ]
            )
            ->assertSessionHasNoErrors();


        /*
         * Après :
         *
         * 1000 + 100
         * = 1100
         */

        $solde =
            app(
                FinancialOverviewService::class
            )->currentBalance($user);


        $this->assertSame(
            '1100.000',
            (string) $solde
        );
    }


    /**
     * Les millimes doivent être conservés
     * après plusieurs opérations.
     */
    public function test_multiple_transactions_keep_exact_three_decimal_precision(): void
    {
        $user =
            User::factory()->create([
                'solde' =>
                    '1000.125',
            ]);


        $categorie =
            $this->globalCategory();


        /*
         * + 500.250
         */
        $user
            ->transactions()
            ->create([
                'description' =>
                    'Revenu précis',

                'montant' =>
                    '500.250',

                'date' =>
                    now()->toDateString(),

                'type' =>
                    TypeTransaction::REVENU->value,

                'categorie_id' =>
                    $categorie->id,
            ]);


        /*
         * - 100.111
         */
        $user
            ->transactions()
            ->create([
                'description' =>
                    'Dépense 1',

                'montant' =>
                    '100.111',

                'date' =>
                    now()->toDateString(),

                'type' =>
                    TypeTransaction::DEPENSE->value,

                'categorie_id' =>
                    $categorie->id,
            ]);


        /*
         * - 50.014
         */
        $user
            ->transactions()
            ->create([
                'description' =>
                    'Dépense 2',

                'montant' =>
                    '50.014',

                'date' =>
                    now()->toDateString(),

                'type' =>
                    TypeTransaction::DEPENSE->value,

                'categorie_id' =>
                    $categorie->id,
            ]);


        /*
         * Calcul :
         *
         * 1000.125
         * +500.250
         * -100.111
         * - 50.014
         * --------
         * 1350.250
         */

        $solde =
            app(
                FinancialOverviewService::class
            )->currentBalance($user);


        $this->assertSame(
            '1350.250',
            (string) $solde
        );
    }
}