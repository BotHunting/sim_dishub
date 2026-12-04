<?php
require_once '../../core/auth.php';
sim_require_login('../auth/login.php');
require_once '../../core/Csrf.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') { csrf_verify(); }
require_once '../../core/upload.php';
include_once '../../assets/config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = (int) ($_POST['id'] ?? 0);
    $sebutan = trim($_POST['sebutan'] ?? '');
    $harga = $_POST['harga'] ?? 0;
    $nama = trim($_POST['nama'] ?? '');
    $keterangan = trim($_POST['keterangan'] ?? '');
    $pejabat = trim($_POST['pejabat'] ?? '');

    // Ambil nama file lama dari database (bukan dari POST) untuk di-unlink
    $stmt_lama = $koneksi->prepare("SELECT foto, gambar FROM testimoni_pelayanan WHERE id = ?");
    $stmt_lama->bind_param("i", $id);
    $stmt_lama->execute();
    $stmt_lama->bind_result($foto_lama_db, $gambar_lama_db);
    $stmt_lama->fetch();
    $stmt_lama->close();

    $foto = $foto_lama_db;
    if (!empty($_FILES['foto']['name'])) {
        $baru = sim_save_upload($_FILES['foto'], '../../assets/img/trainers/');
        if ($baru === null) {
            echo "Upload foto gagal.";
            exit;
        }
        if (!empty($foto_lama_db)) {
            $path = '../../assets/img/trainers/' . basename($foto_lama_db);
            if (is_file($path)) unlink($path);
        }
        $foto = $baru;
    }

    $gambar = $gambar_lama_db;
    if (!empty($_FILES['gambar']['name'])) {
        $baru = sim_save_upload($_FILES['gambar'], '../../assets/img/pelayanan/');
        if ($baru === null) {
            echo "Upload gambar gagal.";
            exit;
        }
        if (!empty($gambar_lama_db)) {
            $path = '../../assets/img/pelayanan/' . basename($gambar_lama_db);
            if (is_file($path)) unlink($path);
        }
        $gambar = $baru;
    }

    $sql = "UPDATE testimoni_pelayanan SET sebutan=?, harga=?, nama=?, keterangan=?, pejabat=?, foto=?, gambar=? WHERE id=?";
    if ($stmt = $koneksi->prepare($sql)) {
        $stmt->bind_param("sdsssssi", $sebutan, $harga, $nama, $keterangan, $pejabat, $foto, $gambar, $id);
        if ($stmt->execute()) {
            header("Location: setting_pelayanan.php");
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
