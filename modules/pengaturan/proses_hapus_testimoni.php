<?php
require_once '../../core/auth.php';
sim_require_login('../auth/login.php');
require_once '../../core/Csrf.php';
csrf_verify_request();
if (session_status() === PHP_SESSION_NONE) { session_start(); } 

// Sertakan file konfigurasi database
include_once '../../assets/config.php';

// Periksa apakah ID testimoni dikirim melalui metode GET
if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['id']) && is_numeric($_GET['id'])) {
    // Ambil ID testimoni dari URL
    $testimoni_id = (int) $_GET['id'];

    // Buat query untuk menghapus testimoni berdasarkan ID
    $sql = "DELETE FROM testimoni_pelayanan WHERE id = ?";

    // Persiapkan pernyataan SQL
    if ($stmt = $koneksi->prepare($sql)) {
        // Bind parameter ke pernyataan persiapan
        $stmt->bind_param("i", $testimoni_id);

        // Mencoba mengeksekusi pernyataan persiapan
        if ($stmt->execute()) {
            // Jika berhasil, redirect ke halaman setting pelayanan dengan pesan sukses
            header("location: setting_pelayanan.php?pesan=Testimoni berhasil dihapus.");
            exit;
        } else {
            // Jika terjadi kesalahan saat mengeksekusi pernyataan, tampilkan pesan error
            echo "Terjadi kesalahan saat menghapus testimoni.";
        }

        // Tutup pernyataan
        $stmt->close();
    } else {
        // Jika pernyataan persiapan gagal, tampilkan pesan error
        echo "Gagal mempersiapkan pernyataan SQL.";
    }
} else {
    // Jika tidak ada ID testimoni, redirect ke halaman setting pelayanan
    header("Location: setting_pelayanan.php");
    exit;
}
