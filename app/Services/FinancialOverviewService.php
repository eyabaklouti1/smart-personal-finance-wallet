<?php

namespace App\Services;

use App\Enums\TypeTransaction;
use App\Models\User;
use Brick\Math\BigDecimal;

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
        | Conversion en décimaux exacts
        |--------------------------------------------------------------------------
        */

        $soldeReference =
            $this->money(
                $user->solde ?? '0'
            );


        $revenusTotal =
            $this->money(
                $totalRevenus
            );


        $depensesTotal =
            $this->money(
                $totalDepenses
            );


        /*
        |--------------------------------------------------------------------------
        | Solde disponible
        |--------------------------------------------------------------------------
        |
        | users.solde représente le montant
        | de référence saisi à l'inscription.
        |
        | Le solde disponible est calculé
        | dynamiquement :
        |
        | solde
        | + revenus
        | - dépenses
        |
        */

        $soldeDisponible =
            $soldeReference
                ->plus($revenusTotal)
                ->minus($depensesTotal)
                ->toScale(3);


        /*
        |--------------------------------------------------------------------------
        | Résultat
        |--------------------------------------------------------------------------
        */

        return [

            'solde' =>
                (string) $soldeDisponible,

            'revenus' =>
                (string) $this
                    ->money($revenusMois),

            'depenses' =>
                (string) $this
                    ->money($depensesMois),

            'mois' =>
                ucfirst(
                    $now
                        ->locale('fr')
                        ->translatedFormat('F Y')
                ),
        ];
    }


    /**
     * Convertit une valeur monétaire
     * en nombre décimal exact à 3 décimales.
     */
    private function money(
        mixed $value
    ): BigDecimal {

        return BigDecimal::of(
            (string) ($value ?? '0')
        )->toScale(3);
    }
}