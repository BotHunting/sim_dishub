<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

/**
 * Base controller untuk endpoint API Flutter (port dari modules/api/*.php).
 *
 * Menyamakan perilaku sim_api_cors_headers() di core/api_key.php legacy:
 * header Access-Control-Allow-Origin hanya dikirim bila env
 * DISHUB_API_ALLOWED_ORIGINS terisi (comma-separated) DAN Origin request
 * ada di dalam whitelist. Selain itu tidak ada header CORS (same-origin only).
 */
abstract class ApiController extends Controller
{
    protected function apiJson(mixed $data, int $status = 200): JsonResponse
    {
        $response = response()->json($data, $status);
        $this->applyLegacyCors($response);

        return $response;
    }

    /**
     * Set CORS headers sesuai whitelist DISHUB_API_ALLOWED_ORIGINS.
     */
    private function applyLegacyCors(JsonResponse $response): void
    {
        $allowed = (string) env('DISHUB_API_ALLOWED_ORIGINS', '');
        if ($allowed === '') {
            return;
        }

        $origin = (string) request()->header('Origin', '');
        $origins = array_map('trim', explode(',', $allowed));

        if ($origin !== '' && in_array($origin, $origins, true)) {
            $response->headers->set('Access-Control-Allow-Origin', $origin);
            $response->headers->set('Vary', 'Origin');
        }
    }
}
