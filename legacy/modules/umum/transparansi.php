<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once __DIR__ . '/../../assets/config.php';

// Data Publik & Transparansi — read-only, tanpa login.
// Output wajib di-escape dengan e().

$pegawai_per_bidang = [];
if ($stmt = $koneksi->prepare("SELECT bidang, COUNT(*) AS total FROM pegawai GROUP BY bidang ORDER BY bidang")) {
    $stmt->execute();
    $pegawai_per_bidang = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
}

$struktur_jabatan = [];
if ($stmt = $koneksi->prepare("SELECT nama_jabatan, seksi, bidang, jumlah_pegawai, anjab FROM jabatan ORDER BY bidang, seksi, nama_jabatan")) {
    $stmt->execute();
    $struktur_jabatan = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
}

// Daftar bidang unik untuk filter
$daftar_bidang = array_values(array_unique(array_filter(array_column($struktur_jabatan, 'bidang'))));
sort($daftar_bidang);

$inventaris = [];
if ($stmt = $koneksi->prepare("SELECT nomor_inventaris, nama_barang, jumlah, kondisi, tahun FROM pengelolaan ORDER BY tahun DESC, nama_barang")) {
    $stmt->execute();
    $inventaris = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
}

$stat_pelayanan = ['total' => 0, 'pending' => 0, 'approved' => 0, 'rejected' => 0];
if ($stmt = $koneksi->prepare("SELECT status, COUNT(*) AS total FROM pelayananumum GROUP BY status")) {
    $stmt->execute();
    foreach ($stmt->get_result()->fetch_all(MYSQLI_ASSOC) as $r) {
        $key = strtolower($r['status']);
        if (isset($stat_pelayanan[$key])) {
            $stat_pelayanan[$key] = (int)$r['total'];
        }
        $stat_pelayanan['total'] += (int)$r['total'];
    }
    $stmt->close();
}

$stat_pengawasan = ['total' => 0, 'approved' => 0];
if ($stmt = $koneksi->prepare("SELECT status, COUNT(*) AS total FROM pengawasan GROUP BY status")) {
    $stmt->execute();
    foreach ($stmt->get_result()->fetch_all(MYSQLI_ASSOC) as $r) {
        $stat_pengawasan['total'] += (int)$r['total'];
        if (strtolower($r['status']) === 'approved') {
            $stat_pengawasan['approved'] += (int)$r['total'];
        }
    }
    $stmt->close();
}

$total_pegawai = array_sum(array_column($pegawai_per_bidang, 'total'));
$total_inventaris = count($inventaris);
?>
<?php include("header.php"); ?>
<main class="main">

    <!-- Hero dengan gambar latar (bukan kotak hitam) -->
    <section class="hero section">
        <img src="assets/img/hero-bg.jpg" alt="" data-aos="fade-in">
        <div class="container">
            <h2 data-aos="fade-up" data-aos-delay="100">Data Publik &amp; Transparansi</h2>
            <p data-aos="fade-up" data-aos-delay="200">Rekapitulasi data terbuka Dinas Perhubungan Kabupaten Fakfak — kepegawaian, struktur jabatan, aset/inventaris, dan statistik pelayanan. Seluruh data bersifat <strong>read-only</strong>.</p>
        </div>
    </section><!-- /Hero -->

    <!-- Statistik Ringkas -->
    <section class="section counts">
        <div class="container" data-aos="fade-up">
            <div class="row gy-4">
                <div class="col-lg-3 col-md-6"><div class="stats-item text-center w-100 h-100">
                    <span data-purecounter-start="0" data-purecounter-end="<?php echo (int)$total_pegawai; ?>" data-purecounter-duration="1" class="purecounter"></span>
                    <p>Total Pegawai</p>
                </div></div>
                <div class="col-lg-3 col-md-6"><div class="stats-item text-center w-100 h-100">
                    <span data-purecounter-start="0" data-purecounter-end="<?php echo (int)$stat_pelayanan['total']; ?>" data-purecounter-duration="1" class="purecounter"></span>
                    <p>Pengajuan Pelayanan</p>
                </div></div>
                <div class="col-lg-3 col-md-6"><div class="stats-item text-center w-100 h-100">
                    <span data-purecounter-start="0" data-purecounter-end="<?php echo (int)$stat_pelayanan['approved']; ?>" data-purecounter-duration="1" class="purecounter"></span>
                    <p>Pelayanan Selesai</p>
                </div></div>
                <div class="col-lg-3 col-md-6"><div class="stats-item text-center w-100 h-100">
                    <span data-purecounter-start="0" data-purecounter-end="<?php echo (int)$total_inventaris; ?>" data-purecounter-duration="1" class="purecounter"></span>
                    <p>Jenis Aset Tercatat</p>
                </div></div>
            </div>
        </div>
    </section>

    <!-- Tabs Konten -->
    <section class="section">
        <div class="container">
            <ul class="nav nav-tabs mb-4" id="tabTransparansi" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="tab-stat-tab" data-bs-toggle="tab" data-bs-target="#tab-stat" type="button" role="tab">Statistik &amp; Pegawai</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-jabatan-tab" data-bs-toggle="tab" data-bs-target="#tab-jabatan" type="button" role="tab">Struktur Jabatan &amp; Anjab</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="tab-inventaris-tab" data-bs-toggle="tab" data-bs-target="#tab-inventaris" type="button" role="tab">Aset &amp; Inventaris</button>
                </li>
            </ul>
            <div class="tab-content" id="tabTransparansiContent">

                <!-- Tab 1: Statistik & Pegawai per Bidang -->
                <div class="tab-pane fade show active" id="tab-stat" role="tabpanel">
                    <div class="row gy-4 mb-4">
                        <div class="col-md-6">
                            <h4>Pengajuan Pelayanan Masyarakat</h4>
                            <ul>
                                <li>Total masuk: <strong><?php echo (int)$stat_pelayanan['total']; ?></strong></li>
                                <li>Diproses: <strong><?php echo (int)$stat_pelayanan['pending']; ?></strong></li>
                                <li>Selesai/Disetujui: <strong><?php echo (int)$stat_pelayanan['approved']; ?></strong></li>
                                <li>Ditolak: <strong><?php echo (int)$stat_pelayanan['rejected']; ?></strong></li>
                            </ul>
                            <p><a href="tambah_pelayanan.php">Ajukan layanan baru</a> · <a href="../publik/transparansi.php">Statistik lintas modul</a></p>
                        </div>
                        <div class="col-md-6">
                            <h4>SPT / Pengawasan</h4>
                            <ul>
                                <li>Total: <strong><?php echo (int)$stat_pengawasan['total']; ?></strong></li>
                                <li>Selesai/Disetujui: <strong><?php echo (int)$stat_pengawasan['approved']; ?></strong></li>
                            </ul>
                        </div>
                    </div>
                    <h4>Pegawai per Bidang</h4>
                    <div class="row gy-4">
                        <?php foreach ($pegawai_per_bidang as $p): ?>
                        <div class="col-lg-3 col-md-4 col-6">
                            <div class="icon-box text-center">
                                <h4><?php echo (int)$p['total']; ?></h4>
                                <p><?php echo e($p['bidang']); ?></p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <?php if (empty($pegawai_per_bidang)): ?>
                        <div class="col-12"><p class="text-muted">Belum ada data pegawai.</p></div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Tab 2: Struktur Jabatan & Anjab -->
                <div class="tab-pane fade" id="tab-jabatan" role="tabpanel">
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <input type="text" id="filterJabatan" class="form-control" placeholder="Cari jabatan / seksi...">
                        </div>
                        <div class="col-md-4">
                            <select id="filterBidang" class="form-select">
                                <option value="">Semua Bidang</option>
                                <?php foreach ($daftar_bidang as $b): ?>
                                <option value="<?php echo e($b); ?>"><?php echo e($b); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-striped align-middle" id="tabelJabatan">
                            <thead><tr><th>Bidang</th><th>Seksi</th><th>Jabatan</th><th>Jumlah Pegawai</th><th>Anjab</th></tr></thead>
                            <tbody>
                            <?php foreach ($struktur_jabatan as $j): ?>
                                <tr data-bidang="<?php echo e($j['bidang']); ?>" data-teks="<?php echo e(mb_strtolower($j['nama_jabatan'] . ' ' . $j['seksi'] . ' ' . $j['bidang'])); ?>">
                                    <td><?php echo e($j['bidang']); ?></td>
                                    <td><?php echo e($j['seksi']); ?></td>
                                    <td><?php echo e($j['nama_jabatan']); ?></td>
                                    <td><?php echo (int)$j['jumlah_pegawai']; ?></td>
                                    <td class="cell-anjab">
                                        <?php if (!empty($j['anjab'])): ?>
                                            <?php if (preg_match('#^https?://#i', $j['anjab'])): ?>
                                                <a href="<?php echo e($j['anjab']); ?>" target="_blank" rel="noopener">Lihat Dokumen</a>
                                            <?php else: ?>
                                                <?php $lokal = 'templates/anjab/' . basename($j['anjab']); ?>
                                                <?php if (is_file(__DIR__ . '/' . $lokal)): ?>
                                                    <a href="<?php echo e($lokal); ?>" target="_blank" rel="noopener">Lihat Dokumen</a>
                                                <?php else: ?>
                                                    <span class="text-muted" title="Berkas belum diunggah">Belum tersedia</span>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span class="text-muted">—</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($struktur_jabatan)): ?>
                                <tr><td colspan="5" class="text-muted">Belum ada data jabatan.</td></tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Tab 3: Aset & Inventaris -->
                <div class="tab-pane fade" id="tab-inventaris" role="tabpanel">
                    <div class="table-responsive">
                        <table class="table table-striped align-middle">
                            <thead><tr><th>No. Inventaris</th><th>Nama Barang</th><th>Jumlah</th><th>Kondisi</th><th>Tahun</th></tr></thead>
                            <tbody>
                            <?php foreach ($inventaris as $b): ?>
                                <tr>
                                    <td><?php echo e($b['nomor_inventaris']); ?></td>
                                    <td><?php echo e($b['nama_barang']); ?></td>
                                    <td><?php echo (int)$b['jumlah']; ?></td>
                                    <td><?php echo e($b['kondisi']); ?></td>
                                    <td><?php echo e($b['tahun']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($inventaris)): ?>
                                <tr><td colspan="5" class="text-muted">Belum ada data inventaris.</td></tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </section>

</main>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var input = document.getElementById('filterJabatan');
    var select = document.getElementById('filterBidang');
    var rows = document.querySelectorAll('#tabelJabatan tbody tr[data-bidang]');
    function filterTable() {
        var q = (input.value || '').toLowerCase();
        var b = select.value;
        rows.forEach(function (tr) {
            var okBidang = !b || tr.dataset.bidang === b;
            var okTeks = !q || tr.dataset.teks.indexOf(q) !== -1;
            tr.style.display = (okBidang && okTeks) ? '' : 'none';
        });
    }
    if (input) input.addEventListener('input', filterTable);
    if (select) select.addEventListener('change', filterTable);
});
</script>
<?php include("footer.php"); ?>
