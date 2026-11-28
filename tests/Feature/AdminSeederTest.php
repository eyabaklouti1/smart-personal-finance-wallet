<?php

namespace Tests\Feature;

use App\Enums\RoleEnum;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_is_created_by_seeder(): void
    {
        config([
            'admin.nom' => 'Admin',
            'admin.prenom' => 'Test',
            'admin.email' => 'admin@test.com',
            'admin.password' => 'AdminTest123!',
        ]);

        $this->seed(AdminSeeder::class);

        $admin = User::where(
            'email',
            'admin@test.com'
        )->first();

        $this->assertNotNull($admin);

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
}
