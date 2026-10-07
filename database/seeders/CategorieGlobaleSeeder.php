<?php

namespace Database\Seeders;

use App\Enums\TypeCategorie;
use App\Models\Categorie;
use Illuminate\Database\Seeder;

class CategorieGlobaleSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [

            [
                'nom' => 'Alimentation',
                'is_system' => false,
            ],

            [
                'nom' => 'Transport',
                'is_system' => false,
            ],

            [
                'nom' => 'Logement',
                'is_system' => false,
            ],

            [
                'nom' => 'Santé',
                'is_system' => false,
            ],

            [
                'nom' => 'Loisirs',
                'is_system' => false,
            ],

            [
                'nom' => 'Salaire',
                'is_system' => false,
            ],

            [
                'nom' => 'Éducation',
                'is_system' => false,
            ],

            [
                'nom' => 'Autre',
                'is_system' => false,
            ],

            [
                'nom' =>
                    Categorie::NOM_CATEGORIE_EPARGNE,

                'is_system' =>
                    true,
            ],

        ];


        foreach ($categories as $categorie) {

            Categorie::updateOrCreate(

                [
                    'nom' =>
                        $categorie['nom'],

                    'type' =>
                        TypeCategorie::GLOBALE->value,

                    'user_id' =>
                        null,
                ],

                [
                    'is_system' =>
                        $categorie['is_system'],
                ]

            );
        }
    }
}