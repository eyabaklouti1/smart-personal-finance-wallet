<?php

namespace App\Http\Controllers\Admin;

use App\Enums\RoleEnum;
use App\Enums\TypeCategorie;
use App\Http\Controllers\Controller;
use App\Models\Categorie;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Afficher le dashboard administrateur.
     */
    public function index(
        Request $request
    ): View {

        $admin = $request->user();


        /*
        |--------------------------------------------------------------------------
        | Sécurité
        |--------------------------------------------------------------------------
        |
        | Seul un administrateur peut accéder
        | à cette page.
        |
        */

        abort_unless(
            $admin->isAdministrateur(),
            403
        );


        /*
        |--------------------------------------------------------------------------
        | Utilisateurs simples
        |--------------------------------------------------------------------------
        */

        $usersQuery =
            User::query()
                ->where(
                    'role',
                    RoleEnum::UTILISATEUR->value
                );


        /*
        |--------------------------------------------------------------------------
        | Statistiques actuellement disponibles
        |--------------------------------------------------------------------------
        |
        | On n'utilise PAS isActive ici.
        |
        | La gestion Activer / Suspendre sera ajoutée
        | au Sprint 4.
        |
        */

        $stats = [

            'totalUsers' =>
                (clone $usersQuery)
                    ->count(),

            'transactions' =>
                Transaction::query()
                    ->count(),

            'globalCategories' =>
                Categorie::query()
                    ->where(
                        'type',
                        TypeCategorie::GLOBALE->value
                    )
                    ->count(),
        ];


        /*
        |--------------------------------------------------------------------------
        | Derniers utilisateurs inscrits
        |--------------------------------------------------------------------------
        */

        $latestUsers =
            (clone $usersQuery)
                ->latest()
                ->limit(6)
                ->get();


        /*
        |--------------------------------------------------------------------------
        | Catégories globales
        |--------------------------------------------------------------------------
        */

        $globalCategories =
            Categorie::query()
                ->where(
                    'type',
                    TypeCategorie::GLOBALE->value
                )
                ->orderBy('nom')
                ->limit(6)
                ->get();


        return view(
            'admin.dashboard',
            compact(
                'stats',
                'latestUsers',
                'globalCategories'
            )
        );
    }
}