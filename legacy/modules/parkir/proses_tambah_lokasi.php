<?php
require_once '../../core/auth.php';
sim_require_login('../auth/login.php');
require_once '../../core/Csrf.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') { csrf_verify(); }
// Sertakan file koneksi.php
include_once '../../assets/config.php';

// Periksa apakah data terkirim melalui metode POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $lokasi = trim($_POST['lokasi'] ?? '');

    $sql = "INSERT INTO parkir (lokasi) VALUES (?)";
    if ($stmt = $koneksi->prepare($sql)) {
        $stmt->bind_param("s", $lokasi);
        if ($stmt->execute()) {
            header("Location: tambah_lokasi.php?message=" . urlencode("Data lokasi berhasil disimpan."));
            exit();
        }
        $stmt->close();
    }
    echo "Gagal menyimpan data.";
}

$koneksi->close();
