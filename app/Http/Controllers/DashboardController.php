<?php

namespace App\Http\Controllers;

use App\Services\FinancialOverviewService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Tableau de bord utilisateur.
     */
    public function index(
        Request $request,
        FinancialOverviewService $financialOverviewService
    ): View {

        $user = $request->user();


        /*
         * Sécurité supplémentaire :
         * un administrateur ne doit pas utiliser
         * le dashboard financier utilisateur.
         */
        abort_unless(
            $user->isUtilisateur(),
            403
        );


        /*
         * Réutilisation du service déjà créé
         * pour la Home.
         *
         * On évite de dupliquer les calculs
         * de solde / revenus / dépenses.
         */
        $overview =
            $financialOverviewService
                ->getForUser($user);


        /*
         * Dernières transactions.
         */
        $latestTransactions =
            $user
                ->transactions()
                ->with('categorie')
                ->orderByDesc('date')
                ->orderByDesc('id')
                ->limit(5)
                ->get();


        /*
         * Permet de savoir s'il faut afficher
         * l'état premier lancement.
         */
        $hasTransactions =
            $user
                ->transactions()
                ->exists();


        return view(
            'dashboard',
            compact(
                'overview',
                'latestTransactions',
                'hasTransactions'
            )
        );
    }
}