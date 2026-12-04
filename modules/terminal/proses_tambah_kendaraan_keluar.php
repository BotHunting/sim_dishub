<?php
require_once '../../core/auth.php';
sim_require_login('login.php');
require_once '../../core/Csrf.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') { csrf_verify(); }
// Include file koneksi.php untuk menghubungkan ke database
include_once 'koneksi.php';

// Mengambil data yang dikirim melalui form
$nomor_kendaraan = trim($_POST['nomor_kendaraan'] ?? '');
$trayek = trim($_POST['trayek'] ?? '');
$waktu_kedatangan = $_POST['waktu_kedatangan'] ?? '';
$jumlah_penumpang_masuk = $_POST['jumlah_penumpang_masuk'] ?? 0;
$asal_terminal = trim($_POST['asal_terminal'] ?? '');
$waktu_keberangkatan = $_POST['waktu_keberangkatan'] ?? '';
$jumlah_penumpang_keluar = $_POST['jumlah_penumpang_keluar'] ?? 0;
$tujuan_terminal = trim($_POST['tujuan_terminal'] ?? '');
$retribusi = $_POST['retribusi'] ?? 0;

$sql_insert_keluar = "INSERT INTO kendaraan_keluar (nomor_kendaraan, trayek, waktu_kedatangan, jumlah_penumpang_masuk, asal_terminal, waktu_keberangkatan, jumlah_penumpang_keluar, tujuan_terminal, retribusi)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
$sql_delete_masuk = "DELETE FROM kendaraan_masuk WHERE nomor_kendaraan = ?";

$ok = false;
if ($stmt = $koneksi->prepare($sql_insert_keluar)) {
    $stmt->bind_param("sssdsissd", $nomor_kendaraan, $trayek, $waktu_kedatangan, $jumlah_penumpang_masuk, $asal_terminal, $waktu_keberangkatan, $jumlah_penumpang_keluar, $tujuan_terminal, $retribusi);
    $ok = $stmt->execute();
    $stmt->close();
}

if ($ok && ($stmt = $koneksi->prepare($sql_delete_masuk))) {
    $stmt->bind_param("s", $nomor_kendaraan);
    $stmt->execute();
    $stmt->close();
    header("Location: tambah_kendaraan.php?status=success");
    exit;
}

echo "Gagal menyimpan data.";
$koneksi->close();
