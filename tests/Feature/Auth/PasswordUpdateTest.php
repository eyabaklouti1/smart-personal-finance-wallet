<?php

namespace Tests\Feature\Auth;

use App\Enums\RoleEnum;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PasswordUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_update_password(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('ancien-password'),
            'role' => RoleEnum::UTILISATEUR,
        ]);

        $response = $this
            ->actingAs($user)
            ->from('/profile')
            ->put('/password', [
                'current_password' => 'ancien-password',
                'password' => 'nouveau-password',
                'password_confirmation' => 'nouveau-password',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $user->refresh();

        $this->assertTrue(
            Hash::check(
                'nouveau-password',
                $user->password
            )
        );
    }

    public function test_user_cannot_update_password_with_wrong_current_password(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('ancien-password'),
            'role' => RoleEnum::UTILISATEUR,
        ]);

        $response = $this
            ->actingAs($user)
            ->from('/profile')
            ->put('/password', [
                'current_password' => 'mauvais-password',
                'password' => 'nouveau-password',
                'password_confirmation' => 'nouveau-password',
            ]);

        $response->assertSessionHasErrorsIn(
            'updatePassword',
            'current_password'
        );

        $user->refresh();

        $this->assertTrue(
            Hash::check(
                'ancien-password',
                $user->password
            )
        );
    }

    public function test_admin_can_update_password(): void
    {
        $admin = User::factory()->create([
            'password' => Hash::make('ancien-admin'),
            'role' => RoleEnum::ADMINISTRATEUR,
            'revenu_mensuel' => null,
            'solde' => null,
        ]);

        $response = $this
            ->actingAs($admin)
            ->from('/profile')
            ->put('/password', [
                'current_password' => 'ancien-admin',
                'password' => 'nouveau-admin',
                'password_confirmation' => 'nouveau-admin',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $admin->refresh();

        $this->assertTrue(
            Hash::check(
                'nouveau-admin',
                $admin->password
            )
        );

       $this->assertContains(
            RoleEnum::ADMINISTRATEUR->value,
            $admin->role
        );

        $this->assertNull(
            $admin->revenu_mensuel
        );

        $this->assertNull(
            $admin->solde
        );
    }

    public function test_admin_cannot_update_password_with_wrong_current_password(): void
    {
        $admin = User::factory()->create([
            'password' => Hash::make('ancien-admin'),
            'role' => RoleEnum::ADMINISTRATEUR,
            'revenu_mensuel' => null,
            'solde' => null,
        ]);

        $response = $this
            ->actingAs($admin)
            ->from('/profile')
            ->put('/password', [
                'current_password' => 'incorrect',
                'password' => 'nouveau-admin',
                'password_confirmation' => 'nouveau-admin',
            ]);

        $response->assertSessionHasErrorsIn(
            'updatePassword',
            'current_password'
        );

        $admin->refresh();

        $this->assertTrue(
            Hash::check(
                'ancien-admin',
                $admin->password
            )
        );
    }
}
