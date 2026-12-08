<?php
require_once '../../../core/auth.php';
sim_require_login('../../auth/login.php');
// Sertakan file koneksi ke database
require_once '../../../assets/config.php';

// Periksa apakah parameter jabatan telah dikirim melalui metode GET
if (isset($_GET['jabatan'])) {
    // Escape karakter khusus untuk menghindari SQL injection
    $jabatan = $koneksi->real_escape_string($_GET['jabatan']);

    // Query untuk mengambil bidang berdasarkan jabatan
    $query = "SELECT DISTINCT bidang FROM jabatan WHERE nama_jabatan = ?";
    $stmt = $koneksi->prepare($query);

    // Periksa apakah prepare statement berhasil
    if ($stmt) {
        $stmt->bind_param('s', $jabatan);
        $stmt->execute();
        $result = $stmt->get_result();

        // Inisialisasi variabel untuk menyimpan hasil
        $bidang = '';

        // Periksa apakah query berhasil dijalankan
        if ($result && $result->num_rows > 0) {
            // Ambil hasil query dan simpan dalam variabel bidang
            while ($row = $result->fetch_assoc()) {
                $bidang .= $row['bidang'] . ', ';
            }
            // Hapus koma dan spasi terakhir
            $bidang = rtrim($bidang, ', ');
        } else {
            // Jika tidak ada hasil, set bidang menjadi string kosong
            $bidang = '';
        }

        // Kembalikan data bidang dalam format teks
        echo $bidang;
    } else {
        // Jika prepare statement gagal, kembalikan pesan error
        echo 'Terjadi kesalahan dalam menyiapkan statement SQL';
    }
} else {
    // Jika parameter jabatan tidak ada, kembalikan pesan error
    echo 'Error: Parameter "jabatan" tidak ditemukan.';
}
