<?php
/**
 * SIM DISHUB - Proteksi CSRF (Fase 4).
 *
 * Cara pakai di form:
 *   <?php require_once '.../core/Csrf.php'; ?>
 *   <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
 *
 * Di handler POST:
 *   csrf_verify();   // exit 419 bila token tidak valid
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        if (empty($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf'];
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field(): string
    {
        return '<input type="hidden" name="csrf_token" value="' . csrf_token() . '">';
    }
}

if (!function_exists('csrf_verify')) {
    /** Verifikasi token dari POST. Panggil di awal handler POST. */
    function csrf_verify(): void
    {
        $token = $_POST['csrf_token'] ?? '';
        if (!is_string($token) || !hash_equals($_SESSION['_csrf'] ?? '', $token)) {
            http_response_code(419);
            exit('Sesi kedaluwarsa atau token tidak valid. Muat ulang halaman.');
        }
    }
}

if (!function_exists('csrf_verify_request')) {
    /**
     * Verifikasi token dari $_REQUEST (GET/POST) — untuk handler hapus_*
     * yang masih memakai link GET. Token dikirim via query param
     * ?csrf_token=... pada link hapus.
     */
    function csrf_verify_request(): void
    {
        $token = $_REQUEST['csrf_token'] ?? '';
        if (!is_string($token) || !hash_equals($_SESSION['_csrf'] ?? '', $token)) {
            http_response_code(419);
            exit('Sesi kedaluwarsa atau token tidak valid. Muat ulang halaman.');
        }
    }
}
