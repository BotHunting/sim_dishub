<?php
require_once '../../../core/auth.php';
sim_require_login('../login.php');
include_once 'header.php'; // This file includes config.php, so no direct change here.
require_once '../../../assets/config.php';

// Ambil id pinjaman dari URL
$id_pinjaman = (int) ($_GET['id'] ?? 0);

// Perbarui waktu kembali dan status pinjaman
$stmt = $koneksi->prepare("UPDATE pinjaman SET waktu_kembali = NOW(), status = 'Sudah Dikembalikan' WHERE id = ?");
$stmt->bind_param("i", $id_pinjaman);

if ($stmt->execute()) {
    echo "<script>alert('Barang telah berhasil dikembalikan');</script>";
} else {
    echo "<script>alert('Gagal mengembalikan barang.');</script>";
}
$stmt->close();

// Redirect ke halaman peminjaman
echo "<script>window.location.href = 'peminjaman.php';</script>";
?>
