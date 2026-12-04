<?php
require_once '../../core/auth.php';
sim_require_login('login.php');
require_once '../../core/Csrf.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') { csrf_verify(); }
require_once '../../core/upload.php';
// Sertakan file koneksi.php
include_once '../../assets/config.php';

// Ambil data dari formulir tambah parkir
$lokasi = trim($_POST['lokasi'] ?? '');
$alamat = trim($_POST['alamat'] ?? '');
$keterangan = trim($_POST['keterangan'] ?? '');

// Upload foto dengan nama acak yang aman
$nama_foto = null;
if (!empty($_FILES['foto']['name'])) {
    $nama_foto = sim_save_upload($_FILES['foto'], 'assets/img/parkir/');
    if ($nama_foto === null) {
        echo "Upload foto gagal. Pastikan file gambar maksimal 5MB.";
        exit;
    }
}

$sql = "INSERT INTO parkir (lokasi, alamat, keterangan, foto) VALUES (?, ?, ?, ?)";
if ($stmt = $koneksi->prepare($sql)) {
    $stmt->bind_param("ssss", $lokasi, $alamat, $keterangan, $nama_foto);
    if ($stmt->execute()) {
        header("Location: tambah_parkir.php");
    } else {
        echo "Gagal menyimpan data.";
    }
    $stmt->close();
}

$koneksi->close();
?>
