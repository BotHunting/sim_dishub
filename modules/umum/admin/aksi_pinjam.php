<?php
require_once '../../../core/auth.php';
sim_require_login('../login.php');
include_once 'header.php';
require_once '../../../assets/config.php';

// Ambil id pinjaman dari URL
$id_pinjaman = (int) ($_GET['id'] ?? 0);

// Ambil data pinjaman berdasarkan id
$stmt = $koneksi->prepare("SELECT * FROM pinjaman WHERE id = ?");
$stmt->bind_param("i", $id_pinjaman);
$stmt->execute();
$result_pinjaman = $stmt->get_result();
$stmt->close();

// Periksa apakah id pinjaman valid
if ($result_pinjaman->num_rows == 1) {
    $row_pinjaman = $result_pinjaman->fetch_assoc();
} else {
    echo "<script>alert('ID Peminjaman tidak valid');</script>";
    exit();
}

// Jika aksi adalah "kembalikan"
if ($_GET['aksi'] == 'kembalikan') {
    // Tampilkan notifikasi konfirmasi
    echo "<script>
            if (confirm('Apakah Anda yakin ingin melakukan pengembalian?')) {
                window.location.href = 'proses_kembalikan.php?id=$id_pinjaman&csrf_token=" . csrf_token() . "';
            } else {
                window.location.href = 'peminjaman.php';
            }
          </script>";
}
?>
