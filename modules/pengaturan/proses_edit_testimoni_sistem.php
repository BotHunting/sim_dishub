<?php
require_once '../../core/auth.php';
sim_require_login('../auth/login.php');
require_once '../../core/Csrf.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') { csrf_verify(); }
require_once '../../core/upload.php';
include_once '../../assets/config.php';

if (!isset($_POST['id'], $_POST['nama'], $_POST['jabatan'], $_POST['keterangan'])) {
    echo "Semua field harus diisi.";
    exit;
}

$id = (int) $_POST['id'];
$nama = trim($_POST['nama']);
$jabatan = trim($_POST['jabatan']);
$keterangan = trim($_POST['keterangan']);

// Ambil foto lama dari database
$stmt_lama = $koneksi->prepare("SELECT foto FROM testimoni_sistem WHERE id = ?");
$stmt_lama->bind_param("i", $id);
$stmt_lama->execute();
$stmt_lama->bind_result($foto_lama_db);
$stmt_lama->fetch();
$stmt_lama->close();

$foto = $foto_lama_db;
if (!empty($_FILES['foto']['name'])) {
    $baru = sim_save_upload($_FILES['foto'], '../../assets/img/testimonials/');
    if ($baru === null) {
        echo "Upload foto gagal. Pastikan file gambar (JPG/PNG/WebP/GIF) maksimal 5MB.";
        exit;
    }
    if (!empty($foto_lama_db)) {
        $path = '../../assets/img/testimonials/' . basename($foto_lama_db);
        if (is_file($path)) unlink($path);
    }
    $foto = $baru;
}

$sql = "UPDATE testimoni_sistem SET nama=?, jabatan=?, keterangan=?, foto=? WHERE id=?";
if ($stmt = $koneksi->prepare($sql)) {
    $stmt->bind_param("ssssi", $nama, $jabatan, $keterangan, $foto, $id);
    if ($stmt->execute()) {
        header("Location: testi_sistem.php");
        exit();
    }
    $stmt->close();
}
echo "Gagal memperbarui data.";
$koneksi->close();
