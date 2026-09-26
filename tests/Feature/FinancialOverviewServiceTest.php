<?php

namespace Tests\Feature;

use App\Enums\TypeCategorie;
use App\Enums\TypeTransaction;
use App\Models\Categorie;
use App\Models\User;
use App\Services\FinancialOverviewService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FinancialOverviewServiceTest extends TestCase
{
    use RefreshDatabase;


    public function test_financial_overview_keeps_exact_decimal_precision(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Utilisateur
        |--------------------------------------------------------------------------
        */

        $user =
            User::factory()->create([
                'solde' =>
                    '1000.125',
            ]);


        /*
        |--------------------------------------------------------------------------
        | Catégorie
        |--------------------------------------------------------------------------
        */

        $categorie =
            Categorie::create([
                'nom' =>
                    'Test précision',

                'type' =>
                    TypeCategorie::GLOBALE->value,

                'user_id' =>
                    null,
            ]);


        /*
        |--------------------------------------------------------------------------
        | Revenu
        |--------------------------------------------------------------------------
        */

        $user
            ->transactions()
            ->create([
                'categorie_id' =>
                    $categorie->id,

                'montant' =>
                    '0.111',

                'date' =>
                    now()->toDateString(),

                'type' =>
                    TypeTransaction::REVENU->value,

                'description' =>
                    'Revenu test',
            ]);


        /*
        |--------------------------------------------------------------------------
        | Dépense
        |--------------------------------------------------------------------------
        */

        $user
            ->transactions()
            ->create([
                'categorie_id' =>
                    $categorie->id,

                'montant' =>
                    '0.222',

                'date' =>
                    now()->toDateString(),

                'type' =>
                    TypeTransaction::DEPENSE->value,

                'description' =>
                    'Dépense test',
            ]);


        /*
        |--------------------------------------------------------------------------
        | Calcul
        |--------------------------------------------------------------------------
        */

        $overview =
            app(
                FinancialOverviewService::class
            )->getForUser($user);


        /*
        |--------------------------------------------------------------------------
        | Vérifications
        |--------------------------------------------------------------------------
        |
        | 1000.125
        | +    0.111
        | -    0.222
        | ----------
        | 1000.014
        |
        */

        $this->assertSame(
            '1000.014',
            $overview['solde']
        );


        $this->assertSame(
            '0.111',
            $overview['revenus']
        );


        $this->assertSame(
            '0.222',
            $overview['depenses']
        );
    }
}