<?php

namespace Tests\Feature;

use App\Enums\TypeCategorie;
use App\Enums\TypeTransaction;
use App\Models\Categorie;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransactionTest extends TestCase
{
    use RefreshDatabase;


    public function test_transaction_amount_keeps_three_decimals(): void
    {
        $user =
            User::factory()->create([
                'solde' =>
                    '1000.000',
            ]);


        $categorie =
            Categorie::create([
                'nom' =>
                    'Test',

                'type' =>
                    TypeCategorie::GLOBALE->value,

                'user_id' =>
                    null,
            ]);


        $transaction =
            $user
                ->transactions()
                ->create([
                    'categorie_id' =>
                        $categorie->id,

                    'montant' =>
                        '10.125',

                    'date' =>
                        now()->toDateString(),

                    'type' =>
                        TypeTransaction::DEPENSE->value,

                    'description' =>
                        'Test précision',
                ]);


        $transaction->refresh();


        $this->assertSame(
            '10.125',
            $transaction->montant
        );
    }
}