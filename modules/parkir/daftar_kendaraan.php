<?php
include_once '../../assets/config.php';
include_once 'header.php'; ?>
<main class="main">

    <!-- Page Title -->
    <div class="page-title" data-aos="fade">
        <div class="heading">
            <div class="container">
                <div class="row d-flex justify-content-center text-center">
                    <div class="col-lg-8">
                        <h1>Daftar Kendaraan</h1>
                        <p class="mb-0">Informasi kendaraan yang parkir di lokasi-lokasi resmi Dishub Fakfak.</p>
                    </div>
                </div>
            </div>
        </div>
        <nav class="breadcrumbs">
            <div class="container">
                <ol>
                    <li><a href="index.php">Home</a></li>
                    <li class="current">Kendaraan</li>
                </ol>
            </div>
        </nav>
    </div><!-- End Page Title -->

    <section id="kendaraan" class="section">
        <div class="container">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Nomor Kendaraan</th>
                            <th>Jenis Kendaraan</th>
                            <th>Waktu Masuk</th>
                            <th>Lokasi</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT * FROM kendaraan ORDER BY waktu_masuk DESC";
                        $result = $koneksi->query($sql);
                        if ($result && $result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td>" . e($row['nomor_kendaraan']) . "</td>";
                                echo "<td>" . e($row['jenis_kendaraan']) . "</td>";
                                echo "<td>" . e($row['waktu_masuk']) . "</td>";
                                echo "<td>" . e($row['lokasi_parkir']) . "</td>";
                                echo "<td>" . e($row['status']) . "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='5'>Tidak ada data kendaraan</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

</main>
<?php include_once 'footer.php'; ?>
