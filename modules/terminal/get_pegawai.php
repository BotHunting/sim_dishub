<?php
require_once '../../core/auth.php';
sim_require_login('../auth/login.php');
// Sertakan file koneksi.php
include_once '../../assets/config.php';

// Periksa apakah ada pengiriman data melalui metode POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Periksa apakah ID pegawai telah dikirim melalui metode POST
    if (isset($_POST['id'])) {
        // Gunakan prepared statement untuk mencegah SQL Injection
        $stmt = $koneksi->prepare("SELECT nip, jabatan FROM pegawai WHERE id = ?");
        $stmt->bind_param("i", $_POST['id']);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result) {
            // Jika query berhasil dieksekusi, kembalikan data sebagai JSON
            $row = $result->fetch_assoc();
            echo json_encode($row);
            exit();
        } else {
            // Jika terjadi kesalahan saat menjalankan query, kembalikan pesan error
            echo json_encode(["error" => "Gagal mengambil data pegawai."]);
            exit();
        }
        $stmt->close();
    }
}

// Jika tidak ada data yang dikirimkan atau ID pegawai tidak ditemukan, kembalikan pesan error
echo json_encode(["error" => "Data pegawai tidak ditemukan."]);
exit();