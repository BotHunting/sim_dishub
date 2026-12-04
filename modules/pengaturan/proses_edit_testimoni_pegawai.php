<?php
require_once '../../core/auth.php';
sim_require_login('../auth/login.php');
require_once '../../core/Csrf.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') { csrf_verify(); }
require_once '../../core/upload.php';
include_once '../../assets/config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = (int) ($_POST['id'] ?? 0);
    $nama = trim($_POST['nama'] ?? '');
    $jabatan = trim($_POST['jabatan'] ?? '');
    $keterangan = trim($_POST['keterangan'] ?? '');

    // Ambil foto lama dari database (bukan input user)
    $stmt_lama = $koneksi->prepare("SELECT foto FROM testimoni_pegawai WHERE id = ?");
    $stmt_lama->bind_param("i", $id);
    $stmt_lama->execute();
    $stmt_lama->bind_result($foto_lama_db);
    $stmt_lama->fetch();
    $stmt_lama->close();

    $foto = $foto_lama_db;
    if (!empty($_FILES['foto']['name'])) {
        $baru = sim_save_upload($_FILES['foto'], '../../assets/img/team/');
        if ($baru === null) {
            echo "Upload foto gagal.";
            exit;
        }
        if (!empty($foto_lama_db)) {
            $path = '../../assets/img/team/' . basename($foto_lama_db);
            if (is_file($path)) unlink($path);
        }
        $foto = $baru;
    }

    $sql = "UPDATE testimoni_pegawai SET nama=?, jabatan=?, keterangan=?, foto=? WHERE id=?";
    if ($stmt = $koneksi->prepare($sql)) {
        $stmt->bind_param("ssssi", $nama, $jabatan, $keterangan, $foto, $id);
        if ($stmt->execute()) {
            header("Location: testi_pegawai.php");
            exit();
        }
        $stmt->close();
    }

    echo "Terjadi kesalahan. Silakan coba lagi.";
    $koneksi->close();
} else {
    header("location: error.php");
    exit();
}
