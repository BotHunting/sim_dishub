<?php
// Mulai session hanya jika belum aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Sertakan file konfigurasi utama dari direktori assets
require_once __DIR__ . '/../../assets/config.php';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>UPT PKB</title>
    <meta content="" name="description">
    <meta content="" name="keywords">

    <!-- Favicons -->
    <link href="assets/img/favicon.png" rel="icon">
    <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400;1,500;1,600;1,700;1,800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/vendor/aos/aos.css" rel="stylesheet">
    <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
    <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

    <!-- Main CSS File -->
    <link href="assets/css/main.css" rel="stylesheet">
</head>

<body class="index-page">

<header id="header" class="header d-flex align-items-center sticky-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center">

        <a href="index.php" class="logo d-flex align-items-center me-auto">
            <h1 class="sitename">UPT PKB</h1>
        </a>

        <nav id="navmenu" class="navmenu">
            <ul>
                <li><a href="index.php" class="active">Beranda</a></li>
                <li><a href="pengajuan.php">Ajukan Rekomendasi</a></li>
                <li><a href="cek_status.php">Cek Status Berkas</a></li>
                <?php
                $pkb_login = isset($_SESSION['username']);
                $pkb_role  = strtolower((string)($_SESSION['rules'] ?? ''));
                if ($pkb_login && $pkb_role === '') {
                    $st = $koneksi->prepare("SELECT rules FROM admin WHERE username = ? LIMIT 1");
                    if ($st) {
                        $st->bind_param('s', $_SESSION['username']);
                        $st->execute();
                        $st->bind_result($pkb_role);
                        $st->fetch();
                        $st->close();
                        $pkb_role = strtolower((string)$pkb_role);
                    }
                }
                if ($pkb_login && in_array($pkb_role, ['kepala', 'admin'], true)): ?>
                    <li><a href="dashboard.php">Dashboard Admin PKB</a></li>
                <?php elseif ($pkb_login): ?>
                    <li><a href="../dashboard/index.php">Admin Workspace</a></li>
                <?php else: ?>
                    <li><a href="../auth/login.php?redirect=../pkb/dashboard.php">Login Petugas</a></li>
                <?php endif; ?>
            </ul>
            <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>


            <a class="btn-getstarted" href="../../index.php">Beranda</a>


    </div>
</header>
