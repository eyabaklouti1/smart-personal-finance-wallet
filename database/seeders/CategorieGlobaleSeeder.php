<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;


use App\Enums\TypeCategorie;
use App\Models\Categorie;


class CategorieGlobaleSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Alimentation',
            'Transport',
            'Logement',
            'Santé',
            'Loisirs',
            'Salaire',
            'Éducation',
            'Autre',
        ];

        foreach ($categories as $nom) {
            Categorie::firstOrCreate([
                'nom' => $nom,
                'type' => TypeCategorie::GLOBALE->value,
                'user_id' => null,
            ]);
        }
    }
}
