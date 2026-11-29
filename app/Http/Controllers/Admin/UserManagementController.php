<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\UserManagementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    /**
     * Afficher et rechercher les utilisateurs.
     */
    public function index(Request $request): View
    {
        // Vérifier les autorisations.
        Gate::authorize('viewAny', User::class);

        // Valider les paramètres de recherche et de filtrage.
        $validated = $request->validate([
            'search' => [
                'nullable',
                'string',
                'max:255',
            ],

            'status' => [
                'nullable',
                'in:all,active,suspended',
            ],
        ]);

        $search = trim($validated['search'] ?? '');
        $status = $validated['status'] ?? 'all';

        // Récupérer uniquement les utilisateurs ordinaires.
        $usersQuery = User::query()
            ->whereJsonContains(
                'role',
                'utilisateur'
            )
            ->whereJsonDoesntContain(
                'role',
                'administrateur'
            );

        // Construire la requête d'affichage.
        $query = (clone $usersQuery)
            ->select([
                'id',
                'nom',
                'prenom',
                'email',
                'role',
                'is_active',
                'suspended_at',
                'created_at',
            ]);

        // Recherche par nom, prénom ou email.
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                    ->orWhere('prenom', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filtrer selon le statut.
        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'suspended') {
            $query->where('is_active', false);
        }

        // Pagination.
        $users = $query
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        // Statistiques concernant uniquement les utilisateurs ordinaires.
        $totalUsers = (clone $usersQuery)->count();

        $activeUsers = (clone $usersQuery)
            ->where('is_active', true)
            ->count();

        $suspendedUsers = (clone $usersQuery)
            ->where('is_active', false)
            ->count();

        return view('admin.users.index', compact(
            'users',
            'search',
            'status',
            'totalUsers',
            'activeUsers',
            'suspendedUsers'
        ));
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
