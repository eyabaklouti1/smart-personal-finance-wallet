<?php

namespace Tests\Feature\Auth;


use App\Enums\RoleEnum;
use App\Models\User;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_utilisateur_can_access_user_dashboard(): void
    {
        $user = User::factory()->create([
            'role' => RoleEnum::UTILISATEUR,
        ]);

        $response = $this
            ->actingAs($user)
            ->get('/dashboard');

        $response->assertStatus(200);
    }

    public function test_utilisateur_cannot_access_admin_dashboard(): void
    {
        $user = User::factory()->create([
            'role' => RoleEnum::UTILISATEUR,
        ]);

        $response = $this
            ->actingAs($user)
            ->get('/admin/dashboard');

        $response->assertStatus(403);
    }

    public function test_administrator_can_access_admin_dashboard(): void
    {
        $admin = User::factory()->create([
            'role' => RoleEnum::ADMINISTRATEUR,
            'revenu_mensuel' => null,
            'solde' => null,
        ]);

        $response = $this
            ->actingAs($admin)
            ->get('/admin/dashboard');

        $response->assertStatus(200);
    }

    public function test_administrator_cannot_access_user_dashboard(): void
    {
        $admin = User::factory()->create([
            'role' => RoleEnum::ADMINISTRATEUR,
            'revenu_mensuel' => null,
            'solde' => null,
        ]);

        $response = $this
            ->actingAs($admin)
            ->get('/dashboard');

        $response->assertStatus(403);
    }
}
