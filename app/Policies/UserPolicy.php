<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * Autoriser l'affichage de la liste des utilisateurs.
     */
    public function viewAny(User $actor): bool
    {
        return $actor->isAdministrateur();
    }

    /**
     * Autoriser la suspension d'un utilisateur.
     */
    public function suspend(User $actor, User $target): bool
    {
        return $actor->isAdministrateur()
            && $target->isUtilisateur()
            && ! $target->isAdministrateur()
            && ! $actor->is($target);
    }

    /**
     * Autoriser la réactivation d'un utilisateur.
     */
    public function activate(User $actor, User $target): bool
    {
        return $actor->isAdministrateur()
            && $target->isUtilisateur()
            && ! $target->isAdministrateur()
            && ! $actor->is($target);
    }
}
