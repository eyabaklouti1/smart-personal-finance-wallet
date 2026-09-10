<?php

namespace Database\Seeders;

use App\Enums\RoleEnum;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $password = config(
            'admin.password'
        );

        if (! $password) {
            throw new RuntimeException(
                'ADMIN_PASSWORD doit être défini dans le fichier .env.'
            );
        }

        User::updateOrCreate(
            [
                'email' => config(
                    'admin.email'
                ),
            ],
            [
                'nom' => config(
                    'admin.nom'
                ),

                'prenom' => config(
                    'admin.prenom'
                ),

                'password' => Hash::make(
                    $password
                ),

                'role' =>
                    RoleEnum::ADMINISTRATEUR,

                'revenu_mensuel' => null,

                'solde' => null,
            ]
        );
    }
}