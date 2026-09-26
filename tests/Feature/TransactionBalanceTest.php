<?php

namespace Tests\Feature;

use App\Enums\TypeCategorie;
use App\Enums\TypeTransaction;
use App\Models\Categorie;
use App\Models\User;
use App\Services\FinancialOverviewService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransactionBalanceTest extends TestCase
{
    use RefreshDatabase;


    private function globalCategory(): Categorie
    {
        return Categorie::create([
            'nom' =>
                'Catégorie test',

            'type' =>
                TypeCategorie::GLOBALE->value,

            'user_id' =>
                null,
        ]);
    }


    /**
     * Une dépense inférieure au solde
     * doit être acceptée.
     */
    public function test_expense_is_accepted_when_balance_is_sufficient(): void
    {
        $user =
            User::factory()->create([
                'solde' =>
                    '500.000',
            ]);


        $categorie =
            $this->globalCategory();


        $response =
            $this
                ->actingAs($user)
                ->post(
                    route(
                        'transactions.store'
                    ),
                    [
                        'montant' =>
                            '200.000',

                        'date' =>
                            now()
                                ->toDateString(),

                        'type' =>
                            TypeTransaction::DEPENSE->value,

                        'categorie_id' =>
                            $categorie->id,

                        'description' =>
                            'Courses',
                    ]
                );


        $response
            ->assertSessionHasNoErrors();


        $this->assertDatabaseHas(
            'transactions',
            [
                'user_id' =>
                    $user->id,

                'montant' =>
                    '200.000',
            ]
        );


        $solde =
            app(
                FinancialOverviewService::class
            )->currentBalance($user);


        $this->assertSame(
            '300.000',
            (string) $solde
        );
    }


    /**
     * Une dépense supérieure au solde
     * doit être refusée.
     */
    public function test_expense_is_rejected_when_balance_is_insufficient(): void
    {
        $user =
            User::factory()->create([
                'solde' =>
                    '500.000',
            ]);


        $categorie =
            $this->globalCategory();


        $response =
            $this
                ->actingAs($user)
                ->post(
                    route(
                        'transactions.store'
                    ),
                    [
                        'montant' =>
                            '700.000',

                        'date' =>
                            now()
                                ->toDateString(),

                        'type' =>
                            TypeTransaction::DEPENSE->value,

                        'categorie_id' =>
                            $categorie->id,

                        'description' =>
                            'Achat impossible',
                    ]
                );


        $response
            ->assertSessionHasErrors([
                'montant',
            ]);


        $this->assertDatabaseMissing(
            'transactions',
            [
                'description' =>
                    'Achat impossible',
            ]
        );
    }


    /**
     * Une dépense exactement égale au solde
     * doit être acceptée.
     */
    public function test_expense_equal_to_balance_is_accepted(): void
    {
        $user =
            User::factory()->create([
                'solde' =>
                    '500.000',
            ]);


        $categorie =
            $this->globalCategory();


        $this
            ->actingAs($user)
            ->post(
                route(
                    'transactions.store'
                ),
                [
                    'montant' =>
                        '500.000',

                    'date' =>
                        now()
                            ->toDateString(),

                    'type' =>
                        TypeTransaction::DEPENSE->value,

                    'categorie_id' =>
                        $categorie->id,

                    'description' =>
                        'Tout le solde',
                ]
            )
            ->assertSessionHasNoErrors();


        $solde =
            app(
                FinancialOverviewService::class
            )->currentBalance($user);


        $this->assertSame(
            '0.000',
            (string) $solde
        );
    }


    /**
     * Une modification ne peut pas
     * rendre le solde négatif.
     */
    public function test_transaction_update_is_rejected_when_new_balance_would_be_negative(): void
    {
        $user =
            User::factory()->create([
                'solde' =>
                    '500.000',
            ]);


        $categorie =
            $this->globalCategory();


        $transaction =
            $user
                ->transactions()
                ->create([
                    'montant' =>
                        '100.000',

                    'date' =>
                        now()
                            ->toDateString(),

                    'type' =>
                        TypeTransaction::DEPENSE->value,

                    'categorie_id' =>
                        $categorie->id,

                    'description' =>
                        'Courses',
                ]);


        /*
         * Solde actuel :
         *
         * 500 - 100 = 400
         *
         * Nouvelle situation :
         *
         * annuler 100
         * puis appliquer 600
         *
         * 500 - 600 = -100
         */
        $response =
            $this
                ->actingAs($user)
                ->put(
                    route(
                        'transactions.update',
                        $transaction->id
                    ),
                    [
                        'montant' =>
                            '600.000',

                        'date' =>
                            now()
                                ->toDateString(),

                        'type' =>
                            TypeTransaction::DEPENSE->value,

                        'categorie_id' =>
                            $categorie->id,

                        'description' =>
                            'Courses modifiées',
                    ]
                );


        $response
            ->assertSessionHasErrors([
                'montant',
            ]);


        $transaction->refresh();


        /*
         * L'ancienne valeur doit
         * être conservée.
         */
        $this->assertSame(
            '100.000',
            $transaction->montant
        );
    }


    /**
     * Supprimer un revenu doit être refusé
     * si cela produit un solde négatif.
     */
    public function test_revenue_cannot_be_deleted_if_balance_would_be_negative(): void
    {
        $user =
            User::factory()->create([
                'solde' =>
                    '0.000',
            ]);


        $categorie =
            $this->globalCategory();


        $revenu =
            $user
                ->transactions()
                ->create([
                    'montant' =>
                        '1000.000',

                    'date' =>
                        now()
                            ->toDateString(),

                    'type' =>
                        TypeTransaction::REVENU->value,

                    'categorie_id' =>
                        $categorie->id,

                    'description' =>
                        'Salaire',
                ]);


        $user
            ->transactions()
            ->create([
                'montant' =>
                    '800.000',

                'date' =>
                    now()
                        ->toDateString(),

                'type' =>
                    TypeTransaction::DEPENSE->value,

                'categorie_id' =>
                    $categorie->id,

                'description' =>
                    'Dépense',
            ]);


        /*
         * Avant suppression :
         *
         * 0 + 1000 - 800 = 200
         *
         * Si revenu supprimé :
         *
         * 0 - 800 = -800
         */
        $response =
            $this
                ->actingAs($user)
                ->delete(
                    route(
                        'transactions.destroy',
                        $revenu->id
                    )
                );


        $response
            ->assertSessionHasErrors([
                'transaction',
            ]);


        /*
         * Le revenu doit toujours
         * exister.
         */
        $this->assertDatabaseHas(
            'transactions',
            [
                'id' =>
                    $revenu->id,
            ]
        );
    }
}