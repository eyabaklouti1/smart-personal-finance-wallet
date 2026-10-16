<?php

namespace App\Services;

use App\Enums\OrigineTransaction;
use App\Enums\TypeCategorie;
use App\Enums\TypeTransaction;
use App\Models\Categorie;
use App\Models\ObjectifEpargne;
use App\Models\User;
use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use LogicException;

class ObjectifEpargneService
{
    public function __construct(
        private readonly FinancialOverviewService $financialOverviewService
    ) {
    }


    /**
     * Créer un objectif.
     *
     * Aucun mouvement financier.
     */
    public function create(
        User $user,
        array $data
    ): ObjectifEpargne {

        return $user
            ->objectifsEpargne()
            ->create([
                'nom' =>
                    $data['nom'],

                'montant_cible' =>
                    $data['montant_cible'],

                'date_limite' =>
                    $data['date_limite'],

                /*
                 * montant_actuel n'est volontairement
                 * pas fourni.
                 *
                 * La DB le met à 0.
                 */
            ]);
    }


    /**
     * Modifier les informations
     * générales d'un objectif.
     */
    public function update(
        User $user,
        ObjectifEpargne $objectif,
        array $data
    ): ObjectifEpargne {

        return DB::transaction(
            function () use (
                $user,
                $objectif,
                $data
            ) {

                $lockedUser =
                    User::query()
                        ->whereKey(
                            $user->id
                        )
                        ->lockForUpdate()
                        ->firstOrFail();


                $lockedObjectif =
                    $lockedUser
                        ->objectifsEpargne()
                        ->whereKey(
                            $objectif->id
                        )
                        ->lockForUpdate()
                        ->firstOrFail();


                $nouvelleCible =
                    $this->money(
                        $data[
                            'montant_cible'
                        ]
                    );


                $montantActuel =
                    $this->money(
                        $lockedObjectif
                            ->montant_actuel
                    );


                /*
                 * Règle de cohérence supplémentaire :
                 *
                 * si 700 DT sont déjà épargnés,
                 * on ne peut pas réduire la cible
                 * à 500 DT.
                 */
                if (
                    $nouvelleCible
                        ->compareTo(
                            $montantActuel
                        ) < 0
                ) {

                    throw ValidationException::withMessages([
                        'montant_cible' =>
                            'Le montant cible ne peut pas être inférieur au montant déjà épargné.',
                    ]);
                }


                $lockedObjectif->update([
                    'nom' =>
                        $data['nom'],

                    'montant_cible' =>
                        $data['montant_cible'],

                    'date_limite' =>
                        $data['date_limite'],
                ]);


                return $lockedObjectif
                    ->refresh();
            }
        );
    }


    /**
     * Épargner un montant.
     */
    public function epargner(
        User $user,
        ObjectifEpargne $objectif,
        string $montant
    ): ObjectifEpargne {

        return DB::transaction(
            function () use (
                $user,
                $objectif,
                $montant
            ) {

                /*
                 * Verrou utilisateur.
                 *
                 * Toutes les opérations financières
                 * utilisent ce même verrou.
                 */
                $lockedUser =
                    User::query()
                        ->whereKey(
                            $user->id
                        )
                        ->lockForUpdate()
                        ->firstOrFail();


                /*
                 * Objectif du user uniquement.
                 */
                $lockedObjectif =
                    $lockedUser
                        ->objectifsEpargne()
                        ->whereKey(
                            $objectif->id
                        )
                        ->lockForUpdate()
                        ->firstOrFail();


                $montantDecimal =
                    $this->money(
                        $montant
                    );


                if (
                    $montantDecimal
                        ->compareTo(
                            BigDecimal::zero()
                        ) <= 0
                ) {

                    throw ValidationException::withMessages([
                        'montant' =>
                            'Le montant à épargner doit être strictement positif.',
                    ]);
                }


                /*
                 * Solde disponible actuel.
                 *
                 * ATTENTION :
                 * on ne modifie pas users.solde.
                 */
                $soldeDisponible =
                    $this
                        ->financialOverviewService
                        ->currentBalance(
                            $lockedUser
                        );


                if (
                    $montantDecimal
                        ->compareTo(
                            $soldeDisponible
                        ) > 0
                ) {

                    throw ValidationException::withMessages([
                        'montant' =>
                            'Solde insuffisant pour effectuer cette opération d’épargne.',
                    ]);
                }


                $nouveauMontant =
                    $this
                        ->money(
                            $lockedObjectif
                                ->montant_actuel
                        )
                        ->plus(
                            $montantDecimal
                        )
                        ->toScale(3);


                /*
                 * montant_actuel n'est pas fillable.
                 *
                 * forceFill est volontaire ici car
                 * seul le service financier a le droit
                 * de modifier cette valeur.
                 */
                $lockedObjectif
                    ->forceFill([
                        'montant_actuel' =>
                            (string) $nouveauMontant,
                    ])
                    ->save();


                /*
                 * Transaction automatique.
                 */
                $lockedUser
                    ->transactions()
                    ->create([
                        'categorie_id' =>
                            $this
                                ->categorieSystemeEpargne()
                                ->id,

                        'objectif_epargne_id' =>
                            $lockedObjectif->id,

                        'montant' =>
                            (string) $montantDecimal,

                        'date' =>
                            now()
                                ->toDateString(),

                        'type' =>
                            TypeTransaction::DEPENSE->value,

                        'origine' =>
                            OrigineTransaction::OBJECTIF_EPARGNE->value,

                        'description' =>
                            'Objectif : '
                            . $lockedObjectif->nom,
                    ]);


                return $lockedObjectif
                    ->refresh();
            }
        );
    }


    /**
     * Retirer de l'épargne.
     */
    public function retirer(
        User $user,
        ObjectifEpargne $objectif,
        string $montant
    ): ObjectifEpargne {

        return DB::transaction(
            function () use (
                $user,
                $objectif,
                $montant
            ) {

                $lockedUser =
                    User::query()
                        ->whereKey(
                            $user->id
                        )
                        ->lockForUpdate()
                        ->firstOrFail();


                $lockedObjectif =
                    $lockedUser
                        ->objectifsEpargne()
                        ->whereKey(
                            $objectif->id
                        )
                        ->lockForUpdate()
                        ->firstOrFail();


                $montantDecimal =
                    $this->money(
                        $montant
                    );


                if (
                    $montantDecimal
                        ->compareTo(
                            BigDecimal::zero()
                        ) <= 0
                ) {

                    throw ValidationException::withMessages([
                        'montant' =>
                            'Le montant à retirer doit être strictement positif.',
                    ]);
                }


                $montantActuel =
                    $this->money(
                        $lockedObjectif
                            ->montant_actuel
                    );


                /*
                 * Impossible de retirer
                 * plus que l'épargne disponible.
                 */
                if (
                    $montantDecimal
                        ->compareTo(
                            $montantActuel
                        ) > 0
                ) {

                    throw ValidationException::withMessages([
                        'montant' =>
                            'Le montant demandé dépasse l’épargne disponible.',
                    ]);
                }


                $nouveauMontant =
                    $montantActuel
                        ->minus(
                            $montantDecimal
                        )
                        ->toScale(3);


                $lockedObjectif
                    ->forceFill([
                        'montant_actuel' =>
                            (string) $nouveauMontant,
                    ])
                    ->save();


                /*
                 * Retrait d'épargne =
                 * revenu interne.
                 */
                $lockedUser
                    ->transactions()
                    ->create([
                        'categorie_id' =>
                            $this
                                ->categorieSystemeEpargne()
                                ->id,

                        'objectif_epargne_id' =>
                            $lockedObjectif->id,

                        'montant' =>
                            (string) $montantDecimal,

                        'date' =>
                            now()
                                ->toDateString(),

                        'type' =>
                            TypeTransaction::REVENU->value,

                        'origine' =>
                            OrigineTransaction::OBJECTIF_EPARGNE->value,

                        'description' =>
                            'Retrait objectif : '
                            . $lockedObjectif->nom,
                    ]);


                return $lockedObjectif
                    ->refresh();
            }
        );
    }


    /**
     * Supprimer l'objectif.
     *
     * Si de l'argent reste :
     * restitution automatique.
     */
    public function delete(
        User $user,
        ObjectifEpargne $objectif
    ): void {

        DB::transaction(
            function () use (
                $user,
                $objectif
            ) {

                $lockedUser =
                    User::query()
                        ->whereKey(
                            $user->id
                        )
                        ->lockForUpdate()
                        ->firstOrFail();


                $lockedObjectif =
                    $lockedUser
                        ->objectifsEpargne()
                        ->whereKey(
                            $objectif->id
                        )
                        ->lockForUpdate()
                        ->firstOrFail();


                $montantRestant =
                    $this->money(
                        $lockedObjectif
                            ->montant_actuel
                    );


                /*
                 * Il reste de l'argent :
                 * on le restitue.
                 */
                if (
                    $montantRestant
                        ->compareTo(
                            BigDecimal::zero()
                        ) > 0
                ) {

                    $lockedUser
                        ->transactions()
                        ->create([
                            'categorie_id' =>
                                $this
                                    ->categorieSystemeEpargne()
                                    ->id,

                            'objectif_epargne_id' =>
                                $lockedObjectif->id,

                            'montant' =>
                                (string) $montantRestant,

                            'date' =>
                                now()
                                    ->toDateString(),

                            'type' =>
                                TypeTransaction::REVENU->value,

                            'origine' =>
                                OrigineTransaction::OBJECTIF_EPARGNE->value,

                            'description' =>
                                'Restitution suppression objectif : '
                                . $lockedObjectif->nom,
                        ]);


                    $lockedObjectif
                        ->forceFill([
                            'montant_actuel' =>
                                '0.000',
                        ])
                        ->save();
                }


                /*
                 * SoftDelete.
                 *
                 * Les transactions restent
                 * dans l'historique.
                 */
                $lockedObjectif->delete();
            }
        );
    }


    /**
     * Calcul de progression.
     */
    public function progression(
        ObjectifEpargne $objectif
    ): string {

        $actuel =
            $this->money(
                $objectif->montant_actuel
            );


        $cible =
            $this->money(
                $objectif->montant_cible
            );


        if (
            $cible->compareTo(
                BigDecimal::zero()
            ) <= 0
        ) {
            return '0.00';
        }


        return (string) $actuel
            ->multipliedBy('100')
            ->dividedBy(
                $cible,
                2,
                RoundingMode::HALF_UP
            );
    }


    /**
     * Objectif atteint ?
     */
    public function estAtteint(
        ObjectifEpargne $objectif
    ): bool {

        return $this
            ->money(
                $objectif->montant_actuel
            )
            ->compareTo(
                $this->money(
                    $objectif->montant_cible
                )
            ) >= 0;
    }


    /**
     * Catégorie technique obligatoire.
     */
    private function categorieSystemeEpargne(): Categorie
    {
        $categorie =
            Categorie::query()
                ->where(
                    'nom',
                    Categorie::NOM_CATEGORIE_EPARGNE
                )
                ->where(
                    'type',
                    TypeCategorie::GLOBALE->value
                )
                ->whereNull(
                    'user_id'
                )
                ->where(
                    'is_system',
                    true
                )
                ->first();


        if (!$categorie) {

            throw new LogicException(
                'La catégorie système "Objectif d’épargne" est absente. Exécutez le seeder des catégories globales.'
            );
        }


        return $categorie;
    }


    private function money(
        mixed $value
    ): BigDecimal {

        return BigDecimal::of(
            (string) ($value ?? '0')
        )->toScale(3);
    }
}