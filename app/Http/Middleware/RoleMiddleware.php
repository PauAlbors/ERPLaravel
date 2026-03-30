<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Allow access only if authenticated user role is inside allowed roles.
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // Profe yo te habia copiado esto y me ha petado jaja :(
        $user = $request->user();

        if (!$user) {
            abort(403);
        }

        if (!in_array($user->rol, $roles, true)) {
            abort(403);
        }

        return $next($request);
    }
}

