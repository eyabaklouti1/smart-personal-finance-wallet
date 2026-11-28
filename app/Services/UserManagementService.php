<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class UserManagementService
{
    /**
     * Suspendre un compte utilisateur.
     */
    public function suspend(User $user, int $adminId): bool
    {
        $changed = DB::transaction(function () use ($user) {

            $target = User::query()
                ->lockForUpdate()
                ->findOrFail($user->id);

            if (!$target->is_active) {
                return false;
            }

            $target->is_active = false;
            $target->suspended_at = now();

            $target->save();

            return true;
        });

        if ($changed) {
            Log::notice('User account suspended', [
                'admin_id' => $adminId,
                'user_id' => $user->id,
            ]);
        }

        return $changed;
    }

    /**
     * Réactiver un compte utilisateur.
     */
    public function activate(User $user, int $adminId): bool
    {
        $changed = DB::transaction(function () use ($user) {

            $target = User::query()
                ->lockForUpdate()
                ->findOrFail($user->id);

            if ($target->is_active) {
                return false;
            }

            $target->is_active = true;
            $target->suspended_at = null;

            $target->save();

            return true;
        });

        if ($changed) {
            Log::notice('User account activated', [
                'admin_id' => $adminId,
                'user_id' => $user->id,
            ]);
        }

        return $changed;
    }
}
