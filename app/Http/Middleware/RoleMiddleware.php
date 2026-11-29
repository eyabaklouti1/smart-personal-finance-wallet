<?php

namespace App\Http\Middleware;

use App\Enums\RoleEnum;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(
        Request $request,
        Closure $next,
        string $role
    ): Response {

        // 1. Vérifier l'authentification.
        $user = $request->user();

        if (! $user) {
            abort(403);
        }

        // 2. Vérifier que le rôle demandé existe.
        $roleAttendu = RoleEnum::tryFrom($role);

        if (! $roleAttendu) {
            abort(403);
        }

        // 3. Récupérer les rôles JSON de l'utilisateur.
        $rolesUtilisateur = $user->role;

        // 4. Vérifier que les rôles sont un tableau non vide.
        if (
            ! is_array($rolesUtilisateur) ||
            ! array_is_list($rolesUtilisateur) ||
            count($rolesUtilisateur) === 0
        ) {
            abort(403);
        }

        // 5. Vérifier que tous les rôles sont autorisés.
        $rolesAutorises = array_map(
            fn (RoleEnum $role) => $role->value,
            RoleEnum::cases()
        );

        foreach ($rolesUtilisateur as $roleUtilisateur) {

            if (
                ! is_string($roleUtilisateur) ||
                ! in_array(
                    $roleUtilisateur,
                    $rolesAutorises,
                    true
                )
            ) {
                abort(403);
            }
        }

        // 6. Vérifier que l'utilisateur possède le rôle demandé.
        if (! in_array(
            $roleAttendu->value,
            $rolesUtilisateur,
            true
        )) {
            abort(403);
        }

        return $next($request);
    }
}
