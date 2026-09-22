<?php

namespace App\Services;

use App\Enums\TypeTransaction;
use App\Models\User;

class FinancialOverviewService
{
    /**
     * Retourne les informations financières
     * principales d'un utilisateur.
     */
    public function getForUser(User $user): array
    {
        $now = now();


        /*
        |--------------------------------------------------------------------------
        | Revenus du mois courant
        |--------------------------------------------------------------------------
        */

        $revenusMois = $user
            ->transactions()
            ->where(
                'type',
                TypeTransaction::REVENU->value
            )
            ->whereYear(
                'date',
                $now->year
            )
            ->whereMonth(
                'date',
                $now->month
            )
            ->sum('montant');


        /*
        |--------------------------------------------------------------------------
        | Dépenses du mois courant
        |--------------------------------------------------------------------------
        */

        $depensesMois = $user
            ->transactions()
            ->where(
                'type',
                TypeTransaction::DEPENSE->value
            )
            ->whereYear(
                'date',
                $now->year
            )
            ->whereMonth(
                'date',
                $now->month
            )
            ->sum('montant');


        /*
        |--------------------------------------------------------------------------
        | Total de tous les revenus
        |--------------------------------------------------------------------------
        */

        $totalRevenus = $user
            ->transactions()
            ->where(
                'type',
                TypeTransaction::REVENU->value
            )
            ->sum('montant');


        /*
        |--------------------------------------------------------------------------
        | Total de toutes les dépenses
        |--------------------------------------------------------------------------
        */

        $totalDepenses = $user
            ->transactions()
            ->where(
                'type',
                TypeTransaction::DEPENSE->value
            )
            ->sum('montant');


        /*
        |--------------------------------------------------------------------------
        | Solde disponible
        |--------------------------------------------------------------------------
        |
        | users.solde représente actuellement
        | le solde initial saisi par l'utilisateur.
        |
        */

        $soldeDisponible =
            (float) ($user->solde ?? 0)
            + (float) $totalRevenus
            - (float) $totalDepenses;


        return [
            'solde' =>
                $soldeDisponible,

            'revenus' =>
                (float) $revenusMois,

            'depenses' =>
                (float) $depensesMois,

            'mois' =>
                ucfirst(
                    $now
                        ->locale('fr')
                        ->translatedFormat('F Y')
                ),
        ];
    }
}