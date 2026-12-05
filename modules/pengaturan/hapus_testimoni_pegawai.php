<?php
require_once '../../core/auth.php';
sim_require_login('../auth/login.php');
require_once '../../core/Csrf.php';
csrf_verify_request();
include_once '../../assets/config.php';

// Periksa apakah parameter id telah diterima
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int) $_GET['id'];

    echo '<script>';
    echo 'var confirmation = confirm("Apakah Anda yakin ingin menghapus testimoni ini?");';
    echo 'if (confirmation) {';
    echo '  window.location.href = "proses.php?aksi=hapus&jenis=pegawai&csrf_token=' . csrf_token() . '&id=' . $id . '";';
    echo '}';
    echo '</script>';
} else {
    // Redirect ke halaman error jika tidak ada parameter id yang diberikan
    header("Location: error.php");
    exit();
}
