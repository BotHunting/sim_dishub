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
