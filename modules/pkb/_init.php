<?php
/**
 * Bootstrap bersama modul PKB (UPT PKB).
 *
 * Memuat Single Source of Truth:
 *   - config/database.php  -> $koneksi (mysqli)
 *   - core/Functions.php   -> helper global (e(), dll.)
 *   - core/Csrf.php        -> csrf_token(), csrf_field(), csrf_verify()
 *   - core/auth.php        -> sim_require_login(), sim_is_logged_in()
 *
 * File di root modul  : require_once __DIR__ . '/_init.php';
 * File di sub-modul   : require_once __DIR__ . '/../_init.php';
 */

require_once __DIR__ . '/../../assets/config.php';
require_once __DIR__ . '/../../core/auth.php';
require_once __DIR__ . '/../../core/Csrf.php';

if (!function_exists('pkb_count')) {
    /**
     * COUNT(*) aman untuk tabel PKB (nama tabel di-whitelist,
     * bukan input user). Mengembalikan 0 bila query gagal.
     */
    function pkb_count(mysqli $koneksi, string $tabel): int
    {
        static $allowed = [
            'pegawai_pkb', 'mutasi_masuk', 'mutasi_keluar',
            'numpanguji_masuk', 'numpanguji_keluar',
            'rubah_bentuk', 'rubah_sifat', 'kendaraan',
        ];
        if (!in_array($tabel, $allowed, true)) {
            return 0;
        }
        $stmt = $koneksi->prepare("SELECT COUNT(*) AS total FROM `$tabel`");
        if (!$stmt) {
            error_log("pkb_count prepare gagal [$tabel]: " . $koneksi->error);
            return 0;
        }
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return (int) ($row['total'] ?? 0);
    }
}
