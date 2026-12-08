<?php
require_once '../../core/auth.php';
sim_require_login('../auth/login.php');
// Koneksi ke database
include_once '../../assets/config.php';

// Periksa apakah parameter nomor kendaraan telah diterima dari request GET
if (isset($_GET['nomor_kendaraan'])) {
    // Gunakan prepared statement untuk mencegah SQL Injection
    $stmt = $koneksi->prepare("SELECT trayek FROM kendaraan_masuk WHERE nomor_kendaraan = ?");
    $stmt->bind_param("s", $_GET['nomor_kendaraan']);
    $stmt->execute();
    $result = $stmt->get_result();

    // Periksa apakah hasil query mengembalikan baris data
    if ($result->num_rows > 0) {
        // Ambil nilai trayek dari baris data pertama
        $row = $result->fetch_assoc();
        $trayek = $row['trayek'];

        // Mengembalikan nilai trayek sebagai respons AJAX
        echo $trayek;
    } else {
        // Jika tidak ada data yang cocok, kembalikan pesan kosong
        echo "";
    }

    // Tutup statement dan koneksi
    $stmt->close();
    $koneksi->close();
}