<?php
require_once '../../core/auth.php';
sim_require_login('../auth/login.php');
require_once('../../assets/config.php');

// Inisialisasi variabel
$bulan = isset($_GET['bulan']) && ctype_digit($_GET['bulan']) ? (int)$_GET['bulan'] : (int)date('m');
$tahun = isset($_GET['tahun']) && ctype_digit($_GET['tahun']) ? (int)$_GET['tahun'] : (int)date('Y');
$lokasi = isset($_GET['lokasi']) ? trim((string)$_GET['lokasi']) : '';

// Query untuk mengambil data laporan_parkir berdasarkan bulan, tahun, dan lokasi parkir
if ($lokasi !== '') {
    $sql = "SELECT * FROM laporan_parkir WHERE bulan_laporan = ? AND tahun_laporan = ? AND lokasi_parkir = ? ORDER BY waktu_keluar DESC";
    $stmt = $koneksi->prepare($sql);
    $stmt->bind_param("iis", $bulan, $tahun, $lokasi);
} else {
    $sql = "SELECT * FROM laporan_parkir WHERE bulan_laporan = ? AND tahun_laporan = ? ORDER BY waktu_keluar DESC";
    $stmt = $koneksi->prepare($sql);
    $stmt->bind_param("ii", $bulan, $tahun);
}
$stmt->execute();
$result = $stmt->get_result();
$stmt->close();

// Query untuk mengambil data petugas penandatangan
$petugas = [];
$petugas_id = (int) ($_GET['petugas'] ?? 0);
if ($petugas_id > 0) {
    $stmt_petugas = $koneksi->prepare("SELECT nama, nip, jabatan, jadwal_kerja FROM petugas_parkir WHERE id = ? LIMIT 1");
    $stmt_petugas->bind_param("i", $petugas_id);
    $stmt_petugas->execute();
    $petugas = $stmt_petugas->get_result()->fetch_assoc() ?: [];
    $stmt_petugas->close();
}

// Fallback rapi bila petugas belum dipilih / data kosong
$nama_petugas = trim((string)($petugas['nama'] ?? '')) !== '' ? $petugas['nama'] : '____________________';
$nip_petugas  = trim((string)($petugas['nip'] ?? '')) !== '' ? $petugas['nip'] : '____________________';
$jabatan_petugas = trim((string)($petugas['jabatan'] ?? '')) !== '' ? $petugas['jabatan'] : '____________________';
$jadwal_petugas  = trim((string)($petugas['jadwal_kerja'] ?? '')) !== '' ? $petugas['jadwal_kerja'] : '';

$nama_bulan = date('F', mktime(0, 0, 0, $bulan, 1));
$tanggal_cetak = date('d F Y');
$no = 1;
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan Bulanan Parkir</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 12mm;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f9f9f9;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 1100px;
            margin: 30px auto;
            background: #fff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.07);
            padding: 30px 40px 20px 40px;
            border-radius: 8px;
        }

        header {
            text-align: center;
            margin-bottom: 25px;
        }

        header .kop {
            font-size: 0.85rem;
            color: #555;
            line-height: 1.5;
        }

        header h1 {
            margin: 8px 0 4px 0;
            font-size: 1.4rem;
            color: #333;
            text-decoration: underline;
        }

        header h3 {
            margin: 4px 0 0 0;
            font-size: 1rem;
            color: #666;
            font-weight: normal;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            margin-bottom: 20px;
            background: #fff;
        }

        th,
        td {
            border: 1px solid #333;
            padding: 7px 6px;
            text-align: center;
            font-size: 0.85rem;
        }

        th {
            background-color: #ffd73f;
            color: #333;
        }

        tr:nth-child(even) td {
            background: #fafafa;
        }

        .signature-container {
            margin-top: 40px;
            text-align: right;
            font-size: 1rem;
        }

        .signature-container .jabatan {
            font-weight: bold;
        }

        .signature-container .nama {
            margin-top: 40px;
            font-weight: bold;
            text-decoration: underline;
        }

        .button-container {
            text-align: center;
            margin-top: 30px;
        }

        .button-container button,
        .button-container a {
            padding: 10px 28px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1rem;
            text-decoration: none;
            display: inline-block;
            margin: 0 6px;
        }

        .button-container a {
            background-color: #6c757d;
        }

        .button-container button:hover,
        .button-container a:hover {
            background-color: #45a049;
        }

        @media print {
            .no-print {
                display: none !important;
            }

            .container {
                box-shadow: none;
                padding: 0;
                margin: 0;
                max-width: none;
            }

            body {
                background: #fff;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <header>
            <div class="kop">
                PEMERINTAH KABUPATEN FAKFAK<br>
                DINAS PERHUBUNGAN<br>
                BIDANG PENGEMBANGAN DAN KESELAMATAN
            </div>
            <h1>LAPORAN BULANAN RETRIBUSI PARKIR</h1>
            <h3>Periode: <?= e($nama_bulan) ?> <?= e($tahun) ?><?= $lokasi !== '' ? ' — Lokasi: ' . e($lokasi) : '' ?></h3>
            <h3>Dicetak pada: <?= e($tanggal_cetak) ?></h3>
        </header>
        <table>
            <thead>
                <tr>
                    <th style="width:4%">No.</th>
                    <th>Nomor Kendaraan</th>
                    <th>Jenis Kendaraan</th>
                    <th>Waktu Masuk</th>
                    <th>Waktu Keluar</th>
                    <th>Biaya Parkir</th>
                    <th>Lokasi Parkir</th>
                    <th>Status</th>
                    <th>Petugas</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $total_pemasukan = 0;
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= e($row["nomor_kendaraan"]) ?></td>
                            <td><?= e($row["jenis_kendaraan"]) ?></td>
                            <td><?= e($row["waktu_masuk"]) ?></td>
                            <td><?= e($row["waktu_keluar"]) ?></td>
                            <td>Rp <?= number_format((float)$row["biaya_parkir"], 0, ',', '.') ?></td>
                            <td><?= e($row["lokasi_parkir"]) ?></td>
                            <td><?= e($row["status"]) ?></td>
                            <td><?= e($row["nama"]) ?></td>
                        </tr>
                <?php
                        $total_pemasukan += (float)$row["biaya_parkir"];
                    }
                } else {
                    echo "<tr><td colspan='9'>Tidak ada data laporan</td></tr>";
                }
                ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="5" style="text-align:right;"><strong>Total Pendapatan</strong></td>
                    <td colspan="4" style="text-align:left;"><strong>Rp <?= number_format($total_pemasukan, 0, ',', '.') ?></strong></td>
                </tr>
            </tfoot>
        </table>
        <div class="signature-container">
            <span class="jabatan"><?= e($jabatan_petugas) ?></span><br>
            <?= e($jadwal_petugas) ?><br>
            <br>
            <span class="nama"><?= e($nama_petugas) ?></span><br>
            NIP. <?= e($nip_petugas) ?><br>
            <?= e($tanggal_cetak) ?>
        </div>
    </div>
    <div class="button-container no-print">
        <button onclick="window.print()">Cetak Laporan</button>
        <a href="laporan.php">Kembali</a>
    </div>
    <script>
        // Halaman cetak resmi — bisa langsung memunculkan dialog cetak
        // (opsional; tombol tetap tersedia untuk mencetak ulang)
    </script>
</body>

</html>

<?php
$koneksi->close();
?>
