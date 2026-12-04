<?php
require_once '../../core/auth.php';
sim_require_login('../auth/login.php');
require_once '../../core/Csrf.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') { csrf_verify(); }
require_once '../../core/upload.php';
include_once '../../assets/config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = trim($_POST['nama'] ?? '');
    $jabatan = trim($_POST['jabatan'] ?? '');
    $keterangan = trim($_POST['keterangan'] ?? '');

    $foto_name = null;
    if (!empty($_FILES['foto'])) {
        $foto_name = sim_save_upload($_FILES['foto'], '../../assets/img/testimonials/');
        if ($foto_name === null) {
            echo "Upload foto gagal. Pastikan file gambar (JPG/PNG/WebP/GIF) maksimal 5MB.";
            exit;
        }
    }

    $sql = "INSERT INTO testimoni_sistem (nama, jabatan, keterangan, foto) VALUES (?, ?, ?, ?)";
    if ($stmt = $koneksi->prepare($sql)) {
        $stmt->bind_param("ssss", $nama, $jabatan, $keterangan, $foto_name);
        if ($stmt->execute()) {
            sim_safe_redirect('../publik/about.php');
        }
        $stmt->close();
    }
    echo "Gagal menyimpan data.";
    $koneksi->close();
}
