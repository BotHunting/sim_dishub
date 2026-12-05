<?php
require_once '../../core/auth.php';
sim_require_login('../auth/login.php');
require_once '../../core/Csrf.php';
csrf_verify_request();
if (session_status() === PHP_SESSION_NONE) { session_start(); } 

// Sertakan file konfigurasi database
include_once '../../assets/config.php';

// Periksa apakah pengguna sudah login atau belum
if (!isset($_SESSION['username'])) {
    // Jika belum login, redirect ke halaman login
    header("Location: ../auth/login.php");
    exit;
}

// Periksa apakah ID testimoni dikirim melalui metode POST
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id']) && is_numeric($_POST['id'])) {
    $testimoni_id = (int) $_POST['id'];

    echo "<script>
            var confirmation = confirm('Apakah Anda yakin ingin menghapus testimoni ini?');
            if(confirmation){
                window.location.href = 'proses.php?aksi=hapus&jenis=sistem&csrf_token=" . csrf_token() . "&id=" . $testimoni_id . "';
            } else {
                window.location.href = 'testi_sistem.php';
            }
          </script>";
} else {
    // Jika tidak ada ID testimoni, redirect ke halaman testimoni sistem
    header("Location: testi_sistem.php");
    exit;
}
