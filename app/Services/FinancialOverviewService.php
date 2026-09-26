<?php

namespace App\Services;

use App\Enums\TypeTransaction;
use App\Models\Transaction;
use App\Models\User;
use Brick\Math\BigDecimal;
use Illuminate\Validation\ValidationException;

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
        | Solde disponible
        |--------------------------------------------------------------------------
        */

        $soldeDisponible =
            $this->currentBalance($user);


        return [
            'solde' =>
                (string) $soldeDisponible,

            'revenus' =>
                (string) $this->money(
                    $revenusMois
                ),

            'depenses' =>
                (string) $this->money(
                    $depensesMois
                ),

            'mois' =>
                ucfirst(
                    $now
                        ->locale('fr')
                        ->translatedFormat('F Y')
                ),
        ];
    }


    /**
     * Calcule le solde disponible réel.
     *
     * solde de référence
     * + revenus
     * - dépenses
     */
    public function currentBalance(
        User $user
    ): BigDecimal {

        $totalRevenus = $user
            ->transactions()
            ->where(
                'type',
                TypeTransaction::REVENU->value
            )
            ->sum('montant');


        $totalDepenses = $user
            ->transactions()
            ->where(
                'type',
                TypeTransaction::DEPENSE->value
            )
            ->sum('montant');


        return $this
            ->money(
                $user->solde ?? '0'
            )
            ->plus(
                $this->money(
                    $totalRevenus
                )
            )
            ->minus(
                $this->money(
                    $totalDepenses
                )
            )
            ->toScale(3);
    }


    /**
     * Vérifie si une nouvelle transaction
     * peut être créée sans rendre
     * le solde négatif.
     */
    public function ensureCanCreate(
        User $user,
        string $type,
        string $montant
    ): void {

        $soldeActuel =
            $this->currentBalance($user);


        $soldeProjete =
            $this->applyTransaction(
                $soldeActuel,
                $type,
                $montant
            );


        if (
            $soldeProjete->compareTo(
                BigDecimal::zero()
            ) < 0
        ) {

            throw ValidationException::withMessages([
                'montant' =>
                    'Solde insuffisant pour effectuer cette dépense.',
            ]);
        }
    }


    /**
     * Vérifie si une transaction existante
     * peut être modifiée.
     */
    public function ensureCanUpdate(
        User $user,
        Transaction $transaction,
        string $newType,
        string $newMontant
    ): void {

        /*
         * Le solde actuel contient encore
         * l'effet de l'ancienne transaction.
         */
        $soldeActuel =
            $this->currentBalance($user);


        /*
         * 1. On annule virtuellement
         *    l'ancienne transaction.
         */
        $soldeSansAncienneTransaction =
            $this->reverseTransaction(
                $soldeActuel,
                $transaction->type->value,
                (string) $transaction->montant
            );


        /*
         * 2. On applique virtuellement
         *    la nouvelle transaction.
         */
        $soldeProjete =
            $this->applyTransaction(
                $soldeSansAncienneTransaction,
                $newType,
                $newMontant
            );


        /*
         * 3. On vérifie le résultat final.
         */
        if (
            $soldeProjete->compareTo(
                BigDecimal::zero()
            ) < 0
        ) {

            throw ValidationException::withMessages([
                'montant' =>
                    'Cette modification rendrait votre solde insuffisant.',
            ]);
        }
    }


    /**
     * Vérifie si une transaction
     * peut être supprimée.
     */
    public function ensureCanDelete(
        User $user,
        Transaction $transaction
    ): void {

        $soldeActuel =
            $this->currentBalance($user);


        /*
         * Supprimer une transaction revient
         * à annuler son effet.
         */
        $soldeProjete =
            $this->reverseTransaction(
                $soldeActuel,
                $transaction->type->value,
                (string) $transaction->montant
            );


        if (
            $soldeProjete->compareTo(
                BigDecimal::zero()
            ) < 0
        ) {

            throw ValidationException::withMessages([
                'transaction' =>
                    'Impossible de supprimer cette transaction car votre solde deviendrait négatif.',
            ]);
        }
    }


    /**
     * Applique virtuellement une transaction.
     */
    private function applyTransaction(
        BigDecimal $solde,
        string $type,
        string $montant
    ): BigDecimal {

        $montantDecimal =
            $this->money($montant);


        /*
         * Un revenu augmente le solde.
         */
        if (
            $type ===
            TypeTransaction::REVENU->value
        ) {

            return $solde
                ->plus(
                    $montantDecimal
                )
                ->toScale(3);
        }


        /*
         * Une dépense diminue le solde.
         */
        return $solde
            ->minus(
                $montantDecimal
            )
            ->toScale(3);
    }


    /**
     * Annule virtuellement l'effet
     * d'une transaction.
     */
    private function reverseTransaction(
        BigDecimal $solde,
        string $type,
        string $montant
    ): BigDecimal {

        $montantDecimal =
            $this->money($montant);


        /*
         * Annuler un revenu :
         * on retire le revenu du solde.
         */
        if (
            $type ===
            TypeTransaction::REVENU->value
        ) {

            return $solde
                ->minus(
                    $montantDecimal
                )
                ->toScale(3);
        }


        /*
         * Annuler une dépense :
         * on restitue son montant.
         */
        return $solde
            ->plus(
                $montantDecimal
            )
            ->toScale(3);
    }


    /**
     * Convertit une valeur monétaire
     * en décimal exact à 3 décimales.
     */
    private function money(
        mixed $value
    ): BigDecimal {

        return BigDecimal::of(
            (string) ($value ?? '0')
        )->toScale(3);
    }
}

/**
 * getForUser()
*→ données du dashboard

*currentBalance()
**→ calculer le solde disponible

*ensureCanCreate()
*→ vérifier un ajout

*ensureCanUpdate()
*→ vérifier une modification

**ensureCanDelete()
*→ vérifier une suppression*
 */