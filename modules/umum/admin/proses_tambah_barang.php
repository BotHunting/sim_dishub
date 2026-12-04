<?php
require_once '../../../core/auth.php';
sim_require_login('../login.php');
require_once '../../../core/Csrf.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') { csrf_verify(); }
// Pastikan form telah di-submit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Include koneksi database
    require_once '../../../assets/config.php';

    // Tangkap data dari form
    $nomor_inventaris = $_POST['nomor_inventaris'];
    $nama_barang = $_POST['nama_barang'];
    $jumlah = $_POST['jumlah'];
    $kondisi = $_POST['kondisi'];
    $tahun = $_POST['tahun'];

    // Tangkap data foto
    $foto_name = $_FILES['foto']['name'] ?? '';
    $foto_tmp = $_FILES['foto']['tmp_name'] ?? '';
    $foto_error = $_FILES['foto']['error'] ?? UPLOAD_ERR_NO_FILE;

    $foto_destination = null;
    $ext_izin = ['jpg', 'jpeg', 'png', 'gif'];
    $ext_file = strtolower(pathinfo($foto_name, PATHINFO_EXTENSION));

    // File opsional: jika diupload, validasi dan simpan
    if ($foto_error === UPLOAD_ERR_OK) {
        if (!in_array($ext_file, $ext_izin, true)) {
            echo "File harus berupa gambar (jpg, jpeg, png, gif).";
            exit();
        }
        $nama_safe = preg_replace('/[^\w\-]/', '_', $nama_barang);
        $foto_destination = '../templates/pengelolaan/' . $nama_safe . '_' . uniqid() . '.' . $ext_file;
        if (!is_dir('../templates/pengelolaan')) {
            mkdir('../templates/pengelolaan', 0755, true);
        }
        if (!move_uploaded_file($foto_tmp, $foto_destination)) {
            echo "Maaf, terjadi kesalahan saat mengupload file.";
            exit();
        }
    } elseif ($foto_error !== UPLOAD_ERR_NO_FILE) {
        echo "Maaf, terjadi kesalahan saat mengupload file.";
        exit();
    }

    // Gunakan prepared statement untuk mencegah SQL Injection
    $sql = "INSERT INTO pengelolaan (nomor_inventaris, nama_barang, jumlah, kondisi, tahun, foto) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $koneksi->prepare($sql);
    $stmt->bind_param("ssisis", $nomor_inventaris, $nama_barang, $jumlah, $kondisi, $tahun, $foto_destination);

    if ($stmt->execute()) {
        header("Location: pengelolaan.php");
        exit();
    } else {
        echo "Error: " . $koneksi->error;
    }
    $stmt->close();
    $koneksi->close();
} else {
    // Jika form tidak di-submit secara valid, redirect ke halaman tambah_barang.php
    header("Location: tambah_barang.php");
    exit();
}