<?php

namespace App\Http\Controllers;

use App\Services\FinancialOverviewService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Afficher la page d'accueil.
     */
    public function index(
        Request $request,
        FinancialOverviewService $financialOverviewService
    ): View {

        $user = $request->user();

        $overview = null;


        /*
         * Les données financières sont chargées
         * uniquement pour un utilisateur normal.
         *
         * Un visiteur n'a pas de données.
         * Un administrateur n'a pas de portefeuille personnel.
         */
        if (
            $user
            && $user->isUtilisateur()
        ) {
            $overview =
                $financialOverviewService
                    ->getForUser($user);
        }


        return view(
            'home',
            compact('overview')
        );
    }
}