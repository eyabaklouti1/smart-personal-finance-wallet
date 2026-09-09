<?php

namespace Database\Seeders;


use App\Enums\RoleEnum;
use App\Models\User;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::firstOrNew([
            'email' => 'bakloutie2@gmail.com',
        ]);

        $admin->nom = 'baklouti';
        $admin->prenom = 'eya';

        $admin->password = Hash::make('Admin123!');

        $admin->role = RoleEnum::ADMINISTRATEUR;

        $admin->revenu_mensuel = null;
        $admin->solde = null;

        $admin->save();
    }
}
