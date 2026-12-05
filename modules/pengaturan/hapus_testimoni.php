<?php
require_once '../../core/auth.php';
sim_require_login('../auth/login.php');
require_once '../../core/Csrf.php';
csrf_verify_request();
// Include file konfigurasi database
include_once '../../assets/config.php';

// Periksa apakah parameter id diterima dari URL
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int) $_GET['id'];

    $stmt = $koneksi->prepare("SELECT * FROM testimoni_pelayanan WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $nama = htmlspecialchars($row['nama']);

        // Tampilkan peringatan konfirmasi sebelum menghapus testimoni
        echo "<script>
                var konfirmasi = confirm('Apakah Anda yakin ingin menghapus testimoni?');
                if(konfirmasi) {
                    window.location.href = 'proses.php?aksi=hapus&jenis=pelayanan&csrf_token=" . csrf_token() . "&id=" . $id . "';
                } else {
                    window.location.href = 'setting_pelayanan.php';
                }
            </script>";
    } else {
        header("Location: setting_pelayanan.php");
        exit;
    }
} else {
    header("Location: setting_pelayanan.php");
    exit;
}
