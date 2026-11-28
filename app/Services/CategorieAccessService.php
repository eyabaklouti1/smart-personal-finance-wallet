<?php

namespace App\Services;

use App\Enums\TypeCategorie;
use App\Models\Categorie;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\ValidationException;

class CategorieAccessService
{
    /**
     * Requête contenant toutes les catégories
     * utilisables normalement par l'utilisateur.
     *
     * Les catégories système sont exclues.
     */
    public function queryForUser(
        User $user
    ): Builder {

        return Categorie::query()
            ->where(
                'is_system',
                false
            )
            ->where(
                function (Builder $query) use ($user) {

                    /*
                     * Catégories globales normales.
                     */
                    $query->where(
                        function (Builder $query) {

                            $query
                                ->where(
                                    'type',
                                    TypeCategorie::GLOBALE->value
                                )
                                ->whereNull(
                                    'user_id'
                                );
                        }
                    )

                    /*
                     * Ou catégories personnelles
                     * appartenant au user connecté.
                     */
                        ->orWhere(
                            function (Builder $query) use ($user) {

                                $query
                                    ->where(
                                        'type',
                                        TypeCategorie::PERSONNALISEE->value
                                    )
                                    ->where(
                                        'user_id',
                                        $user->id
                                    );
                            }
                        );
                }
            );
    }

    /**
     * Vérifie qu'une catégorie peut
     * être utilisée par l'utilisateur.
     */
    public function findAccessibleForUser(
        User $user,
        int $categorieId
    ): Categorie {

        $categorie =
            $this
                ->queryForUser($user)
                ->whereKey(
                    $categorieId
                )
                ->first();

        if (! $categorie) {

            throw ValidationException::withMessages([
                'categorie_id' => 'La catégorie sélectionnée n’est pas disponible.',
            ]);
        }

        return $categorie;
    }

    /**
     * Catégories à envoyer aux formulaires.
     */
    public function categoriesForUser(
        User $user
    ): array {

        $globalCategories =
            $this
                ->queryForUser($user)
                ->where(
                    'type',
                    TypeCategorie::GLOBALE->value
                )
                ->whereNull(
                    'user_id'
                )
                ->orderBy('nom')
                ->get();

        $personalCategories =
            $this
                ->queryForUser($user)
                ->where(
                    'type',
                    TypeCategorie::PERSONNALISEE->value
                )
                ->where(
                    'user_id',
                    $user->id
                )
                ->orderBy('nom')
                ->get();

        return [
            $globalCategories,
            $personalCategories,
        ];
    }
}
