<?php

namespace Tests\Feature\Auth;

use App\Enums\RoleEnum;
use App\Mail\CodeReinitialisationMail;
use App\Mail\PasswordChangedMail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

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

    public function test_admin_can_request_reset_code(): void
    {
        Mail::fake();

        $admin = User::factory()->create([
            'email' => 'admin@example.com',
            'role' => RoleEnum::ADMINISTRATEUR,
            'revenu_mensuel' => null,
            'solde' => null,
        ]);

        $this->post('/forgot-password', [
            'email' => $admin->email,
        ]);

        $this->assertDatabaseCount(
            'token_reinitialisations',
            1
        );

        Mail::assertSent(
            CodeReinitialisationMail::class
        );
    }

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

    public function test_user_can_reset_password_with_valid_code(): void
    {
        Mail::fake();

        $user = User::factory()->create([
            'email' => 'user@example.com',
            'password' => Hash::make(
                'ancien-password'
            ),
        ]);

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

        $this->assertDatabaseCount(
            'token_reinitialisations',
            0
        );

        Mail::assertSent(
            PasswordChangedMail::class
        );
    }
}