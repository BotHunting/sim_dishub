<?php
require_once '../../core/auth.php';
sim_require_login('login.php');
require_once '../../core/Csrf.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') { csrf_verify(); }
// Include file koneksi.php untuk menghubungkan ke database
include_once 'koneksi.php';

// Mengambil data yang dikirim melalui form
$nomor_kendaraan = trim($_POST['nomor_kendaraan'] ?? '');
$trayek = trim($_POST['trayek'] ?? '');
$waktu_kedatangan = $_POST['waktu_kedatangan'] ?? '';
$jumlah_penumpang_masuk = $_POST['jumlah_penumpang_masuk'] ?? 0;
$asal_terminal = trim($_POST['asal_terminal'] ?? '');

$sql = "INSERT INTO kendaraan_masuk (nomor_kendaraan, trayek, waktu_kedatangan, jumlah_penumpang_masuk, asal_terminal) VALUES (?, ?, ?, ?, ?)";
if ($stmt = $koneksi->prepare($sql)) {
    $stmt->bind_param("sssds", $nomor_kendaraan, $trayek, $waktu_kedatangan, $jumlah_penumpang_masuk, $asal_terminal);
    if ($stmt->execute()) {
        header("Location: tambah_kendaraan.php");
    } else {
        echo "Gagal menyimpan data.";
    }
    $stmt->close();
}

$koneksi->close();
