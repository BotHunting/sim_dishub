<?php
require_once '../../core/auth.php';
sim_require_login('login.php');
require_once '../../core/Csrf.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') { csrf_verify(); }
require_once '../../core/upload.php';
// Sertakan file koneksi.php
include_once 'koneksi.php';

// Ambil data dari formulir tambah terminal
$lokasi = trim($_POST['lokasi'] ?? '');
$alamat = trim($_POST['alamat'] ?? '');
$keterangan = trim($_POST['keterangan'] ?? '');

// Upload foto dengan nama acak yang aman
$nama_foto = null;
if (!empty($_FILES['foto']['name'])) {
    $nama_foto = sim_save_upload($_FILES['foto'], 'assets/img/terminal/');
    if ($nama_foto === null) {
        echo "Upload foto gagal. Pastikan file gambar maksimal 5MB.";
        exit;
    }
}

$sql = "INSERT INTO terminal (lokasi, alamat, keterangan, foto) VALUES (?, ?, ?, ?)";
if ($stmt = $koneksi->prepare($sql)) {
    $stmt->bind_param("ssss", $lokasi, $alamat, $keterangan, $nama_foto);
    if ($stmt->execute()) {
        header("Location: tambah_terminal.php");
    } else {
        echo "Gagal menyimpan data.";
    }
    $stmt->close();
}

$koneksi->close();
