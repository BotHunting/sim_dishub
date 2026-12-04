<?php
require_once '../../core/auth.php';
sim_require_login('login.php');
require_once '../../core/Csrf.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') { csrf_verify(); }
require_once '../../core/upload.php';
// Periksa apakah ada pengiriman data melalui metode POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Periksa apakah ID petugas telah dikirim melalui metode POST
    if (isset($_POST['id'])) {
        // Sertakan file koneksi.php
        include_once 'koneksi.php';

        $id = (int) $_POST['id'];
        $nama = trim($_POST['nama'] ?? '');
        $nip = trim($_POST['nip'] ?? '');
        $jabatan = trim($_POST['jabatan'] ?? '');
        $jadwal_kerja = trim($_POST['jadwal_kerja'] ?? '');
        $telepon = trim($_POST['telepon'] ?? '');

        // Periksa apakah file foto diunggah
        if (!empty($_FILES['foto']['name'])) {
            $foto_name = sim_save_upload($_FILES['foto'], 'assets/img/petugas/');
            if ($foto_name === null) {
                header("Location: edit_petugas.php?id=$id&error=fileerror");
                exit();
            }
            $sql = "UPDATE petugas SET nama=?, nip=?, jabatan=?, jadwal_kerja=?, telepon=?, foto=? WHERE id=?";
            $stmt = $koneksi->prepare($sql);
            $stmt->bind_param("ssssssi", $nama, $nip, $jabatan, $jadwal_kerja, $telepon, $foto_name, $id);
        } else {
            $sql = "UPDATE petugas SET nama=?, nip=?, jabatan=?, jadwal_kerja=?, telepon=? WHERE id=?";
            $stmt = $koneksi->prepare($sql);
            $stmt->bind_param("sssssi", $nama, $nip, $jabatan, $jadwal_kerja, $telepon, $id);
        }

        if ($stmt && $stmt->execute()) {
            header("Location: tambah_petugas.php?id=$id&edit=success");
            exit();
        } else {
            header("Location: edit_petugas.php?id=$id&error=sqlerror");
            exit();
        }
    }
}

// Jika pengguna mencoba mengakses halaman ini secara langsung tanpa menggunakan metode POST atau tanpa mengirimkan ID petugas, kembalikan ke halaman edit_petugas.php
header("Location: tambah_petugas.php");
exit();
