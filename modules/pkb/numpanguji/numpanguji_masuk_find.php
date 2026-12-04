<?php
require_once '../../../core/auth.php';
sim_require_login('../../auth/login.php');
session_start(); // Memulai sesi untuk menyimpan data login
include("../config.php"); // Mengimpor koneksi database

// Cek apakah ada pencarian
$search_query = "";
if (isset($_POST['search'])) {
    $search_query = strtoupper(trim($_POST['search'])); // Mengubah input pencarian menjadi huruf kapital
    $stmt_search = $koneksi->prepare("SELECT * FROM numpanguji_masuk WHERE nomor_surat LIKE ? ORDER BY created_at DESC");
    $like = '%' . $search_query . '%';
    $stmt_search->bind_param("s", $like);
    $stmt_search->execute();
    $result_search = $stmt_search->get_result();
} else {
    $result_search = $koneksi->query("SELECT * FROM numpanguji_masuk ORDER BY created_at DESC");
}

// Pagination logic
$limit = 5; // Jumlah data per halaman
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1; // Halaman yang sedang aktif
$start = ($page - 1) * $limit; // Mulai dari data ke-berapa

// Terapkan LIMIT pada hasil yang sudah diambil
$rows_all = [];
while ($r = $result_search->fetch_assoc()) {
    $rows_all[] = $r;
}
$total_rows = count($rows_all);
$total_pages = max(1, (int)ceil($total_rows / $limit));
$paginated = array_slice($rows_all, $start, $limit);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Numpang Uji Masuk - UPT PKB Gresik</title>
    <link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="../assets/css/main.css" rel="stylesheet">

    <!-- JavaScript untuk membuat input pencarian otomatis menjadi huruf kapital -->
    <script>
        function toUpperCaseSearch(event) {
            event.target.value = event.target.value.toUpperCase().replace(/\s/g, '');
        }
    </script>
</head>

<body>
    <?php include("header.php"); ?>

    <main class="main">
        <div class="container mt-5">

            <h3 class="mt-5">Pencarian Nomor Surat</h3>
            <form method="POST">
                <div class="mb-3">
                    <input type="text" class="form-control" name="search" placeholder="Cari Nomor Surat" value="<?php echo $search_query; ?>" oninput="toUpperCaseSearch(event)">
                    <button type="submit" class="btn btn-secondary mt-2">Cari</button>
                </div>
            </form>

            <h3 class="mt-5">Tabel Numpang Uji Masuk</h3>
            <table class="table table-bordered mt-3">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nomor Kendaraan</th>
                        <th>Nomor Uji</th>
                        <th>Nama Pemilik</th>
                        <th>Asal</th>
                        <th>Nomor Surat</th>
                        <th>Link File Google Drive</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (count($paginated) > 0) {
                        $no = $start + 1; // Nomor urut berdasarkan halaman
                        foreach ($paginated as $row) {
                            echo "<tr>";
                            echo "<td>" . $no++ . "</td>";
                            echo "<td>" . $row['nomor_kendaraan'] . "</td>";
                            echo "<td>" . $row['nomor_uji'] . "</td>";
                            echo "<td>" . $row['nama_pemilik'] . "</td>";
                            echo "<td>" . $row['tujuan'] . "</td>";
                            echo "<td>" . $row['nomor_surat'] . "</td>";
                            echo "<td><a href='" . $row['link_file_gdrive'] . "' target='_blank'>Lihat</a></td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='7' class='text-center'>Tidak ada data numpang uji masuk.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>

            <!-- Pagination -->
            <div class="mt-4">
                <ul class="pagination">
                    <?php
                    for ($i = 1; $i <= $total_pages; $i++) {
                        echo "<li class='page-item " . ($i == $page ? 'active' : '') . "'><a class='page-link' href='numpanguji_masuk_find.php?page=$i'>$i</a></li>";
                    }
                    ?>
                </ul>
            </div>
        </div>
    </main>

    <script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>

</html>
