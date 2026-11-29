<?php

namespace Tests\Feature\Admin;

use App\Enums\RoleEnum;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    private const PASSWORD = 'Password123!';

    /**
     * Créer un utilisateur pour les tests.
     */
    private function createUser(
        RoleEnum $role,
        bool $isActive = true
    ): User {

        $user = new User();

        $user->forceFill([
            'nom' => 'Test',
            'prenom' => 'Utilisateur',
            'email' => fake()->unique()->safeEmail(),
            'password' => self::PASSWORD,
            'revenu_mensuel' => '0.000',
            'solde' => '0.000',

            // Rôle enregistré sous forme de tableau JSON
            'role' => [$role->value],

            'is_active' => $isActive,
            'suspended_at' => $isActive ? null : now(),
        ]);

        $user->save();

        return $user;
    }

    // =====================================================
    // TEST 1 : AFFICHAGE DE LA LISTE DES UTILISATEURS
    // =====================================================

    public function test_admin_can_view_users_list(): void
    {
        $admin = $this->createUser(
            RoleEnum::ADMINISTRATEUR
        );

        $user = $this->createUser(
            RoleEnum::UTILISATEUR
        );

        $response = $this->actingAs($admin)
            ->get(route('admin.users.index'));

        $response->assertOk();

        $response->assertViewIs('admin.users.index');

        $response->assertViewHas('users', function ($users) use ($user) {
            return $users->contains('id', $user->id);
        });
    }

    // =====================================================
    // TEST 2 : UN UTILISATEUR NORMAL NE PEUT PAS
    // ACCÉDER À LA GESTION DES UTILISATEURS
    // =====================================================

    public function test_regular_user_cannot_access_users_management(): void
    {
        $user = $this->createUser(
            RoleEnum::UTILISATEUR
        );

        $response = $this->actingAs($user)
            ->get(route('admin.users.index'));

        $response->assertForbidden();
    }

    // =====================================================
    // TEST 3 : SUSPENDRE UN UTILISATEUR
    // =====================================================

    public function test_admin_can_suspend_a_user(): void
    {
        $admin = $this->createUser(
            RoleEnum::ADMINISTRATEUR
        );

        $user = $this->createUser(
            RoleEnum::UTILISATEUR
        );

        $response = $this->actingAs($admin)
            ->patch(route('admin.users.suspend', $user));

        $response->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'is_active' => false,
        ]);

        $this->assertNotNull(
            $user->fresh()->suspended_at
        );
    }

    // =====================================================
    // TEST 4 : RÉACTIVER UN UTILISATEUR
    // =====================================================

    public function test_admin_can_activate_a_suspended_user(): void
    {
        $admin = $this->createUser(
            RoleEnum::ADMINISTRATEUR
        );

        $user = $this->createUser(
            RoleEnum::UTILISATEUR,
            false
        );

        $response = $this->actingAs($admin)
            ->patch(route('admin.users.activate', $user));

        $response->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'is_active' => true,
        ]);

        $this->assertNull(
            $user->fresh()->suspended_at
        );
    }

    // =====================================================
    // TEST 5 : UN ADMIN NE PEUT PAS SE SUSPENDRE LUI-MÊME
    // =====================================================

    public function test_admin_cannot_suspend_himself(): void
    {
        $admin = $this->createUser(
            RoleEnum::ADMINISTRATEUR
        );

        $response = $this->actingAs($admin)
            ->patch(route('admin.users.suspend', $admin));

        $response->assertForbidden();

        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'is_active' => true,
        ]);
    }

    // =====================================================
    // TEST 6 : UN ADMIN NE PEUT PAS SUSPENDRE UN AUTRE ADMIN
    // =====================================================

    public function test_admin_cannot_suspend_another_admin(): void
    {
        $admin = $this->createUser(
            RoleEnum::ADMINISTRATEUR
        );

        $anotherAdmin = $this->createUser(
            RoleEnum::ADMINISTRATEUR
        );

        $response = $this->actingAs($admin)
            ->patch(
                route('admin.users.suspend', $anotherAdmin)
            );

        $response->assertForbidden();

        $this->assertDatabaseHas('users', [
            'id' => $anotherAdmin->id,
            'is_active' => true,
        ]);
    }

    // =====================================================
    // TEST 7 : UN UTILISATEUR SUSPENDU NE PEUT PAS SE CONNECTER
    // =====================================================

    public function test_suspended_user_is_redirected_to_suspended_page(): void
    {
        $user = $this->createUser(
            RoleEnum::UTILISATEUR,
            false
        );

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => self::PASSWORD,
        ]);

        $response->assertRedirect(
            route('account.suspended')
        );

        $this->assertGuest();
    }

    // =====================================================
    // TEST 8 : MAUVAIS MOT DE PASSE
    // =====================================================

    public function test_suspended_user_with_wrong_password_gets_login_error(): void
    {
        $user = $this->createUser(
            RoleEnum::UTILISATEUR,
            false
        );

        $response = $this->from('/login')
            ->post('/login', [
                'email' => $user->email,
                'password' => 'WrongPassword123!',
            ]);

        $response->assertRedirect('/login');

        $response->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    // =====================================================
    // TEST 9 : UN UTILISATEUR ACTIF PEUT SE CONNECTER
    // =====================================================

    public function test_active_user_can_login(): void
    {
        $user = $this->createUser(
            RoleEnum::UTILISATEUR
        );

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => self::PASSWORD,
        ]);

        $response->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    // =====================================================
    // TEST 10 : BLOQUER UNE SESSION DÉJÀ OUVERTE
    // =====================================================

    public function test_suspended_user_with_existing_session_is_logged_out(): void
    {
        $user = $this->createUser(
            RoleEnum::UTILISATEUR
        );

        // L'utilisateur est connecté.
        $this->actingAs($user);

        // L'administrateur suspend son compte.
        $user->forceFill([
            'is_active' => false,
            'suspended_at' => now(),
        ])->save();

        // L'utilisateur tente d'accéder à son dashboard.
        $response = $this->get(route('dashboard'));

        $response->assertRedirect(
            route('account.suspended')
        );

        $this->assertGuest();
    }

    // =====================================================
    // TEST 11 : UN UTILISATEUR RÉACTIVÉ PEUT SE CONNECTER
    // =====================================================

    public function test_reactivated_user_can_login(): void
    {
        $user = $this->createUser(
            RoleEnum::UTILISATEUR,
            false
        );

        // Réactivation du compte.
        $user->forceFill([
            'is_active' => true,
            'suspended_at' => null,
        ])->save();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => self::PASSWORD,
        ]);

        $response->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    // =====================================================
    // TEST 12 : EMPÊCHER UNE DOUBLE SUSPENSION
    // =====================================================

    public function test_admin_cannot_suspend_an_already_suspended_user(): void
    {
        $admin = $this->createUser(
            RoleEnum::ADMINISTRATEUR
        );

        $user = $this->createUser(
            RoleEnum::UTILISATEUR,
            false
        );

        $response = $this->actingAs($admin)
            ->patch(route('admin.users.suspend', $user));

        $response->assertRedirect(route('admin.users.index'));

        $response->assertSessionHas(
            'info',
            'Ce compte est déjà suspendu.'
        );

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'is_active' => false,
        ]);
    }

    // =====================================================
    // TEST 13 : UN UTILISATEUR SUSPENDU NE PEUT PLUS
    // ACCÉDER AUX AUTRES ROUTES AUTHENTIFIÉES
    // =====================================================

    public function test_suspended_user_cannot_access_authenticated_routes(): void
    {
        $user = $this->createUser(
            RoleEnum::UTILISATEUR
        );

        // Connexion initiale.
        $this->actingAs($user);

        // Suspension du compte.
        $user->forceFill([
            'is_active' => false,
            'suspended_at' => now(),
        ])->save();

        // Tentative d'accès à la vérification email.
        $response = $this->get(
            route('verification.notice')
        );

        $response->assertRedirect(
            route('account.suspended')
        );

        $this->assertGuest();
    }
}
