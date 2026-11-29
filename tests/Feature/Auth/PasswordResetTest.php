<?php

namespace Tests\Feature\Auth;

use App\Enums\RoleEnum;
use App\Mail\CodeReinitialisationMail;
use App\Mail\PasswordChangedMail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        /*
         * On désactive seulement le throttle dans ces tests
         * pour tester la logique du reset sans être bloqué
         * après plusieurs requêtes successives.
         */
        $this->withoutMiddleware(ThrottleRequests::class);
    }

    /**
     * Vérifie qu'un utilisateur peut demander
     * un code de réinitialisation.
     */
    public function test_user_can_request_reset_code(): void
    {
        Mail::fake();

        $user = User::factory()->create([
            'email' => 'user@example.com',
            'role' => RoleEnum::UTILISATEUR,
        ]);

        $response = $this->post('/forgot-password', [
            'email' => $user->email,
        ]);

        $response->assertRedirect(
            route(
                'password.code.form',
                absolute: false
            )
        );

        $this->assertDatabaseCount(
            'token_reinitialisations',
            1
        );

        Mail::assertSent(
            CodeReinitialisationMail::class
        );
    }

    /**
     * Vérifie qu'un administrateur peut également
     * demander un code de réinitialisation.
     */
    public function test_admin_can_request_reset_code(): void
    {
        Mail::fake();

        $admin = User::factory()->create([
            'email' => 'admin@example.com',
            'role' => RoleEnum::ADMINISTRATEUR,
            'revenu_mensuel' => null,
            'solde' => null,
        ]);

        $response = $this->post('/forgot-password', [
            'email' => $admin->email,
        ]);

        $response->assertRedirect(
            route(
                'password.code.form',
                absolute: false
            )
        );

        $this->assertDatabaseCount(
            'token_reinitialisations',
            1
        );

        Mail::assertSent(
            CodeReinitialisationMail::class
        );
    }

    /**
     * Vérifie qu'un mauvais code est refusé.
     */
    public function test_wrong_code_is_rejected(): void
    {
        Mail::fake();

        $user = User::factory()->create([
            'email' => 'user@example.com',
        ]);

        $this->post('/forgot-password', [
            'email' => $user->email,
        ]);

        $response = $this->post(
            '/verify-reset-code',
            [
                'code' => '111111',
            ]
        );

        $response->assertSessionHasErrors(
            'code'
        );
    }

    /**
     * Vérifie qu'un utilisateur peut réinitialiser
     * son mot de passe avec un code valide.
     */
    public function test_user_can_reset_password_with_valid_code(): void
    {
        Mail::fake();

        $user = User::factory()->create([
            'email' => 'user@example.com',

            'password' => Hash::make(
                'ancien-password'
            ),

            'role' => RoleEnum::UTILISATEUR,
        ]);

        /*
         * 1. Demande du code
         */
        $this->post('/forgot-password', [
            'email' => $user->email,
        ]);

        /*
         * 2. Récupération du code envoyé
         * sans envoyer réellement d'email.
         */
        $code = null;

        Mail::assertSent(
            CodeReinitialisationMail::class,
            function ($mail) use (&$code) {
                $code = $mail->code;

                return true;
            }
        );

        /*
         * 3. Vérification du code
         */
        $response = $this->post(
            '/verify-reset-code',
            [
                'code' => $code,
            ]
        );

        $response->assertRedirect(
            route(
                'password.reset',
                absolute: false
            )
        );

        /*
         * 4. Nouveau mot de passe
         */
        $response = $this->post(
            '/reset-password',
            [
                'password' => 'nouveau-password',
                'password_confirmation' => 'nouveau-password',
            ]
        );

        $response->assertRedirect(
            route(
                'login',
                absolute: false
            )
        );

        /*
         * 5. Vérification en base
         */
        $user->refresh();

        $this->assertTrue(
            Hash::check(
                'nouveau-password',
                $user->password
            )
        );

        $this->assertFalse(
            Hash::check(
                'ancien-password',
                $user->password
            )
        );

        /*
         * Le rôle ne doit pas changer.
         */
        $this->assertContains(
            RoleEnum::UTILISATEUR->value,
            $user->role
        );

        /*
         * Le token doit être supprimé après utilisation.
         */
        $this->assertDatabaseCount(
            'token_reinitialisations',
            0
        );

        /*
         * Vérifie l'envoi de l'email
         * de confirmation.
         */
        Mail::assertSent(
            PasswordChangedMail::class
        );
    }

    /**
     * Vérifie qu'un code expiré est refusé.
     */
    public function test_expired_code_is_rejected(): void
    {
        Mail::fake();

        $user = User::factory()->create([
            'email' => 'expire@example.com',
        ]);

        /*
         * Génération du code.
         */
        $this->post('/forgot-password', [
            'email' => $user->email,
        ]);

        $code = null;

        Mail::assertSent(
            CodeReinitialisationMail::class,
            function ($mail) use (&$code) {
                $code = $mail->code;

                return true;
            }
        );

        /*
         * On récupère le token et on force
         * son expiration dans le passé.
         */
        $token = $user
            ->tokensReinitialisation()
            ->first();

        $token->update([
            'date_expiration' => now()->subMinute(),
        ]);

        /*
         * Même avec le bon code,
         * Laravel doit le refuser.
         */
        $response = $this->post(
            '/verify-reset-code',
            [
                'code' => $code,
            ]
        );

        $response->assertSessionHasErrors(
            'code'
        );
    }

    /**
     * Vérifie qu'on ne révèle pas si
     * une adresse email existe ou non.
     */
    public function test_unknown_email_does_not_reveal_account_existence(): void
    {
        Mail::fake();

        $response = $this->post(
            '/forgot-password',
            [
                'email' => 'absent@example.com',
            ]
        );

        /*
         * Même redirection que pour
         * un véritable compte.
         */
        $response->assertRedirect(
            route(
                'password.code.form',
                absolute: false
            )
        );

        /*
         * Même message générique.
         */
        $response->assertSessionHas(
            'status',
            'Si un compte correspond à cette adresse, un code a été envoyé.'
        );

        /*
         * Aucun token ne doit être créé.
         */
        $this->assertDatabaseCount(
            'token_reinitialisations',
            0
        );

        /*
         * Aucun email n'est réellement envoyé.
         */
        Mail::assertNothingSent();
    }

    /**
     * Vérifie qu'un utilisateur ne possède
     * qu'un seul code actif.
     */
    public function test_only_one_reset_code_remains_active(): void
    {
        Mail::fake();

        $user = User::factory()->create([
            'email' => 'unique@example.com',
        ]);

        /*
         * Première demande.
         */
        $this->post('/forgot-password', [
            'email' => $user->email,
        ]);

        $this->assertDatabaseCount(
            'token_reinitialisations',
            1
        );

        /*
         * Deuxième demande.
         */
        $this->post('/forgot-password', [
            'email' => $user->email,
        ]);

        /*
         * L'ancien token doit avoir été supprimé.
         * Il doit toujours rester une seule ligne.
         */
        $this->assertDatabaseCount(
            'token_reinitialisations',
            1
        );
    }

    /**
     * Vérifie le parcours complet de
     * réinitialisation pour l'administrateur.
     */
    public function test_admin_can_reset_password(): void
    {
        Mail::fake();

        $admin = User::factory()->create([
            'email' => 'admin@example.com',

            'password' => Hash::make(
                'ancien-admin'
            ),

            'role' => RoleEnum::ADMINISTRATEUR,

            'revenu_mensuel' => null,
            'solde' => null,
        ]);

        /*
         * 1. Demande du code
         */
        $this->post('/forgot-password', [
            'email' => $admin->email,
        ]);

        /*
         * 2. Récupération du code
         */
        $code = null;

        Mail::assertSent(
            CodeReinitialisationMail::class,
            function ($mail) use (&$code) {
                $code = $mail->code;

                return true;
            }
        );

        /*
         * 3. Vérification du code
         */
        $response = $this->post(
            '/verify-reset-code',
            [
                'code' => $code,
            ]
        );

        $response->assertRedirect(
            route(
                'password.reset',
                absolute: false
            )
        );

        /*
         * 4. Nouveau mot de passe Admin
         */
        $response = $this->post(
            '/reset-password',
            [
                'password' => 'nouveau-admin',
                'password_confirmation' => 'nouveau-admin',
            ]
        );

        $response->assertRedirect(
            route(
                'login',
                absolute: false
            )
        );

        /*
         * 5. Vérifications
         */
        $admin->refresh();

        $this->assertTrue(
            Hash::check(
                'nouveau-admin',
                $admin->password
            )
        );

        $this->assertFalse(
            Hash::check(
                'ancien-admin',
                $admin->password
            )
        );

        /*
         * Le compte doit rester Admin.
         */
        $this->assertContains(
            RoleEnum::ADMINISTRATEUR->value,
            $admin->role
        );

        /*
         * Les champs financiers doivent
         * toujours être NULL.
         */
        $this->assertNull(
            $admin->revenu_mensuel
        );

        $this->assertNull(
            $admin->solde
        );

        /*
         * Token supprimé après utilisation.
         */
        $this->assertDatabaseCount(
            'token_reinitialisations',
            0
        );

        /*
         * Email de confirmation.
         */
        Mail::assertSent(
            PasswordChangedMail::class
        );
    }
}
