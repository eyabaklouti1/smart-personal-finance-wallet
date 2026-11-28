<?php

namespace Tests\Feature;

use App\Enums\RoleEnum;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_is_displayed_for_user(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->get('/profile');

        $response->assertOk();
    }

    public function test_user_can_update_profile_information(): void
    {
        $user = User::factory()->create([
            'role' => RoleEnum::UTILISATEUR,
            'revenu_mensuel' => 2000,
            'solde' => 500,
        ]);

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'nom' => 'Nouveau',
                'prenom' => 'Nom',
                'email' => 'nouveau@example.com',
                'revenu_mensuel' => 3000,

            ]);

        $response->assertSessionHasNoErrors();

        $response->assertRedirect('/profile');

        $user->refresh();

        $this->assertSame(
            'Nouveau',
            $user->nom
        );

        $this->assertSame(
            'Nom',
            $user->prenom
        );

        $this->assertSame(
            'nouveau@example.com',
            $user->email
        );

        $this->assertSame(
            '3000.000',
            $user->revenu_mensuel
        );

        $this->assertSame(
            '500.000',
            $user->solde
        );

        $this->assertSame(
            RoleEnum::UTILISATEUR,
            $user->role
        );
    }

    public function test_admin_can_update_basic_profile_information(): void
    {
        $admin = User::factory()->create([
            'role' => RoleEnum::ADMINISTRATEUR,
            'revenu_mensuel' => null,
            'solde' => null,
        ]);

        $response = $this
            ->actingAs($admin)
            ->patch('/profile', [
                'nom' => 'Admin',
                'prenom' => 'Modifie',
                'email' => 'admin2@example.com',
            ]);

        $response->assertSessionHasNoErrors();

        $response->assertRedirect('/profile');

        $admin->refresh();

        $this->assertSame(
            'Admin',
            $admin->nom
        );

        $this->assertSame(
            'Modifie',
            $admin->prenom
        );

        $this->assertSame(
            'admin2@example.com',
            $admin->email
        );

        $this->assertSame(
            RoleEnum::ADMINISTRATEUR,
            $admin->role
        );

        $this->assertNull(
            $admin->revenu_mensuel
        );

        $this->assertNull(
            $admin->solde
        );
    }

    public function test_admin_cannot_update_financial_information(): void
    {
        $admin = User::factory()->create([
            'role' => RoleEnum::ADMINISTRATEUR,
            'revenu_mensuel' => null,
            'solde' => null,
        ]);

        $response = $this
            ->actingAs($admin)
            ->patch('/profile', [
                'nom' => $admin->nom,
                'prenom' => $admin->prenom,
                'email' => $admin->email,

                'revenu_mensuel' => 5000,
                'solde' => 1000,
            ]);

        $response->assertSessionHasErrors([
            'revenu_mensuel',
            'solde',
        ]);

        $admin->refresh();

        $this->assertNull(
            $admin->revenu_mensuel
        );

        $this->assertNull(
            $admin->solde
        );
    }

    public function test_user_cannot_modify_reference_balance_from_profile(): void
    {
        $user = User::factory()->create([
            'role' => RoleEnum::UTILISATEUR,
            'solde' => '500.000',
        ]);

        $this
            ->actingAs($user)
            ->patch(
                route('profile.update'),
                [
                    'nom' => $user->nom,
                    'prenom' => $user->prenom,
                    'email' => $user->email,
                    'revenu_mensuel' => '3000.000',
                    'solde' => '999999.000',
                ]
            )
            ->assertSessionHasErrors('solde');

        $this->assertSame(
            '500.000',
            $user->refresh()->solde
        );
    }

}
