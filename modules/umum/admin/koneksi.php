<?php
// DELEGATE: koneksi terpusat ada di config/database.php (via assets/config.php shim)
require_once __DIR__ . '/../../../assets/config.php';

// Fungsi untuk membersihkan input dari potensi SQL Injection
function bersihkanInput($input)
{
    global $koneksi;
    return mysqli_real_escape_string($koneksi, htmlspecialchars($input));
}
