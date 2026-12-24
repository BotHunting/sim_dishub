<?php
// DELEGATE: koneksi terpusat ada di config/database.php (via assets/config.php shim)
require_once __DIR__ . '/../../../assets/config.php';

// Fungsi bersihkanInput DIHAPUS — menggunakan mysqli_real_escape_string + htmlspecialchars
// bersama-sama adalah ANTI-POLA keamanan. Gunakan prepared statement ($koneksi->prepare)
// untuk query SQL dan fungsi e() dari core/Functions.php untuk output HTML.