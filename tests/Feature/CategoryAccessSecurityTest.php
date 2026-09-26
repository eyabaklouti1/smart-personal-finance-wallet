<?php

namespace Tests\Feature;

use App\Enums\TypeCategorie;
use App\Enums\TypeTransaction;
use App\Models\Categorie;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryAccessSecurityTest extends TestCase
{
    use RefreshDatabase;


    /**
     * Une catégorie globale normale
     * doit être utilisable.
     */
    public function test_user_can_use_valid_global_category(): void
    {
        $user =
            User::factory()->create([
                'solde' =>
                    '1000.000',
            ]);


        $categorie =
            Categorie::create([
                'nom' =>
                    'Alimentation',

                'type' =>
                    TypeCategorie::GLOBALE->value,

                'user_id' =>
                    null,
            ]);


        $response =
            $this
                ->actingAs($user)
                ->post(
                    route(
                        'transactions.store'
                    ),
                    [
                        'description' =>
                            'Courses',

                        'montant' =>
                            '50.000',

                        'date' =>
                            now()
                                ->toDateString(),

                        'type' =>
                            TypeTransaction::DEPENSE->value,

                        'categorie_id' =>
                            $categorie->id,
                    ]
                );


        $response
            ->assertSessionHasNoErrors();


        $this->assertDatabaseHas(
            'transactions',
            [
                'user_id' =>
                    $user->id,

                'categorie_id' =>
                    $categorie->id,
            ]
        );
    }


    /**
     * Un utilisateur ne peut pas utiliser
     * la catégorie personnelle d'un autre.
     */
    public function test_user_cannot_use_another_users_personal_category(): void
    {
        $userA =
            User::factory()->create([
                'solde' =>
                    '1000.000',
            ]);


        $userB =
            User::factory()->create();


        $categorie =
            Categorie::create([
                'nom' =>
                    'Privée B',

                'type' =>
                    TypeCategorie::PERSONNALISEE->value,

                'user_id' =>
                    $userB->id,
            ]);


        $response =
            $this
                ->actingAs($userA)
                ->post(
                    route(
                        'transactions.store'
                    ),
                    [
                        'description' =>
                            'Tentative interdite',

                        'montant' =>
                            '50.000',

                        'date' =>
                            now()
                                ->toDateString(),

                        'type' =>
                            TypeTransaction::DEPENSE->value,

                        'categorie_id' =>
                            $categorie->id,
                    ]
                );


        /*
         * Selon ton FormRequest, cette tentative
         * peut être rejetée par validation
         * avant même d'arriver au Controller.
         */
        $response->assertSessionHasErrors([
            'categorie_id',
        ]);


        $this->assertDatabaseMissing(
            'transactions',
            [
                'description' =>
                    'Tentative interdite',
            ]
        );
    }


    /**
     * Une catégorie mal formée :
     *
     * type GLOBALE
     * mais user_id != NULL
     *
     * ne doit jamais être utilisable
     * comme catégorie globale.
     */
    public function test_global_category_with_user_owner_is_rejected(): void
    {
        $userA =
            User::factory()->create([
                'solde' =>
                    '1000.000',
            ]);


        $userB =
            User::factory()->create();


        /*
         * Donnée volontairement incohérente
         * pour tester notre protection.
         */
        $categorie =
            Categorie::create([
                'nom' =>
                    'Fausse globale',

                'type' =>
                    TypeCategorie::GLOBALE->value,

                'user_id' =>
                    $userB->id,
            ]);


        $response =
            $this
                ->actingAs($userA)
                ->post(
                    route(
                        'transactions.store'
                    ),
                    [
                        'description' =>
                            'Tentative fausse globale',

                        'montant' =>
                            '50.000',

                        'date' =>
                            now()
                                ->toDateString(),

                        'type' =>
                            TypeTransaction::DEPENSE->value,

                        'categorie_id' =>
                            $categorie->id,
                    ]
                );


        $response->assertSessionHasErrors([
            'categorie_id',
        ]);


        $this->assertDatabaseMissing(
            'transactions',
            [
                'description' =>
                    'Tentative fausse globale',
            ]
        );
    }


    /**
     * L'utilisateur peut utiliser
     * sa propre catégorie personnelle.
     */
    public function test_user_can_use_own_personal_category(): void
    {
        $user =
            User::factory()->create([
                'solde' =>
                    '1000.000',
            ]);


        $categorie =
            Categorie::create([
                'nom' =>
                    'Ma catégorie',

                'type' =>
                    TypeCategorie::PERSONNALISEE->value,

                'user_id' =>
                    $user->id,
            ]);


        $response =
            $this
                ->actingAs($user)
                ->post(
                    route(
                        'transactions.store'
                    ),
                    [
                        'description' =>
                            'Transaction personnelle',

                        'montant' =>
                            '50.000',

                        'date' =>
                            now()
                                ->toDateString(),

                        'type' =>
                            TypeTransaction::DEPENSE->value,

                        'categorie_id' =>
                            $categorie->id,
                    ]
                );


        $response
            ->assertSessionHasNoErrors();


        $this->assertDatabaseHas(
            'transactions',
            [
                'user_id' =>
                    $user->id,

                'categorie_id' =>
                    $categorie->id,
            ]
        );
    }
}