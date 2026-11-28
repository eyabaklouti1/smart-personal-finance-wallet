<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\UserManagementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    /**
     * Afficher tous les utilisateurs.
     */
    public function index(): View
    {
        Gate::authorize('viewAny', User::class);

        $users = User::query()
            ->select([
                'id',
                'nom',
                'prenom',
                'email',
                'role',
                'is_active',
                'suspended_at',
                'created_at',
            ])
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('admin.users.index', compact('users'));
    }

    /**
     * Suspendre un utilisateur.
     */
    public function suspend(
        User $user,
        UserManagementService $service
    ): RedirectResponse {

        Gate::authorize('suspend', $user);

        $changed = $service->suspend(
            $user,
            (int) Auth::id()
        );

        return to_route('admin.users.index')
            ->with(
                $changed ? 'success' : 'info',
                $changed
                    ? 'Le compte a été suspendu avec succès.'
                    : 'Ce compte est déjà suspendu.'
            );
    }

    /**
     * Réactiver un utilisateur.
     */
    public function activate(
        User $user,
        UserManagementService $service
    ): RedirectResponse {

        Gate::authorize('activate', $user);

        $changed = $service->activate(
            $user,
            (int) Auth::id()
        );

        return to_route('admin.users.index')
            ->with(
                $changed ? 'success' : 'info',
                $changed
                    ? 'Le compte a été réactivé avec succès.'
                    : 'Ce compte est déjà actif.'
            );
    }
}
