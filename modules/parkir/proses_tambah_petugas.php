<?php
require_once '../../core/auth.php';
sim_require_login('login.php');
require_once '../../core/Csrf.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') { csrf_verify(); }
require_once '../../core/upload.php';
// Sertakan file koneksi.php
include_once '../../assets/config.php';

// Ambil data dari formulir tambah petugas
$nama = trim($_POST['nama'] ?? '');
$nip = trim($_POST['nip'] ?? '');
$jabatan = trim($_POST['jabatan'] ?? '');
$jadwal_kerja = trim($_POST['jadwal_kerja'] ?? '');
$telepon = trim($_POST['telepon'] ?? '');

// Upload foto dengan nama acak yang aman
$foto_name = null;
if (!empty($_FILES['foto']['name'])) {
    $foto_name = sim_save_upload($_FILES['foto'], 'assets/img/petugas/');
    if ($foto_name === null) {
        echo "Upload foto gagal. Pastikan file gambar maksimal 5MB.";
        exit;
    }
}

$sql = "INSERT INTO Petugas_parkir (nama, nip, jabatan, jadwal_kerja, telepon, foto) VALUES (?, ?, ?, ?, ?, ?)";
if ($stmt = $koneksi->prepare($sql)) {
    $stmt->bind_param("ssssss", $nama, $nip, $jabatan, $jadwal_kerja, $telepon, $foto_name);
    if ($stmt->execute()) {
        header("Location: tambah_petugas.php");
    } else {
        echo "Gagal menyimpan data.";
    }
    $stmt->close();
}

$koneksi->close();
