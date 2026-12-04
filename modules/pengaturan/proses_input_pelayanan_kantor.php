<?php
require_once '../../core/auth.php';
sim_require_login('../auth/login.php');
require_once '../../core/Csrf.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') { csrf_verify(); }
require_once '../../core/upload.php';
include_once '../../assets/config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = trim($_POST['nama'] ?? '');
    $jadwal = trim($_POST['jadwal'] ?? '');
    $keterangan = trim($_POST['keterangan'] ?? '');

    $foto_name = null;
    if (!empty($_FILES['foto'])) {
        $foto_name = sim_save_upload($_FILES['foto'], '../../assets/img/servis/');
        if ($foto_name === null) {
            echo "Upload foto gagal. Pastikan file gambar (JPG/PNG/WebP/GIF) maksimal 5MB.";
            exit;
        }
    }

    $sql = "INSERT INTO pelayanan_kantor (nama, jadwal, keterangan, foto) VALUES (?, ?, ?, ?)";
    if ($stmt = $koneksi->prepare($sql)) {
        $stmt->bind_param("ssss", $nama, $jadwal, $keterangan, $foto_name);
        if ($stmt->execute()) {
            sim_safe_redirect('setting_pelayanan_kantor.php');
        }
        $stmt->close();
    }
    echo "Gagal menyimpan data.";
    $koneksi->close();
}
