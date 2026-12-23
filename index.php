<?php
include_once 'assets/config.php';

// Helper untuk query COUNT dengan prepared statement
function count_rows(mysqli $koneksi, string $table, string $where = ''): int {
    $sql = "SELECT COUNT(*) AS total FROM `$table`" . ($where ? " WHERE $where" : '');
    if ($stmt = $koneksi->prepare($sql)) {
        $stmt->execute();
        $stmt->bind_result($total);
        $stmt->fetch();
        $stmt->close();
        return (int)$total;
    }
    return 0;
}

// Hitung statistik menggunakan prepared statements
$total_pegawai = count_rows($koneksi, 'pegawai');
$total_pelayanan = count_rows($koneksi, 'pelayananumum');
$total_pelayanan_approved = count_rows($koneksi, 'pelayananumum', "status = 'Approved'");
$jumlah_inventaris = count_rows($koneksi, 'pengelolaan');
?>
<?php include("views/layouts/header.php"); ?>
<main class="main">

    <!-- Hero Section -->
    <section id="hero" class="hero section">

        <img src="assets/img/hero-bg.jpg" alt="" data-aos="fade-in">

        <div class="container">
            <h2 data-aos="fade-up" data-aos-delay="100" class="">Sistem Informasi,<br>Dinas Perhubungan Kabupaten Fakfak
            </h2>
            <p data-aos="fade-up" data-aos-delay="200">Menuju Fakfak yang Terhubung dan Nyaman: Bersinergi Mewujudkan
                Sistem Transportasi yang Aman, Efisien, dan Berkelanjutan</p>
            <div class="d-flex mt-4" data-aos="fade-up" data-aos-delay="300">
                <a href="modules/umum/index.php" class="btn-get-started">Get Started</a>
            </div>
        </div>

    </section><!-- /Hero Section -->

    <!-- About Section -->
    <section id="about" class="about section">

        <div class="container">

            <div class="row gy-4">

                <div class="col-lg-6 order-1 order-lg-2" data-aos="fade-up" data-aos-delay="100">
                    <img src="assets/img/about.jpg" class="img-fluid" alt="">
                </div>

                <div class="col-lg-6 order-2 order-lg-1 content" data-aos="fade-up" data-aos-delay="200">
                    <h3>Visi dan Misi</h3>
                    <p class="fst-italic">
                        Menjadi Dinas Perhubungan yang unggul dalam mewujudkan sistem transportasi yang aman, efisien,
                        dan berkelanjutan untuk mendukung pembangunan daerah Kabupaten Fakfak.
                    </p>
                    <ul>
                        <li><i class="bi bi-check-circle"></i> <span>Meningkatkan kualitas pelayanan dan keselamatan
                                transportasi.</span></li>
                        <li><i class="bi bi-check-circle"></i> <span>Mengembangkan sistem transportasi yang terintegrasi
                                dan berkelanjutan.</span></li>
                        <li><i class="bi bi-check-circle"></i> <span>Meningkatkan peran serta masyarakat dalam
                                penyelenggaraan transportasi.</span></li>
                        <li><i class="bi bi-check-circle"></i> <span>Mewujudkan tata kelola pemerintahan yang baik dan
                                bersih di bidang perhubungan.</span></li>
                    </ul>
                    <a href="modules/publik/about.php" class="read-more"><span>Selengkapnya</span><i class="bi bi-arrow-right"></i></a>
                </div>

            </div>

        </div>

    </section><!-- /About Section -->

    <!-- Counts Section -->
    <section id="counts" class="section counts">

        <div class="container" data-aos="fade-up" data-aos-delay="100">

            <div class="row gy-4">

                <div class="col-lg-3 col-md-6">
                    <div class="stats-item text-center w-100 h-100">
                        <span data-purecounter-start="0" data-purecounter-end="<?php echo $total_pegawai; ?>"
                            data-purecounter-duration="1" class="purecounter"></span>
                        <p class="">Pegawai</p>
                    </div>
                </div><!-- End Stats Item -->

                <div class="col-lg-3 col-md-6">
                    <div class="stats-item text-center w-100 h-100">
                        <span data-purecounter-start="0" data-purecounter-end="<?php echo $total_pelayanan; ?>"
                            data-purecounter-duration="1" class="purecounter"></span>
                        <p class="">Pelayanan</p>
                    </div>
                </div><!-- End Stats Item -->

                <div class="col-lg-3 col-md-6">
                    <div class="stats-item text-center w-100 h-100">
                        <span data-purecounter-start="0" data-purecounter-end="<?php echo $total_pelayanan_approved; ?>"
                            data-purecounter-duration="1" class="purecounter"></span>
                        <p class="">Selesai</p>
                    </div>
                </div><!-- End Stats Item -->

                <div class="col-lg-3 col-md-6">
                    <div class="stats-item text-center w-100 h-100">
                        <span data-purecounter-start="0" data-purecounter-end="<?php echo $jumlah_inventaris; ?>"
                            data-purecounter-duration="1" class="purecounter"></span>
                        <p class="">Inventaris</p>
                    </div>
                </div><!-- End Stats Item -->

            </div>

        </div>

    </section><!-- /Counts Section -->

    <!-- Why Us Section -->
    <section id="why-us" class="section why-us">

        <div class="container">

            <div class="row gy-4">

                <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="why-box">
                        <h3>Dishub Fakfak</h3>
                        <p>
                            Dinas Perhubungan Kabupaten Fakfak selalu berbenah dan berinovasi untuk memberikan pelayanan
                            terbaik bagi masyarakat. Mari bersama-sama membangun Fakfak yang terhubung, aman, dan nyaman
                            untuk masa depan yang lebih gemilang.
                        </p>
                        <div class="text-center">
                            <a href="modules/publik/about.php" class="more-btn"><span>Selengkapnya</span> <i class="bi bi-chevron-right"></i></a>
                        </div>
                    </div>
                </div><!-- End Why Box -->

                <div class="col-lg-8 d-flex align-items-stretch">
                    <div class="row gy-4" data-aos="fade-up" data-aos-delay="200">

                        <div class="col-xl-4" data-aos="fade-up" data-aos-delay="300">
                            <div class="icon-box d-flex flex-column justify-content-center align-items-center">
                                <i class="bi bi-clipboard-data"></i>
                                <h4>Pengembangan Sarpras</h4>
                                <p>Menuju Fakfak yang Terhubung: Membangun Infrastruktur Transportasi yang Aman dan
                                    Nyaman</p>
                            </div>
                        </div><!-- End Icon Box -->

                        <div class="col-xl-4">
                            <div class="icon-box d-flex flex-column justify-content-center align-items-center">
                                <i class="bi bi-gem"></i>
                                <h4>Perizinan</h4>
                                <p>Melangkah Maju Bersama: Dapatkan Izin Usaha Transportasi Anda dengan Mudah dan Cepat
                                </p>
                            </div>
                        </div><!-- End Icon Box -->

                        <div class="col-xl-4" data-aos="fade-up" data-aos-delay="400">
                            <div class="icon-box d-flex flex-column justify-content-center align-items-center">
                                <i class="bi bi-inboxes"></i>
                                <h4>Penegakan Hukum</h4>
                                <p>Tertib Lalu Lintas, Fakfak Makin Keren: Bersama Menjaga Keselamatan dan Kenyamanan di
                                    Jalan</p>
                            </div>
                        </div><!-- End Icon Box -->

                    </div>
                </div>

            </div>

        </div>

    </section><!-- /Why Us Section -->

    <!-- Features Section -->
    <section id="features" class="features section">

        <div class="container">
            <div class="section-title" data-aos="fade-up">
                <h2>Layanan</h2>
                <p>Pelayanan Dinas Perhubungan</p>
            </div>

            <div class="row gy-4">

                <!-- Umum -->
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="features-item">
                        <i class="bi bi-building" style="color: #2980b9;"></i>
                        <h3><a href="modules/umum/" class="stretched-link">Pelayanan Umum</a></h3>
                        <p>Layanan administrasi, surat menyurat, dan informasi umum</p>
                    </div>
                </div>

                <!-- Terminal -->
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="features-item">
                        <i class="bi bi-truck" style="color: #27ae60;"></i>
                        <h3><a href="modules/terminal/" class="stretched-link">Terminal</a></h3>
                        <p>Layanan terminal, retribusi, dan manajemen angkutan</p>
                    </div>
                </div>

                <!-- Parkir -->
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="features-item">
                        <i class="bi bi-p-square" style="color: #f39c12;"></i>
                        <h3><a href="modules/parkir/" class="stretched-link">Perparkiran</a></h3>
                        <p>Layanan parkir, retribusi, dan manajemen area parkir</p>
                    </div>
                </div>

                <!-- Pengujian -->
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="400">
                    <div class="features-item">
                        <i class="bi bi-clipboard-check" style="color: #e74c3c;"></i>
                        <h3><a href="modules/pkb/" class="stretched-link">Pengujian Kendaraan</a></h3>
                        <p>Layanan uji berkala, numpang uji, dan mutasi kendaraan</p>
                    </div>
                </div>

                <!-- Lalu Lintas -->
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="500">
                    <div class="features-item">
                        <i class="bi bi-signpost-split" style="color: #8e44ad;"></i>
                        <h3><a href="modules/lalin/" class="stretched-link">Lalu Lintas</a></h3>
                        <p>Manajemen lalu lintas dan rekayasa jalan</p>
                    </div>
                </div>

                <!-- Transparansi -->
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="600">
                    <div class="features-item">
                        <i class="bi bi-eye" style="color: #0e7c86;"></i>
                        <h3><a href="modules/publik/transparansi.php" class="stretched-link">Transparansi Data</a></h3>
                        <p>Akses data pelayanan, retribusi, dan kepegawaian secara terbuka</p>
                    </div>
                </div>

            </div>
        </div>

    </section><!-- /Features Section -->

    <!-- Courses Section -->
    <section id="courses" class="courses section">

        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
            <h2>Layanan</h2>
            <p class="">Layanan Unggulan</p>
        </div><!-- End Section Title -->

        <div class="container">
            <div class="row">

                <?php
                // Query untuk mengambil data dari tabel testimoni_pelayanan (prepared statement)
                $sql = "SELECT * FROM testimoni_pelayanan";
                $result = $koneksi->query($sql);

                if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        // Escape semua output dari database untuk mencegah XSS
                        $gambar   = htmlspecialchars($row['gambar'] ?? '', ENT_QUOTES, 'UTF-8');
                        $sebutan  = htmlspecialchars($row['sebutan'] ?? '', ENT_QUOTES, 'UTF-8');
                        $harga    = isset($row['harga']) ? number_format((float)$row['harga'], 0, ',', '.') : '0';
                        $nama     = htmlspecialchars($row['nama'] ?? '', ENT_QUOTES, 'UTF-8');
                        $keterangan = htmlspecialchars($row['keterangan'] ?? '', ENT_QUOTES, 'UTF-8');
                        $foto     = htmlspecialchars($row['foto'] ?? '', ENT_QUOTES, 'UTF-8');
                        $pejabat  = htmlspecialchars($row['pejabat'] ?? '', ENT_QUOTES, 'UTF-8');
                        ?>
                        <div class="col-lg-4 col-md-6 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="100">
                            <div class="course-item">
                                <img src="assets/img/pelayanan/<?php echo $gambar; ?>" class="img-fluid" alt="">
                                <div class="course-content">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <p class="category"><?php echo $sebutan; ?></p>
                                        <p class="price">Rp <?php echo $harga; ?></p>
                                    </div>
                                    <h3><a href="#"><?php echo $nama; ?></a></h3>
                                    <p class="description"><?php echo $keterangan; ?></p>
                                    <div class="trainer d-flex justify-content-between align-items-center">
                                        <div class="trainer-profile d-flex align-items-center">
                                            <img src="assets/img/trainers/<?php echo $foto; ?>" class="img-fluid" alt="">
                                            <a href="#" target="_blank" class="trainer-link"><?php echo $pejabat; ?></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> <!-- End Course Item-->
                        <?php
                    }
                } else {
                    echo "Data tidak ditemukan.";
                }
                ?>
            </div>
        </div>
    </section><!-- /Courses Section -->

    <!-- Trainers Index Section -->
    <section id="trainers-index" class="section trainers-index">

        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
            <h2>Testimoni</h2>
            <p class="">Apa Kata Masyarakat</p>
        </div><!-- End Section Title -->

        <div class="container">
            <div class="row">
                <?php
                // Mengambil data testimoni dari database (prepared statement)
                $sql = "SELECT * FROM testimoni_home";
                $result = $koneksi->query($sql);

                if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        // Escape semua output dari database untuk mencegah XSS
                        $foto     = htmlspecialchars($row['foto'] ?? '', ENT_QUOTES, 'UTF-8');
                        $nama     = htmlspecialchars($row['nama'] ?? '', ENT_QUOTES, 'UTF-8');
                        $jabatan  = htmlspecialchars($row['jabatan'] ?? '', ENT_QUOTES, 'UTF-8');
                        $keterangan = htmlspecialchars($row['keterangan'] ?? '', ENT_QUOTES, 'UTF-8');
                        ?>
                        <div class="col-lg-4 col-md-6 d-flex" data-aos="fade-up" data-aos-delay="100">
                            <div class="member">
                                <img src="assets/img/testihome/<?php echo $foto; ?>" class="img-fluid" alt="">
                                <div class="member-content">
                                    <h4><?php echo $nama; ?></h4>
                                    <span><?php echo $jabatan; ?></span>
                                    <p><?php echo $keterangan; ?></p>
                                    <div class="social">
                                        <!-- Tambahkan tautan sosial media sesuai kebutuhan -->
                                        <!-- Contoh: <a href=""><i class="bi bi-twitter"></i></a> -->
                                        <!-- Contoh: <a href=""><i class="bi bi-facebook"></i></a> -->
                                        <!-- Contoh: <a href=""><i class="bi bi-instagram"></i></a> -->
                                        <!-- Contoh: <a href=""><i class="bi bi-linkedin"></i></a> -->
                                    </div>
                                </div>
                            </div>
                        </div><!-- End Team Member -->
                        <?php
                    }
                } else {
                    echo "Belum ada testimoni.";
                }
                ?>
            </div>
        </div>
    </section><!-- /Trainers Index Section -->

</main>
<?php include("views/layouts/footer.php"); ?>