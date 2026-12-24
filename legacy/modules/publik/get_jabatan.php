<?php
require_once '../../core/auth.php';
sim_require_login('../auth/login.php');
// Sertakan file koneksi.php
include_once '../../assets/config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Periksa apakah nama pegawai telah dikirim melalui AJAX request
    if (isset($_POST['pegawai'])) {
        // Query untuk mengambil jabatan berdasarkan nama pegawai
        $stmt = $koneksi->prepare("SELECT jabatan FROM pegawai WHERE nama = ?");
        $stmt->bind_param("s", $_POST['pegawai']);
        $stmt->execute();
        $result = $stmt->get_result();
        $stmt->close();

        if ($result->num_rows == 1) {
            // Ambil hasil query dan kirimkan jabatan sebagai respons
            $row = $result->fetch_assoc();
            echo e($row['jabatan']);
        } else {
            // Jika tidak ada data yang cocok, kirimkan pesan error
            echo "Jabatan tidak ditemukan untuk pegawai ini.";
        }
    } else {
        // Jika nama pegawai tidak dikirimkan, kirimkan pesan error
        echo "Nama pegawai tidak ditemukan.";
    }
} else {
    // Jika bukan request POST, kirimkan pesan error
    echo "Permintaan tidak valid.";
}

// Tutup koneksi
$koneksi->close();