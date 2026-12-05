<?php
if (!defined('BASE_URL')) {
    require_once __DIR__ . '/../../config/app.php';
}
?>
<footer id="footer" class="footer position-relative">
    <div class="container footer-top">
        <div class="row gy-4">
            <div class="col-lg-4 col-md-6 footer-about">
                <a href="<?php echo BASE_URL; ?>/index.php" class="logo d-flex align-items-center">
                    <span class="">Dishub Fakfak</span>
                </a>
                <div class="footer-contact pt-3">
                    <p>Jl. Imam Bonjol No. 1</p>
                    <p>Fakfak, Papua Barat 98613</p>
                    <p class="mt-3"><strong>Phone:</strong> <span>(0956) 222218</span></p>
                    <p><strong>Email:</strong> <span>dishubfakfak@gmail.com</span></p>
                </div>
                <div class="social-links d-flex mt-4">
                    <a href="https://dishub.fakfakkab.go.id/" target="_blank"><i class="bi bi-twitter"></i></a>
                    <a href="https://www.facebook.com/dishub.fakfak" target="_blank"><i class="bi bi-facebook"></i></a>
                    <a href="https://www.instagram.com/dishubkab.fakfak/" target="_blank"><i
                            class="bi bi-instagram"></i></a>
                    <a href="https://fakfakkab.go.id/" target="_blank"><i class="bi bi-linkedin"></i></a>
                </div>
            </div>

            <div class="col-lg-2 col-md-3 footer-links">
                <h4>Menu</h4>
                <ul>
                    <li><a href="<?php echo BASE_URL; ?>/index.php">Home</a></li>
                    <li><a href="<?php echo BASE_URL; ?>/modules/publik/about.php">About us</a></li>
                    <li><a href="<?php echo BASE_URL; ?>/modules/publik/courses.php">Services</a></li>
                    <li><a href="<?php echo BASE_URL; ?>/modules/publik/trainers.php">Pegawai</a></li>
                    <li><a href="<?php echo BASE_URL; ?>/modules/publik/events.php">Pelayanan</a></li>
                    <li><a href="<?php echo BASE_URL; ?>/modules/publik/contact.php">Kontak</a></li>
                </ul>
            </div>

            <div class="col-lg-2 col-md-3 footer-links">
                <h4>We Services</h4>
                <ul>
                    <li><a href="<?php echo BASE_URL; ?>/modules/umum/index.php">Umum</a></li>
                    <li><a href="<?php echo BASE_URL; ?>/modules/terminal/index.php">Terminal</a></li>
                    <li><a href="<?php echo BASE_URL; ?>/modules/parkir/index.php">Parkir</a></li>
                    <li><a href="http://ngekironline.co.id/" target="_blank">Pengujian</a></li>
                    <li><a href="<?php echo BASE_URL; ?>/modules/lalin/index.php">Lalu Lintas</a></li>
                </ul>
            </div>

            <div class="col-lg-4 col-md-12 footer-newsletter">
                <h4>INDEKS KEPUASAN MASYARAKAT</h4>
                <p>Partisipasi Anda sangat berarti bagi kami. Silakan isi survei kami untuk membantu kami meningkatkan
                    layanan kami.</p>
                <form action="https://forms.gle/SVx2djjqmf2eywyL9" target="_blank">
                    <input type="submit" value="Isi Survey" class="btn btn-primary">
                </form>
            </div>

        </div>
    </div>

    <div class="container copyright text-center mt-4">
        <p>&copy; <?php echo date("Y"); ?> Sistem Informasi Dinas Perhubungan Fakfak</p>
        <div class="credits">
            <a href="https://bot-hunting.vercel.app/" target="_blank" rel="noopener noreferrer">
                Bot Hunting Company Limited
            </a>
        </div>
    </div>

</footer>

<!-- Scroll Top -->
<a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
        class="bi bi-arrow-up-short"></i></a>

<!-- Preloader -->
<div id="preloader"></div>

<!-- Vendor JS Files -->
<script src="<?php echo BASE_URL; ?>/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo BASE_URL; ?>/assets/vendor/php-email-form/validate.js"></script>
<script src="<?php echo BASE_URL; ?>/assets/vendor/aos/aos.js"></script>
<script src="<?php echo BASE_URL; ?>/assets/vendor/glightbox/js/glightbox.min.js"></script>
<script src="<?php echo BASE_URL; ?>/assets/vendor/purecounter/purecounter_vanilla.js"></script>
<script src="<?php echo BASE_URL; ?>/assets/vendor/swiper/swiper-bundle.min.js"></script>

<!-- Main JS File -->
<script src="<?php echo BASE_URL; ?>/assets/js/vehicle-format.js"></script>
<script src="<?php echo BASE_URL; ?>/assets/js/main.js"></script>

</body>

</html>