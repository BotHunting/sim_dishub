<?php
// Header admin Tata Usaha — mendelegasikan ke layout Admin Workspace terpadu.
// Tetap menyediakan $logged_in dan $rules untuk kompatibilitas halaman lama.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include_once '../../../assets/config.php';

$logged_in = false;
$rules = "";
if (isset($_SESSION['username'])) {
    $logged_in = true;
    $rules = "";
    $query = "SELECT rules FROM admin WHERE username = ?";
    $stmt = $koneksi->prepare($query);
    if ($stmt) {
        $stmt->bind_param("s", $_SESSION['username']);
        $stmt->execute();
        $stmt->bind_result($rules);
        $stmt->fetch();
        $stmt->close();
    }
}
$_SESSION['rules'] = $rules;

$active_menu = 'tu';
include_once '../../../views/layouts/admin_header.php';
