<?php
require_once __DIR__ . '/../../core/auth.php';
sim_require_login('../auth/login.php');
require_once __DIR__ . '/../../assets/config.php';

// Ambil nama file dari URL — hanya basename, tanpa path traversal
$file_name = isset($_GET['file']) ? basename($_GET['file']) : '';
if ($file_name === '' || !preg_match('/^[\w.\- ]+$/', $file_name)) {
    http_response_code(400);
    exit("Nama file tidak valid.");
}

// Lokasi folder tempat menyimpan file
$folder_path = 'templates/anjab/';
$file_path = $folder_path . $file_name;

// Pastikan file hasil resolusi tetap di dalam folder yang diizinkan
$real = realpath($file_path);
$base = realpath($folder_path);
if ($real === false || $base === false || strpos($real, $base) !== 0) {
    http_response_code(404);
    exit("File tidak ditemukan.");
}

// Periksa apakah file ada
if (is_file($real)) {
    // Header untuk menentukan jenis konten
    header('Content-Type: application/pdf');
    header('Content-Disposition: inline; filename="' . $file_name . '"');
    header('Content-Transfer-Encoding: binary');
    header('Accept-Ranges: bytes');

    // Baca file dan tampilkan kontennya
    readfile($real);
} else {
    echo "File tidak ditemukan.";
}
