<?php

namespace Tests\Feature;

use App\Enums\TypeCategorie;
use App\Enums\TypeTransaction;
use App\Models\Categorie;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransactionDateTest extends TestCase
{
    use RefreshDatabase;


    private function globalCategory(): Categorie
    {
        return Categorie::create([
            'nom' =>
                'Catégorie test date',

            'type' =>
                TypeCategorie::GLOBALE->value,

            'user_id' =>
                null,
        ]);
    }


    public function test_transaction_with_today_date_is_accepted(): void
    {
        $user =
            User::factory()->create([
                'solde' =>
                    '1000.000',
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
                            '100.000',

                        'date' =>
                            now()
                                ->toDateString(),

                        'type' =>
                            TypeTransaction::DEPENSE->value,

                        'categorie_id' =>
                            $categorie->id,

                        'description' =>
                            'Transaction aujourd hui',
                    ]
                );


        $response
            ->assertSessionHasNoErrors();


        $this->assertDatabaseHas(
            'transactions',
            [
                'description' =>
                    'Transaction aujourd hui',
            ]
        );
    }


    public function test_past_transaction_is_accepted(): void
    {
        $user =
            User::factory()->create([
                'solde' =>
                    '1000.000',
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
                            '100.000',

                        'date' =>
                            now()
                                ->subDay()
                                ->toDateString(),

                        'type' =>
                            TypeTransaction::DEPENSE->value,

                        'categorie_id' =>
                            $categorie->id,

                        'description' =>
                            'Transaction passée',
                    ]
                );


        $response
            ->assertSessionHasNoErrors();


        $this->assertDatabaseHas(
            'transactions',
            [
                'description' =>
                    'Transaction passée',
            ]
        );
    }


    public function test_future_transaction_is_rejected(): void
    {
        $user =
            User::factory()->create([
                'solde' =>
                    '1000.000',
            ]);


        $categorie =
            $this->globalCategory();


        $futureDate =
            now()
                ->addDay()
                ->toDateString();


        $response =
            $this
                ->actingAs($user)
                ->post(
                    route(
                        'transactions.store'
                    ),
                    [
                        'montant' =>
                            '100.000',

                        'date' =>
                            $futureDate,

                        'type' =>
                            TypeTransaction::DEPENSE->value,

                        'categorie_id' =>
                            $categorie->id,

                        'description' =>
                            'Transaction future',
                    ]
                );


        $response
            ->assertSessionHasErrors([
                'date',
            ]);


        /*
         * Très important :
         * aucune transaction future
         * ne doit être enregistrée.
         */
        $this->assertDatabaseMissing(
            'transactions',
            [
                'description' =>
                    'Transaction future',
            ]
        );
    }


    public function test_transaction_cannot_be_updated_to_future_date(): void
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
                        'Transaction actuelle',
                ]);


        $futureDate =
            now()
                ->addDay()
                ->toDateString();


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
                            '100.000',

                        'date' =>
                            $futureDate,

                        'type' =>
                            TypeTransaction::DEPENSE->value,

                        'categorie_id' =>
                            $categorie->id,

                        'description' =>
                            'Transaction modifiée',
                    ]
                );


        $response
            ->assertSessionHasErrors([
                'date',
            ]);


        /*
         * On vérifie que la date originale
         * est restée inchangée.
         */
        $transaction->refresh();


        $this->assertSame(
            now()->toDateString(),
            $transaction->date->toDateString()
        );
    }
}