<?php

namespace Database\Factories;

use App\Enums\RoleEnum;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'nom' => fake()->lastName(),

            'prenom' => fake()->firstName(),

            'email' => fake()
                ->unique()
                ->safeEmail(),

            'email_verified_at' => now(),

            // Le cast hashed du modèle User assure le hachage.
            'password' => static::$password ??= 'password',

            // Rôle au format tableau JSON.
            'role' => [
                RoleEnum::UTILISATEUR->value,
            ],

            'is_active' => true,

            'revenu_mensuel' => 2500,

            'solde' => 0,

            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indiquer que l'adresse email n'est pas vérifiée.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    /**
     * Indiquer que le compte est suspendu.
     */
    public function suspended(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
            'suspended_at' => now(),
        ]);
    }
}
