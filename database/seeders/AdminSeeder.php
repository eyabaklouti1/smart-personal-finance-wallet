<?php

namespace Database\Seeders;

use App\Enums\RoleEnum;
use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('admin.email');
        $password = config('admin.password');

        if (! $email || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new RuntimeException(
                'ADMIN_EMAIL doit contenir une adresse email valide.'
            );
        }

        if (! $password) {
            throw new RuntimeException(
                'ADMIN_PASSWORD doit être défini dans le fichier .env.'
            );
        }

        User::firstOrCreate(
            [
                'email' => $email,
            ],
            [
                'nom' => config('admin.nom'),

                'prenom' => config('admin.prenom'),

                'password' => $password,

                // Rôle administrateur au format JSON.
                'role' => [
                    RoleEnum::ADMINISTRATEUR->value,
                ],

                'revenu_mensuel' => null,

                'solde' => null,

                'is_active' => true,
            ]
        );
    }
}
