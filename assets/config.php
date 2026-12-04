<?php
/**
 * SHIM KOMPATIBILITAS — file ini didelegasikan ke config/database.php
 * (Single Source of Truth). Seluruh include lama 'assets/config.php'
 * tetap berfungsi tanpa perubahan.
 */
require_once __DIR__ . '/../config/database.php';

// Helper global + CSRF (auto-load untuk semua halaman yang include config)
require_once __DIR__ . '/../core/Functions.php';
require_once __DIR__ . '/../core/Csrf.php';

// Pastikan tabel `pegawai_pkb` tersedia (pertahankan perilaku lama)
$result = $koneksi->query("SHOW TABLES LIKE 'pegawai_pkb'");
if ($result && $result->num_rows == 0) {
    die("Tabel `pegawai_pkb` tidak ditemukan di database. Pastikan tabel sudah dibuat.");
}
