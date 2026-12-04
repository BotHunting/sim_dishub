<?php
require_once '../../core/auth.php';
sim_require_login('../auth/login.php');
require_once '../../core/Csrf.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') { csrf_verify(); }
require_once '../../core/upload.php';
include_once '../../assets/config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sebutan = trim($_POST['sebutan'] ?? '');
    $harga = $_POST['harga'] ?? 0;
    $nama = trim($_POST['nama'] ?? '');
    $keterangan = trim($_POST['keterangan'] ?? '');
    $pejabat = trim($_POST['pejabat'] ?? '');

    $foto_name = null;
    if (!empty($_FILES['foto'])) {
        $foto_name = sim_save_upload($_FILES['foto'], '../../assets/img/trainers/');
        if ($foto_name === null) {
            echo "Upload foto gagal. Pastikan file gambar (JPG/PNG/WebP/GIF) maksimal 5MB.";
            exit;
        }
    }

    $gambar_name = null;
    if (!empty($_FILES['gambar'])) {
        $gambar_name = sim_save_upload($_FILES['gambar'], '../../assets/img/pelayanan/');
        if ($gambar_name === null) {
            echo "Upload gambar gagal. Pastikan file gambar (JPG/PNG/WebP/GIF) maksimal 5MB.";
            exit;
        }
    }

    $sql = "INSERT INTO testimoni_pelayanan (sebutan, harga, nama, keterangan, pejabat, foto, gambar)
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    if ($stmt = $koneksi->prepare($sql)) {
        $stmt->bind_param("sdssss", $sebutan, $harga, $nama, $keterangan, $pejabat, $foto_name, $gambar_name);
        if ($stmt->execute()) {
            sim_safe_redirect('../publik/courses.php');
        }
        $stmt->close();
    }
    echo "Gagal menyimpan data.";
    $koneksi->close();
}
