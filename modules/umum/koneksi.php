<?php
// DELEGATE: koneksi terpusat ada di config/database.php (via assets/config.php shim)
require_once __DIR__ . '/../../assets/config.php';

// Set encoding UTF-8 untuk koneksi
$koneksi->set_charset("utf8");

// Fungsi untuk membersihkan input
function bersihkanInput($data)
{
    global $koneksi;
    return mysqli_real_escape_string($koneksi, stripslashes(htmlspecialchars(trim($data))));
}
