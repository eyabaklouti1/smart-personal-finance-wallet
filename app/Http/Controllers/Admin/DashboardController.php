<?php

namespace App\Http\Controllers\Admin;

use App\Enums\TypeCategorie;
use App\Enums\RoleEnum;
use App\Http\Controllers\Controller;
use App\Models\Categorie;
use App\Models\Transaction;
use App\Models\User;
use App\Services\Analytics\AnalyticsResultService;
use App\Services\FinancialOverviewService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly AnalyticsResultService $analyticsResultService,
        private readonly FinancialOverviewService $financialOverviewService
    ) {
    }

    /**
     * Afficher le tableau de bord administrateur.
     */
    public function index(Request $request): View
    {
        /*
        |--------------------------------------------------------------------------
        | 1. Statistiques générales
        |--------------------------------------------------------------------------
        */

        $usersQuery = User::query()
            ->whereJsonContains(
                'role',
                RoleEnum::UTILISATEUR->value
            );

        $stats = [
            'totalUsers' => (clone $usersQuery)->count(),

            'transactions' => Transaction::query()->count(),

            'globalCategories' => Categorie::query()
                ->where('type', TypeCategorie::GLOBALE->value)
                ->whereNull('user_id')
                ->count(),
        ];

        /*
        |--------------------------------------------------------------------------
        | 2. État des comptes
        |--------------------------------------------------------------------------
        */

        $activeUsers = (clone $usersQuery)
            ->where('is_active', true)
            ->count();

        $suspendedUsers = (clone $usersQuery)
            ->where('is_active', false)
            ->count();

        /*
        |--------------------------------------------------------------------------
        | 3. Segmentation financière
        |--------------------------------------------------------------------------
        */

        $analytics = $this->analyticsResultService
            ->getAdminAnalytics();

        $segmentation = $analytics['segmentation'] ?? [];

        $segmentCounts = collect($segmentation)
            ->groupBy('segment')
            ->map(fn ($items) => $items->count())
            ->all();

        /*
        |--------------------------------------------------------------------------
        | 4. Indicateurs de l'utilisateur sélectionné
        |--------------------------------------------------------------------------
        */

        $users = (clone $usersQuery)
            ->orderBy('nom')
            ->orderBy('prenom')
            ->get(['id', 'nom', 'prenom', 'email']);

        $selectedUser = null;
        $financialIndicators = null;
        $selectedSegment = null;

        $selectedUserId = $request->query('user_id');

        if (
            $selectedUserId !== null &&
            ctype_digit((string) $selectedUserId)
        ) {
            $selectedUser = (clone $usersQuery)
                ->whereKey((int) $selectedUserId)
                ->first();
        }

        if ($selectedUser) {
            $financialIndicators = $this->financialOverviewService
                ->getForUser($selectedUser);

            $selectedSegment = collect($segmentation)
                ->first(
                    fn ($item) =>
                        (int) ($item['user_id'] ?? 0)
                        === (int) $selectedUser->id
                );
        }

        /*
        |--------------------------------------------------------------------------
        | Affichage
        |--------------------------------------------------------------------------
        */

        return view('admin.dashboard', compact(
            'stats',
            'activeUsers',
            'suspendedUsers',
            'segmentation',
            'segmentCounts',
            'users',
            'selectedUser',
            'financialIndicators',
            'selectedSegment'
        ));
    }
}
