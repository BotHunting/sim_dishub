<?php
/**
 * API key guard untuk endpoint crudflutter/ (konsumsi aplikasi Flutter).
 *
 * Klien wajib mengirim header:  X-API-Key: <key>
 * Key dibaca dari environment variable DISHUB_API_KEY.
 * Set di server, misalnya:  SetEnv DISHUB_API_KEY "..."  (Apache)
 * atau export DISHUB_API_KEY=... (CLI/FPM pool).
 */

if (!function_exists('sim_api_require_key')) {
    function sim_api_require_key(): void
    {
        $key = getenv('DISHUB_API_KEY');
        if ($key === false || $key === '') {
            http_response_code(500);
            header('Content-Type: application/json');
            exit(json_encode(['message' => 'API key belum dikonfigurasi (DISHUB_API_KEY).']));
        }
        $provided = $_SERVER['HTTP_X_API_KEY'] ?? '';
        if ($provided === '' || !hash_equals($key, $provided)) {
            http_response_code(401);
            header('Content-Type: application/json');
            exit(json_encode(['message' => 'Unauthorized']));
        }
    }
}

if (!function_exists('sim_api_cors_headers')) {
    /**
     * Set CORS headers untuk endpoint API.
     * Origin diizinkan via environment variable DISHUB_API_ALLOWED_ORIGINS
     * (comma-separated). Default: hanya same-origin (tidak set header).
     * Contoh: DISHUB_API_ALLOWED_ORIGINS="https://app.example.com,https://dev.example.com"
     */
    function sim_api_cors_headers(): void
    {
        $allowed = getenv('DISHUB_API_ALLOWED_ORIGINS');
        if ($allowed === false || $allowed === '') {
            // Tidak set header CORS → browser akan menolak cross-origin request
            // kecuali request berasal dari same-origin.
            return;
        }

        $origins = array_map('trim', explode(',', $allowed));
        $origin = $_SERVER['HTTP_ORIGIN'] ?? '';

        if ($origin !== '' && in_array($origin, $origins, true)) {
            header("Access-Control-Allow-Origin: $origin");
            header('Vary: Origin');
        }

        // Handle preflight
        if (($_SERVER['REQUEST_METHOD'] ?? '') === 'OPTIONS') {
            header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
            header('Access-Control-Allow-Headers: Content-Type, X-API-Key');
            header('Access-Control-Max-Age: 86400');
            http_response_code(204);
            exit;
        }
    }
}