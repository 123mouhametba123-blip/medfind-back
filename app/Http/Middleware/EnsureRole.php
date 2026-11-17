<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    /**
     * Usage dans les routes : ->middleware('role:admin') ou ->middleware('role:admin,pharmacy')
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if ($user == null) {
            return response()->json(['message' => 'Non connecté.'], 401);
        }

        if (!in_array($user->role, $roles)) {
            return response()->json(['message' => 'Accès refusé pour votre rôle.'], 403);
        }

        return $next($request);
    }
}
