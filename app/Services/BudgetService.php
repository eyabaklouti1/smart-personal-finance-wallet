<?php

namespace App\Services;

use App\Enums\OrigineTransaction;
use App\Enums\TypeTransaction;
use App\Models\Budget;
use App\Models\Transaction;
use App\Models\User;
use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;



class BudgetService
{
    public function __construct(
        private readonly CategorieAccessService $categorieAccessService
    ) {
    }


    /**
     * Créer un budget.
     */
    public function create(
        User $user,
        array $data
    ): Budget {

        return DB::transaction(
            function () use (
                $user,
                $data
            ) {

                /*
                 * On verrouille le user.
                 *
                 * Cela évite deux créations
                 * simultanées du même budget.
                 */
                $lockedUser =
                    User::query()
                        ->whereKey(
                            $user->id
                        )
                        ->lockForUpdate()
                        ->firstOrFail();


                /*
                 * Validation métier catégorie.
                 */
                $this
                    ->categorieAccessService
                    ->findAccessibleForUser(
                        $lockedUser,
                        (int) $data['categorie_id']
                    );


                /*
                 * Double sécurité contre
                 * un doublon.
                 *
                 * Même si le FormRequest
                 * valide déjà cette règle,
                 * l'invariant métier doit aussi
                 * être protégé dans le service.
                 */
                $this->ensureUniqueBudget(
                    $lockedUser,
                    (int) $data['categorie_id'],
                    $data['mois']
                );


                return $lockedUser
                    ->budgets()
                    ->create([
                        'categorie_id' =>
                            $data['categorie_id'],

                        'montant_limite' =>
                            $data['montant_limite'],

                        'mois' =>
                            $data['mois'],
                    ]);
            }
        );
    }


    /**
     * Modifier un budget.
     */
    public function update(
        User $user,
        Budget $budget,
        array $data
    ): Budget {

        return DB::transaction(
            function () use (
                $user,
                $budget,
                $data
            ) {

                $lockedUser =
                    User::query()
                        ->whereKey(
                            $user->id
                        )
                        ->lockForUpdate()
                        ->firstOrFail();


                /*
                 * Budget obligatoirement
                 * appartenant au user.
                 */
                $lockedBudget =
                    $lockedUser
                        ->budgets()
                        ->whereKey(
                            $budget->id
                        )
                        ->lockForUpdate()
                        ->firstOrFail();


                $this
                    ->categorieAccessService
                    ->findAccessibleForUser(
                        $lockedUser,
                        (int) $data['categorie_id']
                    );


                $this->ensureUniqueBudget(
                    $lockedUser,
                    (int) $data['categorie_id'],
                    $data['mois'],
                    $lockedBudget->id
                );


                $lockedBudget->update([
                    'categorie_id' =>
                        $data['categorie_id'],

                    'montant_limite' =>
                        $data['montant_limite'],

                    'mois' =>
                        $data['mois'],
                ]);


                return $lockedBudget->refresh();
            }
        );
    }


    /**
     * Supprimer un budget.
     *
     * Aucun mouvement financier.
     */
    public function delete(
        User $user,
        Budget $budget
    ): void {

        DB::transaction(
            function () use (
                $user,
                $budget
            ) {

                $lockedUser =
                    User::query()
                        ->whereKey(
                            $user->id
                        )
                        ->lockForUpdate()
                        ->firstOrFail();


                $lockedBudget =
                    $lockedUser
                        ->budgets()
                        ->whereKey(
                            $budget->id
                        )
                        ->lockForUpdate()
                        ->firstOrFail();


                /*
                 * SoftDelete.
                 */
                $lockedBudget->delete();
            }
        );
    }


    /**
     * Calculer tous les indicateurs
     * d'un budget.
     */
    public function indicators(
        Budget $budget
    ): array {

        $month =
            CarbonImmutable::createFromFormat(
                'Y-m-d',
                $budget->mois . '-01'
            );


        $dateDebut =
            $month->startOfMonth();


        $dateFin =
            $month->endOfMonth();


        /*
         * On compte uniquement :
         *
         * - DEPENSE
         * - MANUELLE
         * - même user
         * - même catégorie
         * - même mois
         */
        $total =
            Transaction::query()
                ->where(
                    'user_id',
                    $budget->user_id
                )
                ->where(
                    'categorie_id',
                    $budget->categorie_id
                )
                ->where(
                    'type',
                    TypeTransaction::DEPENSE->value
                )
                ->where(
                    'origine',
                    OrigineTransaction::MANUELLE->value
                )
                ->whereBetween(
                    'date',
                    [
                        $dateDebut->toDateString(),
                        $dateFin->toDateString(),
                    ]
                )
                ->sum('montant');


        $montantUtilise =
            $this->money(
                $total
            );


        $montantLimite =
            $this->money(
                $budget->montant_limite
            );


        $montantRestant =
            $montantLimite
                ->minus(
                    $montantUtilise
                )
                ->toScale(3);


        /*
         * montantLimite > 0
         * grâce aux validations.
         */
        $progression =
            $montantUtilise
                ->multipliedBy('100')
                ->dividedBy(
                    $montantLimite,
                    2,
                    RoundingMode::HalfUp
                );


        $depassement =
            $montantUtilise
                ->minus(
                    $montantLimite
                );


        if (
            $depassement->compareTo(
                BigDecimal::zero()
            ) < 0
        ) {

            $depassement =
                BigDecimal::zero()
                    ->toScale(3);
        } else {

            $depassement =
                $depassement
                    ->toScale(3);
        }


        return [

            'montant_utilise' =>
                (string) $montantUtilise,

            'montant_restant' =>
                (string) $montantRestant,

            'progression' =>
                (string) $progression,

            'depassement' =>
                (string) $depassement,

            'est_depasse' =>
                $montantUtilise
                    ->compareTo(
                        $montantLimite
                    ) > 0,

            'niveau' =>
                $this->niveau(
                    $progression
                ),
        ];
    }


    /**
     * Niveau métier du budget.
     *
     * Le frontend choisira ensuite
     * les couleurs.
     */
    private function niveau(
        BigDecimal $progression
    ): string {

        if (
            $progression->compareTo(
                BigDecimal::of('100')
            ) > 0
        ) {
            return 'depasse';
        }


        if (
            $progression->compareTo(
                BigDecimal::of('80')
            ) > 0
        ) {
            return 'eleve';
        }


        if (
            $progression->compareTo(
                BigDecimal::of('50')
            ) >= 0
        ) {
            return 'attention';
        }


        return 'confortable';
    }


    /**
     * Un seul budget actif
     * catégorie + mois + utilisateur.
     */
    private function ensureUniqueBudget(
        User $user,
        int $categorieId,
        string $mois,
        ?int $exceptBudgetId = null
    ): void {

        $query =
            $user
                ->budgets()
                ->where(
                    'categorie_id',
                    $categorieId
                )
                ->where(
                    'mois',
                    $mois
                );


        if ($exceptBudgetId !== null) {

            $query->whereKeyNot(
                $exceptBudgetId
            );
        }


        if ($query->exists()) {

            throw ValidationException::withMessages([
                'categorie_id' =>
                    'Un budget existe déjà pour cette catégorie et ce mois.',
            ]);
        }
    }


    private function money(
        mixed $value
    ): BigDecimal {

        return BigDecimal::of(
            (string) ($value ?? '0')
        )->toScale(3);
    }
}