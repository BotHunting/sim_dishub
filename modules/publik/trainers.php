<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); } 

// Inisialisasi variabel $logout_button
$logout_button = '';

// Cek apakah pengguna sudah login atau belum
if (isset($_SESSION['username'])) {
    // Jika sudah login, tampilkan tombol logout
    $logout_button = '<a class="nav-link" href="../auth/logout.php">Logout</a>';

} else {
    // Jika belum login, tampilkan tombol login
    $logout_button = '<a class="nav-link" href="../auth/login.php">Login</a>';
    $whatsapp_button = ''; // Jangan tampilkan tombol WhatsApp jika belum login
}
?>
<?php include("../../views/layouts/header.php"); ?>
<main class="main">

    <!-- Page Title -->
    <div class="page-title" data-aos="fade">
        <div class="heading">
            <div class="container">
                <div class="row d-flex justify-content-center text-center">
                    <div class="col-lg-8">
                        <h1>Bersama Membangun Mobilitas Fakfak yang Lebih Baik!</h1>
                        <p class="mb-0">Tim yang solid dan profesional: Kami terdiri dari para ASN dan tenaga honorer yang berkomitmen untuk memberikan pelayanan terbaik bagi masyarakat Fakfak.</p>
                    </div>
                </div>
            </div>
        </div>
        <nav class="breadcrumbs">
            <div class="container">
                <ol>
                    <li><a href="../../index.php">Home</a></li>
                    <li class="current">Pegawai</li>
                </ol>
            </div>
        </nav>
    </div><!-- End Page Title -->

    <!-- Trainers Section -->
    <section id="trainers" class="section trainers">

        <div class="container">

            <div class="row gy-5">

                <?php
                // Include file konfigurasi database
                include_once '../../assets/config.php';

                // Query untuk mengambil data dari tabel testimoni_pegawai
                $sql = "SELECT * FROM testimoni_pegawai";
                $result = $koneksi->query($sql);

                if ($result->num_rows > 0) {
                    // Loop untuk menampilkan data dalam bentuk card
                    while ($row = $result->fetch_assoc()) {
                ?>
                        <div class="col-lg-4 col-md-6 member" data-aos="fade-up" data-aos-delay="100">
                            <div class="member-img">
                                <img src="../../assets/img/team/<?php echo e($row['foto']); ?>" class="img-fluid" alt="">
                                <div class="social">
                                    <a href="#"><i class="bi bi-twitter"></i></a>
                                    <a href="#"><i class="bi bi-facebook"></i></a>
                                    <a href="#"><i class="bi bi-instagram"></i></a>
                                    <a href="#"><i class="bi bi-linkedin"></i></a>
                                </div>
                            </div>
                            <div class="member-info text-center">
                                <h4><?php echo e($row['nama']); ?></h4>
                                <span class=""><?php echo e($row['jabatan']); ?></span>
                                <p><?php echo e($row['keterangan']); ?></p>
                            </div>
                        </div><!-- End Team Member -->
                <?php
                    }
                } else {
                    echo "Data tidak ditemukan.";
                }
                ?>
            </div>
        </div>
    </section><!-- /Trainers Section -->

</main>
<?php include("../../views/layouts/footer.php"); ?>