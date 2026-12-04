<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); } 

// Hapus semua data sesi
session_unset();

// Hapus sesi
session_destroy();

// Redirect ke halaman login
header("Location: index.php");
exit;
