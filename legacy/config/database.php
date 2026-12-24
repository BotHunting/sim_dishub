<?php
/**
 * SIM DISHUB - Koneksi database tunggal (Single Source of Truth)
 *
 * Membaca kredensial dari environment (.env):
 *   DB_HOST, DB_PORT, DB_NAME, DB_USER, DB_PASS
 *
 * Menyediakan:
 *   - konstanta DB_HOST/DB_USER/DB_PASS/DB_NAME (kompatibilitas kode lama)
 *   - $koneksi (mysqli) — objek koneksi global yang dipakai seluruh modul
 *   - sim_db()        — helper untuk koneksi baru bila diperlukan
 */

require_once __DIR__ . '/app.php';

if (!defined('DB_HOST')) {
    define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
}
if (!defined('DB_PORT')) {
    define('DB_PORT', (int) (getenv('DB_PORT') ?: 3306));
}
if (!defined('DB_NAME')) {
    define('DB_NAME', getenv('DB_NAME') ?: 'dishub_sim');
}
if (!defined('DB_USER')) {
    define('DB_USER', getenv('DB_USER') ?: 'root');
}
if (!defined('DB_PASS')) {
    define('DB_PASS', getenv('DB_PASS') ?: '');
}

if (!function_exists('sim_db')) {
    /**
     * Mengembalikan koneksi mysqli baru (charset utf8mb4).
     * Melempar RuntimeException generik bila gagal — detail error tidak
     * pernah ditampilkan ke pengguna.
     */
    function sim_db(): mysqli
    {
        mysqli_report(MYSQLI_REPORT_OFF);
        $db = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);
        if ($db->connect_errno) {
            error_log('DB connect failed: ' . $db->connect_error);
            throw new RuntimeException('Koneksi database gagal.');
        }
        $db->set_charset('utf8mb4');
        return $db;
    }
}

// Koneksi global — kompatibel dengan seluruh kode lama yang memakai $koneksi
if (!isset($koneksi) || !($koneksi instanceof mysqli)) {
    try {
        $koneksi = sim_db();
    } catch (RuntimeException $e) {
        http_response_code(500);
        exit(APP_DEBUG ? $e->getMessage() : 'Layanan sedang tidak tersedia.');
    }
}
