<?php
require_once '../../core/auth.php';
require_once '../../assets/config.php';
sim_require_login('../auth/login.php');

// Parameter filter — semua divalidasi
$bulan = isset($_GET['bulan']) && ctype_digit((string)$_GET['bulan']) ? (int)$_GET['bulan'] : (int)date('m');
$tahun = isset($_GET['tahun']) && ctype_digit((string)$_GET['tahun']) ? (int)$_GET['tahun'] : (int)date('Y');
$asal_terminal = isset($_GET['asal_terminal']) ? trim((string)$_GET['asal_terminal']) : '';
$petugas_id = isset($_GET['petugas_id']) && ctype_digit((string)$_GET['petugas_id']) ? (int)$_GET['petugas_id'] : 0;

// Data petugas penandatangan (prepared statement)
$petugas_data = null;
if ($petugas_id > 0) {
    $stmt_p = $koneksi->prepare("SELECT nama, nip, jabatan, jadwal_kerja FROM petugas WHERE id = ? LIMIT 1");
    $stmt_p->bind_param("i", $petugas_id);
    $stmt_p->execute();
    $petugas_data = $stmt_p->get_result()->fetch_assoc() ?: null;
    $stmt_p->close();
}

// Data laporan
if ($asal_terminal !== '') {
    $stmt = $koneksi->prepare("SELECT * FROM kendaraan_keluar WHERE MONTH(waktu_keberangkatan) = ? AND YEAR(waktu_keberangkatan) = ? AND asal_terminal = ? ORDER BY waktu_keberangkatan");
    $stmt->bind_param("iis", $bulan, $tahun, $asal_terminal);
} else {
    $stmt = $koneksi->prepare("SELECT * FROM kendaraan_keluar WHERE MONTH(waktu_keberangkatan) = ? AND YEAR(waktu_keberangkatan) = ? ORDER BY waktu_keberangkatan");
    $stmt->bind_param("ii", $bulan, $tahun);
}
$stmt->execute();
$result = $stmt->get_result();
$rows = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$total_retribusi = array_sum(array_map(fn($r) => (float)$r['retribusi'], $rows));
$total_penumpang  = array_sum(array_map(fn($r) => (int)$r['jumlah_penumpang_keluar'], $rows));

$nama_bulan = [1=>'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
$periode = $nama_bulan[$bulan] . ' ' . $tahun;
$petugas_nama = $petugas_data['nama'] ?? null;
$petugas_nip  = $petugas_data['nip'] ?? null;
$petugas_jabatan = $petugas_data['jabatan'] ?? null;
$petugas_terminal = $petugas_data['jadwal_kerja'] ?? null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Laporan Pendapatan Terminal — <?php echo e($periode); ?></title>
<link rel="icon" href="../../assets/img/favicon.png" type="image/png">
<style>
    @page { size: A4 landscape; margin: 12mm; }
    * { box-sizing: border-box; }
    body {
        font-family: 'Segoe UI', Arial, sans-serif;
        color: #1f2937;
        margin: 0;
        padding: 16px;
        background: #f3f4f6;
        font-size: 11pt;
    }
    .sheet {
        max-width: 297mm;
        margin: 0 auto;
        background: #fff;
        padding: 10mm 12mm;
        box-shadow: 0 2px 10px rgba(0,0,0,.08);
    }
    .kop { text-align: center; border-bottom: 3px double #1f2937; padding-bottom: 10px; margin-bottom: 14px; }
    .kop h1 { font-size: 15pt; margin: 0; letter-spacing: .5px; }
    .kop h2 { font-size: 11pt; margin: 4px 0 0; font-weight: 600; color: #374151; }
    .kop .alamat { font-size: 9pt; color: #6b7280; margin-top: 4px; }
    .judul { text-align: center; margin: 12px 0 4px; }
    .judul h3 { font-size: 12pt; margin: 0; text-transform: uppercase; letter-spacing: .5px; }
    .meta { display: flex; justify-content: space-between; font-size: 10pt; color: #374151; margin-bottom: 10px; }
    .meta span b { color: #111827; }
    table.laporan { width: 100%; border-collapse: collapse; }
    table.laporan th, table.laporan td {
        border: 1px solid #374151;
        padding: 5px 6px;
        font-size: 9pt;
        text-align: center;
        vertical-align: middle;
    }
    table.laporan thead th { background: #e5e7eb; font-weight: 700; }
    table.laporan tbody tr:nth-child(even) td { background: #f9fafb; }
    table.laporan tfoot td, table.laporan tfoot th { font-weight: 700; background: #f3f4f6; }
    .ttd { display: flex; justify-content: flex-end; margin-top: 24px; }
    .ttd .isi { text-align: center; font-size: 10pt; }
    .ttd .isi .nama { font-weight: 700; text-decoration: underline; margin-top: 64px; }
    .ttd .isi .nip { margin-top: 2px; }
    .no-print { margin-top: 18px; text-align: center; }
    .no-print button, .no-print a {
        padding: 9px 26px; border-radius: 6px; border: none; cursor: pointer;
        font-size: 11pt; text-decoration: none; margin: 0 6px;
    }
    .no-print button { background: #1d4ed8; color: #fff; }
    .no-print a { background: #6b7280; color: #fff; }
    @media print {
        body { background: #fff; padding: 0; }
        .sheet { box-shadow: none; max-width: none; padding: 0; }
        .no-print { display: none !important; }
        tr { page-break-inside: avoid; }
    }
</style>
</head>
<body>
<div class="sheet">
    <div class="kop">
        <h1>PEMERINTAH KABUPATEN FAKFAK</h1>
        <h2>DINAS PERHUBUNGAN</h2>
        <div class="alamat">Jl. Imam Bonjol No. 1, Fakfak, Papua Barat 98613 &nbsp;|&nbsp; Telp. (0956) 222218</div>
    </div>

    <div class="judul"><h3>Laporan Pendapatan Terminal</h3></div>
    <div class="meta">
        <span>Periode: <b><?php echo e($periode); ?></b><?php echo $asal_terminal !== '' ? ' &nbsp;—&nbsp; Terminal: <b>' . e($asal_terminal) . '</b>' : ''; ?></span>
        <span>Dicetak: <b><?php echo e(date('d/m/Y H:i')); ?></b></span>
    </div>

    <table class="laporan">
        <thead>
            <tr>
                <th style="width:4%">No</th>
                <th>Nomor Kendaraan</th>
                <th>Jenis Angkutan</th>
                <th>Trayek</th>
                <th>Waktu Kedatangan</th>
                <th>Penumpang Masuk</th>
                <th>Waktu Keberangkatan</th>
                <th>Penumpang Keluar</th>
                <th>Tujuan Terminal</th>
                <th style="width:14%">Retribusi</th>
            </tr>
        </thead>
        <tbody>
        <?php if (empty($rows)): ?>
            <tr><td colspan="10">Tidak ada data pendapatan untuk periode ini.</td></tr>
        <?php else: foreach ($rows as $i => $row): ?>
            <tr>
                <td><?php echo $i + 1; ?></td>
                <td><?php echo e($row['nomor_kendaraan']); ?></td>
                <td><?php echo e($row['jenis_angkutan'] ?? '-'); ?></td>
                <td><?php echo e($row['trayek']); ?></td>
                <td><?php echo e($row['waktu_kedatangan']); ?></td>
                <td><?php echo (int)$row['jumlah_penumpang_masuk']; ?></td>
                <td><?php echo e($row['waktu_keberangkatan']); ?></td>
                <td><?php echo (int)$row['jumlah_penumpang_keluar']; ?></td>
                <td><?php echo e($row['tujuan_terminal']); ?></td>
                <td style="text-align:right">Rp <?php echo number_format((float)$row['retribusi'], 0, ',', '.'); ?></td>
            </tr>
        <?php endforeach; endif; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="5" style="text-align:right">Total</td>
                <td><?php echo number_format($total_penumpang, 0, ',', '.'); ?></td>
                <td colspan="3"></td>
                <td style="text-align:right">Rp <?php echo number_format($total_retribusi, 0, ',', '.'); ?></td>
            </tr>
        </tfoot>
    </table>

    <div class="ttd">
        <div class="isi">
            <div><?php echo e($petugas_jabatan ?: '____________________'); ?><?php echo $petugas_terminal ? '<br>' . e($petugas_terminal) : ''; ?></div>
            <div class="nama"><?php echo e($petugas_nama ?: '____________________'); ?></div>
            <div class="nip">NIP. <?php echo e($petugas_nip ?: '____________________'); ?></div>
        </div>
    </div>
</div>
<div class="no-print">
    <button type="button" onclick="window.print()">Cetak Laporan</button>
    <a href="laporan.php">Kembali</a>
</div>
</body>
</html>
