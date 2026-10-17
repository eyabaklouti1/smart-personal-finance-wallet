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
        if (! $request->user()) {
            abort(403);
        }

        $roleAttendu = RoleEnum::tryFrom($role);

        if (
            ! $roleAttendu ||
            $request->user()->role !== $roleAttendu
        ) {
            abort(403);
        }

        return $next($request);
    }
}
