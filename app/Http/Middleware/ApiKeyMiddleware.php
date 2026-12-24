<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiKeyMiddleware
{
    /**
     * Endpoint API Flutter — setara sim_api_require_key() di core/api_key.php.
     * Key dikirim via header X-API-Key atau query ?key=, dibandingkan
     * dengan DISHUB_API_KEY di .env (hash_equals, anti timing attack).
     */
    public function handle(Request $request, Closure $next): Response
    {
        $expected = (string) env('DISHUB_API_KEY', '');
        $provided = (string) ($request->header('X-API-Key') ?? $request->query('key', ''));

        if ($expected === '' || $provided === '' || !hash_equals($expected, $provided)) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 401);
        }

        return $next($request);
    }
}
