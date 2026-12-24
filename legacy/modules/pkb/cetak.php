<?php
require_once __DIR__ . '/_init.php';

// ============================================================
// Cetak Surat Rekomendasi PKB — GET ?layanan=<key>&id=<id>
// Konsep sama dengan modul parkir (cetak_laporan.php):
// halaman HTML siap-cetak (@media print) + window.print().
// ============================================================

sim_require_login('../auth/login.php');

$LAYANAN = [
    'mutasi_masuk'      => 'Mutasi Masuk',
    'mutasi_keluar'     => 'Mutasi Keluar',
    'numpanguji_masuk'  => 'Numpang Uji Masuk',
    'numpanguji_keluar' => 'Numpang Uji Keluar',
    'rubah_bentuk'      => 'Rubah Bentuk',
    'rubah_sifat'       => 'Rubah Sifat',
];

$layanan = (string)($_GET['layanan'] ?? '');
$id      = (int)($_GET['id'] ?? 0);
if (!isset($LAYANAN[$layanan]) || $id <= 0) {
    header('Location: dashboard.php');
    exit;
}
$tabel = $layanan;
$label = $LAYANAN[$layanan];

$stmt = $koneksi->prepare("SELECT * FROM `$tabel` WHERE id = ? LIMIT 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$row) {
    header('Location: dashboard.php?status=notfound');
    exit;
}

// Data penandatangan: utamakan nama tersimpan saat tanda tangan (kolom penandatangan),
// fallback ke admin yang sedang login.
$penandatangan = ['nama' => '', 'nip' => '', 'jabatan' => 'Kepala Dinas Perhubungan'];
$pen_simpan = trim((string)($row['penandatangan'] ?? ''));
if ($pen_simpan !== '') {
    $penandatangan['nama'] = $pen_simpan;
    // Cari jabatan/NIP pegawai yang cocok (pegawai_pkb lalu pegawai)
    $stmt_p = $koneksi->prepare("SELECT jabatan FROM pegawai_pkb WHERE nama = ? LIMIT 1");
    if ($stmt_p) {
        $stmt_p->bind_param('s', $pen_simpan);
        $stmt_p->execute();
        $stmt_p->bind_result($p_jabatan);
        if ($stmt_p->fetch() && $p_jabatan !== '') {
            $penandatangan['jabatan'] = $p_jabatan;
        }
        $stmt_p->close();
    }
    $stmt_p2 = $koneksi->prepare("SELECT jabatan, nip FROM pegawai WHERE nama LIKE ? LIMIT 1");
    if ($stmt_p2) {
        $like = '%' . $pen_simpan . '%';
        $stmt_p2->bind_param('s', $like);
        $stmt_p2->execute();
        $stmt_p2->bind_result($p_jabatan2, $p_nip2);
        if ($stmt_p2->fetch()) {
            if ($p_jabatan2 !== '') { $penandatangan['jabatan'] = $p_jabatan2; }
            if ($p_nip2 !== '') { $penandatangan['nip'] = $p_nip2; }
        }
        $stmt_p2->close();
    }
} else {
    $username = $_SESSION['username'] ?? '';
    if ($username !== '') {
        $stmt_a = $koneksi->prepare("SELECT nama, nip, rules FROM admin WHERE username = ? LIMIT 1");
        if ($stmt_a) {
            $stmt_a->bind_param('s', $username);
            $stmt_a->execute();
            $stmt_a->bind_result($a_nama, $a_nip, $a_rules);
            if ($stmt_a->fetch()) {
                $penandatangan['nama'] = $a_nama;
                $penandatangan['nip']  = $a_nip;
                $penandatangan['jabatan'] = $a_rules === 'Kepala' ? 'Kepala Dinas Perhubungan' : 'Pejabat yang berwenang';
            }
            $stmt_a->close();
        }
    }
}

// Field khusus per layanan
$kolom_khusus = '';
foreach (['tujuan', 'rubah_bentuk_ke', 'rubah_sifat'] as $k) {
    if (isset($row[$k]) && $row[$k] !== null && $row[$k] !== '') { $kolom_khusus = $k; break; }
}
$label_kolom = ['tujuan' => 'Daerah Tujuan / Asal', 'rubah_bentuk_ke' => 'Rubah Bentuk Ke', 'rubah_sifat' => 'Rubah Sifat Ke'][$kolom_khusus] ?? '';
$no_surat = ($row['nomor_surat'] ?? '') !== '' && $row['nomor_surat'] !== '-' ? $row['nomor_surat'] : 'Belum diterbitkan';
$tanggal  = !empty($row['created_at']) ? date('d F Y', strtotime($row['created_at'])) : '-';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Rekomendasi <?= e($label) ?></title>
    <style>
        @page {
            size: A4 portrait;
            margin: 20mm 20mm 20mm 20mm;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f9f9f9;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 800px;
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
            font-size: 1.5rem;
            color: #333;
            text-decoration: underline;
        }

        header h3 {
            margin: 4px 0 0 0;
            font-size: 1.05rem;
            color: #666;
            font-weight: normal;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0 20px 0;
            background: #fff;
        }

        th,
        td {
            border: 1px solid #e0e0e0;
            padding: 8px 10px;
            text-align: left;
        }

        th {
            background-color: #ffd73f;
            color: #333;
            width: 38%;
        }

        .isi {
            line-height: 1.8;
            text-align: justify;
            margin-bottom: 20px;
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

        .button-container button {
            padding: 10px 28px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.07);
        }

        .button-container button:hover {
            background-color: #45a049;
        }

        .button-container .btn-kembali {
            padding: 10px 28px;
            background-color: #6c757d;
            color: white;
            border-radius: 4px;
            text-decoration: none;
            display: inline-block;
            margin-left: 8px;
            font-size: 1rem;
        }

        @media print {
            .no-print {
                display: none !important;
            }

            .container {
                box-shadow: none;
                padding: 0;
                margin: 0;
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
                SEKSI PENGUJIAN KENDARAAN BERMOTOR
            </div>
            <h1>SURAT REKOMENDASI <?= e(strtoupper($label)) ?></h1>
            <h3>Nomor: <?= e($no_surat) ?></h3>
        </header>

        <p class="isi">
            Yang bertanda tangan di bawah ini, menerangkan bahwa pengajuan rekomendasi
            <strong><?= e(strtolower($label)) ?></strong> kendaraan bermotor dengan data sebagai berikut
            telah diverifikasi dan direkomendasikan untuk diproses lebih lanjut:
        </p>

        <table>
            <tr><th>Nomor Uji</th><td><?= e($row['nomor_uji']) ?></td></tr>
            <tr><th>Nomor Kendaraan</th><td><?= e($row['nomor_kendaraan']) ?></td></tr>
            <tr><th>Nama Pemilik</th><td><?= e($row['nama_pemilik']) ?></td></tr>
            <?php if ($kolom_khusus !== ''): ?>
                <tr><th><?= e($label_kolom) ?></th><td><?= e($row[$kolom_khusus]) ?></td></tr>
            <?php endif; ?>
            <tr><th>Tanggal Pengajuan</th><td><?= e($tanggal) ?></td></tr>
        </table>

        <p class="isi">
            Demikian surat rekomendasi ini dibuat untuk dipergunakan sebagaimana mestinya.
        </p>

        <div class="signature-container">
            <span class="jabatan"><?= e($penandatangan['jabatan'] !== '' ? $penandatangan['jabatan'] : 'Kepala Dinas Perhubungan') ?></span><br>
            <br>
            <br>
            <span class="nama"><?= e($penandatangan['nama'] !== '' ? $penandatangan['nama'] : '____________________') ?></span><br>
            NIP. <?= e($penandatangan['nip'] !== '' ? $penandatangan['nip'] : '____________________') ?><br>
            Fakfak, <?= e(date('d F Y')) ?>
        </div>
    </div>

    <div class="button-container no-print">
        <button onclick="cetakSurat()">Cetak Surat</button>
        <a href="dashboard.php" class="btn-kembali">Kembali ke Dashboard</a>
    </div>
    <script>
        function cetakSurat() {
            window.print();
            setTimeout(function() {
                window.close();
            }, 1000);
        }
    </script>
</body>

</html>
