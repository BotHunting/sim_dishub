<?php
/**
 * SIM DISHUB - Konfigurasi aplikasi (Single Source of Truth)
 *
 * File ini memuat .env, mendefinisikan konstanta global, dan mengatur
 * timezone serta mode debug. Jangan pernah menaruh kredensial langsung
 * di file ini — gunakan .env (tidak di-commit).
 */

// --- Load .env -------------------------------------------------------------
if (!function_exists('sim_load_env')) {
    function sim_load_env(string $path): void
    {
        if (!is_file($path)) {
            return;
        }
        foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
                continue;
            }
            [$key, $value] = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value);
            // Hapus quote pembungkus bila ada
            if (strlen($value) >= 2 && ($value[0] === '"' || $value[0] === "'") && $value[-1] === $value[0]) {
                $value = substr($value, 1, -1);
            }
            if ($key !== '' && getenv($key) === false) {
                putenv("$key=$value");
                $_ENV[$key] = $value;
            }
        }
    }
}

sim_load_env(__DIR__ . '/../.env');

// --- Konstanta aplikasi ----------------------------------------------------
if (!defined('APP_NAME')) {
    define('APP_NAME', getenv('APP_NAME') ?: 'SIM DISHUB Fakfak');
}
if (!defined('APP_DEBUG')) {
    define('APP_DEBUG', filter_var(getenv('APP_DEBUG') ?: 'false', FILTER_VALIDATE_BOOLEAN));
}
if (!defined('BASE_URL')) {
    // Override via .env (APP_URL) bila deploy di subdirektori/domain tertentu.
    // Bila kosong: auto-deteksi subdirektori deploy (mis. /sim_dishub) dengan
    // membandingkan SCRIPT_FILENAME (filesystem) vs SCRIPT_NAME (URL).
    $base = rtrim((string)(getenv('APP_URL') ?: ''), '/');
    if ($base === '' && !empty($_SERVER['SCRIPT_FILENAME']) && !empty($_SERVER['SCRIPT_NAME'])) {
        $appRoot = str_replace('\\', '/', realpath(dirname(__DIR__)) ?: '');
        $scriptFs = str_replace('\\', '/', realpath($_SERVER['SCRIPT_FILENAME']) ?: '');
        if ($appRoot !== '' && $scriptFs !== '' && str_starts_with($scriptFs, $appRoot)) {
            $rel = substr($scriptFs, strlen($appRoot)); // contoh: "/modules/umum/index.php"
            $name = '/' . ltrim(str_replace('\\', '/', $_SERVER['SCRIPT_NAME']), '/');
            if ($rel !== '' && str_ends_with($name, $rel)) {
                $base = substr($name, 0, -strlen($rel));
            }
        }
    }
    define('BASE_URL', $base);
}
if (!defined('APP_TIMEZONE')) {
    define('APP_TIMEZONE', getenv('APP_TIMEZONE') ?: 'Asia/Jayapura');
}

date_default_timezone_set(APP_TIMEZONE);

// --- Session cookie security (fallback jika core/auth.php tidak di-include) --
if (session_status() === PHP_SESSION_NONE) {
    $secure = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => $secure,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// Error handling aman: detail error hanya tampil saat APP_DEBUG=true
if (APP_DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE);
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
}