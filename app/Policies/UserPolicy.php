<?php

namespace App\Policies;

use App\Enums\RoleEnum;
use App\Models\User;
use BackedEnum;

class UserPolicy
{
    public function viewAny(User $actor): bool
    {
        return $this->isAdmin($actor);
    }

    public function suspend(User $actor, User $target): bool
    {
        return $this->isAdmin($actor)
            && $this->isRegularUser($target)
            && !$actor->is($target);
    }

    public function activate(User $actor, User $target): bool
    {
        return $this->isAdmin($actor)
            && $this->isRegularUser($target)
            && !$actor->is($target);
    }

    private function isAdmin(User $user): bool
    {
        return $this->roleValue($user)
            === RoleEnum::ADMINISTRATEUR->value;
    }

    private function isRegularUser(User $user): bool
    {
        return $this->roleValue($user)
            === RoleEnum::UTILISATEUR->value;
    }

    private function roleValue(User $user): string
    {
        $role = $user->role;

        return $role instanceof BackedEnum
            ? (string) $role->value
            : (string) $role;
    }
}