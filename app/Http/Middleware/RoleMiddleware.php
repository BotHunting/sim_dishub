<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Batasi rute hanya untuk role 'Kepala' (selaras sim_require_kepala()).
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user || $user->rules !== 'Kepala') {
            abort(403);
        }

        return $next($request);
    }
}
