<?php
require_once '../../core/auth.php';
sim_require_login('login.php');
require_once '../../core/Csrf.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') { csrf_verify(); }
require_once '../../core/upload.php';
// Sertakan file koneksi.php
include_once '../../assets/config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = (int) ($_POST['id'] ?? 0);
    $lokasi = trim($_POST['lokasi'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $keterangan = trim($_POST['keterangan'] ?? '');

    if (!empty($_FILES['foto']['name'])) {
        $foto_path = sim_save_upload($_FILES['foto'], 'assets/img/parkir/');
        if ($foto_path === null) {
            header("location: tambah_parkir.php?pesan=edit_gagal");
            exit;
        }
        $sql = "UPDATE parkir SET lokasi=?, alamat=?, keterangan=?, foto=? WHERE id=?";
        $stmt = $koneksi->prepare($sql);
        $stmt->bind_param("ssssi", $lokasi, $alamat, $keterangan, $foto_path, $id);
    } else {
        $sql = "UPDATE parkir SET lokasi=?, alamat=?, keterangan=? WHERE id=?";
        $stmt = $koneksi->prepare($sql);
        $stmt->bind_param("sssi", $lokasi, $alamat, $keterangan, $id);
    }

    if ($stmt && $stmt->execute()) {
        header("location: tambah_parkir.php?pesan=edit_sukses");
    } else {
        header("location: tambah_parkir.php?pesan=edit_gagal");
    }
    if ($stmt) $stmt->close();
} else {
    header("location: tambah_parkir.php?pesan=edit_gagal");
}

$koneksi->close();
