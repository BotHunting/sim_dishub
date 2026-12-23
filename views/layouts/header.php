<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../../assets/config.php';
$logged_in = false;
$rules = "";
// Tombol Login hanya tampil pada halaman indeks awal (root index.php)
$sim_is_root_index = isset($_SERVER['SCRIPT_FILENAME'])
    && realpath($_SERVER['SCRIPT_FILENAME']) === realpath(__DIR__ . '/../../index.php');
if (isset($_SESSION['username'])) {
    $logged_in = true;
    if ($stmt = $koneksi->prepare("SELECT rules FROM admin WHERE username = ?")) {
        $stmt->bind_param("s", $_SESSION['username']);
        $stmt->execute();
        $stmt->bind_result($rules);
        $stmt->fetch();
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Sistem Informasi Dinas Perhubungan Kabupaten Fakfak</title>
    <meta content="" name="description">
    <meta content="" name="keywords">

    <!-- Favicons -->
    <link rel="icon" href="<?php echo BASE_URL; ?>/assets/img/favicon.png" type="image/png">
    <link href="<?php echo BASE_URL; ?>/assets/img/apple-touch-icon.png" rel="apple-touch-icon">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400;1,500;1,600;1,700;1,800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="<?php echo BASE_URL; ?>/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo BASE_URL; ?>/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="<?php echo BASE_URL; ?>/assets/vendor/aos/aos.css" rel="stylesheet">
    <link href="<?php echo BASE_URL; ?>/assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
    <link href="<?php echo BASE_URL; ?>/assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

    <!-- Main CSS File -->
    <link href="<?php echo BASE_URL; ?>/assets/css/main.css?v=<?php echo filemtime(__DIR__ . '/../../assets/css/main.css'); ?>" rel="stylesheet">

</head>

<body>
    <header id="header" class="header d-flex align-items-center sticky-top">
        <div class="container-fluid container-xl position-relative d-flex align-items-center">

            <a href="<?php echo BASE_URL; ?>/index.php" class="logo d-flex align-items-center me-auto">
                <h1 class="">DISHUB FAKFAK</h1>
            </a>

            <nav id="navmenu" class="navmenu">
                <ul>
                    <li><a href="<?php echo BASE_URL; ?>/index.php">Beranda</a></li>
                    <li class="dropdown has-dropdown"><a href="#"><span>Layanan Publik</span> <i class="bi bi-chevron-down"></i></a>
                        <ul>
                            <li><a href="<?php echo BASE_URL; ?>/modules/umum/index.php">Pelayanan Umum &amp; Surat</a></li>
                            <li><a href="<?php echo BASE_URL; ?>/modules/terminal/index.php">Terminal &amp; Angkutan</a></li>
                            <li><a href="<?php echo BASE_URL; ?>/modules/parkir/index.php">Perparkiran &amp; Retribusi</a></li>
                            <li><a href="<?php echo BASE_URL; ?>/modules/pkb/index.php">Pengujian Kendaraan (PKB)</a></li>
                            <li><a href="<?php echo BASE_URL; ?>/modules/lalin/index.php">Lalu Lintas &amp; CCTV</a></li>
                        </ul>
                    </li>
                    <li><a href="<?php echo BASE_URL; ?>/modules/publik/transparansi.php">Transparansi Data</a></li>
                    <li class="dropdown has-dropdown"><a href="#"><span>Profil &amp; Kontak</span> <i class="bi bi-chevron-down"></i></a>
                        <ul>
                            <li><a href="<?php echo BASE_URL; ?>/modules/publik/about.php">Tentang Dishub</a></li>
                            <li><a href="<?php echo BASE_URL; ?>/modules/publik/trainers.php">Direktori Pegawai</a></li>
                            <li><a href="<?php echo BASE_URL; ?>/modules/publik/contact.php">Kontak &amp; Aduan</a></li>
                            <li><a href="https://dishub.fakfakkab.go.id/" target="_blank">Pemda Fakfak</a></li>
                            <li><a href="https://www.facebook.com/dishub.fakfak" target="_blank">Facebook</a></li>
                            <li><a href="https://discord.gg/Zuh4ES92Hm" target="_blank">Discord</a></li>
                            <?php
                            if (isset($_SESSION['username']) && $rules !== 'Staff') {
                                echo '<li><a href="' . BASE_URL . '/modules/pengaturan/setting.php">Setting</a></li>';
                            }
                            ?>
                        </ul>
                    </li>
                </ul>
                <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
            </nav>

            <?php if ($logged_in) : ?>
                <a class="btn-getstarted" href="<?php echo BASE_URL; ?>/modules/dashboard/index.php">Dashboard Kerja</a>
                <a class="btn-getstarted" href="<?php echo BASE_URL; ?>/modules/auth/logout.php">Logout</a>
            <?php elseif ($sim_is_root_index) : ?>
                <a class="btn-getstarted" href="<?php echo BASE_URL; ?>/modules/auth/login.php">Login Petugas</a>
            <?php endif; ?>

        </div>
    </header>