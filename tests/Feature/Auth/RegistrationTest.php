<?php

namespace Tests\Feature\Auth;

use App\Enums\RoleEnum;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Vérifie que la page d'inscription est accessible.
     */
    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    /**
     * Vérifie qu'un nouvel utilisateur peut s'inscrire.
     */
    public function test_new_users_can_register(): void
    {
        $response = $this->post('/register', [
            'nom' => 'mahdi',
            'prenom' => 'baklouti',
            'email' => 'test@example.com',
            'revenu_mensuel' => 250,
            'solde' => 50,
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        // Vérifie que l'utilisateur est connecté
        $this->assertAuthenticated();

        // Vérifie la redirection vers le dashboard
        $response->assertRedirect(
            route('dashboard', absolute: false)
        );

        // Vérifie les informations enregistrées en base
        $this->assertDatabaseHas('users', [
            'nom' => 'mahdi',
            'prenom' => 'baklouti',
            'email' => 'test@example.com',
            'role' => json_encode([
                RoleEnum::UTILISATEUR->value
            ]),
            'revenu_mensuel' => 250,
            'solde' => 50,
        ]);
    }

    /**
     * Vérifie qu'un utilisateur ne peut pas
     * s'inscrire en tant qu'administrateur.
     */
    public function test_user_cannot_register_as_administrator(): void
    {
        $response = $this->post('/register', [
            'nom' => 'Test',
            'prenom' => 'Utilisateur',
            'email' => 'user@example.com',
            'revenu_mensuel' => 2000,
            'solde' => 500,
            'password' => 'password',
            'password_confirmation' => 'password',

            // Tentative malveillante
            'role' => 'administrateur',
        ]);

        // Vérifie que le compte est connecté
        $this->assertAuthenticated();

        // Vérifie la redirection
        $response->assertRedirect(
            route('dashboard', absolute: false)
        );

        // Le compte doit quand même être utilisateur
        $this->assertDatabaseHas('users', [
            'email' => 'user@example.com',
            'role' => json_encode([
            RoleEnum::UTILISATEUR->value
        ]),
        ]);

        // Il ne doit jamais devenir administrateur
        $this->assertDatabaseMissing('users', [
            'email' => 'user@example.com',
            'role' => RoleEnum::ADMINISTRATEUR->value,
        ]);
    }

    // correction sprint 2
    public function test_financial_values_keep_three_decimals(): void
    {
        $response = $this->post(
            '/register',
            [
                'nom' => 'Test',

                'prenom' => 'Precision',

                'email' => 'precision@example.com',

                'revenu_mensuel' => '2500.125',

                'solde' => '1000.375',

                'password' => 'password',

                'password_confirmation' => 'password',
            ]
        );

        $response->assertRedirect(
            route(
                'dashboard',
                absolute: false
            )
        );

        $user =
            User::where(
                'email',
                'precision@example.com'
            )
                ->firstOrFail();

        $this->assertSame(
            '2500.125',
            $user->revenu_mensuel
        );

        $this->assertSame(
            '1000.375',
            $user->solde
        );
    }
}
