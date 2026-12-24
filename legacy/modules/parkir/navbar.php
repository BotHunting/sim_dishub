<?php
// Navbar minimal untuk halaman mandiri parkir (edit_lokasi, hapus_petugas, dll.)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$nav_links = [
    'index.php' => 'Dashboard',
    'daftar_kendaraan.php' => 'Kendaraan',
    'daftar_lokasi.php' => 'Lokasi',
    'daftar_petugas.php' => 'Petugas',
    'laporan.php' => 'Laporan',
];
?>
<nav style="background:#1877f2;padding:10px 20px;">
    <a href="index.php" style="color:#fff;font-weight:bold;text-decoration:none;margin-right:15px;">Parkir</a>
    <?php foreach ($nav_links as $href => $label): ?>
        <a href="<?php echo $href; ?>" style="color:#fff;text-decoration:none;margin-right:12px;"><?php echo $label; ?></a>
    <?php endforeach; ?>
    <a href="../dashboard/index.php" style="color:#fff;text-decoration:none;margin-left:15px;">Admin Workspace</a>
    <a href="../auth/logout.php" style="color:#fff;text-decoration:none;margin-left:15px;">Logout</a>
</nav>
