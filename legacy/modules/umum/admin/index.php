<?php
require_once '../../../core/auth.php';
sim_require_login('../../auth/login.php');
require_once '../../../assets/config.php';

$cc_stats = ['pelayanan_pending' => 0, 'disposisi_pending' => 0, 'pinjaman_aktif' => 0, 'pegawai' => 0, 'inventaris' => 0, 'surat' => 0];
$cc_queries = [
    'pelayanan_pending' => "SELECT COUNT(*) FROM pelayananumum WHERE status = 'Pending'",
    'disposisi_pending' => "SELECT COUNT(*) FROM disposisi WHERE status = 'Pending'",
    'pinjaman_aktif'   => "SELECT COUNT(*) FROM pinjaman WHERE status = 'Belum Dikembalikan'",
    'pegawai'          => "SELECT COUNT(*) FROM pegawai",
    'inventaris'       => "SELECT COUNT(*) FROM pengelolaan",
    'surat'            => "SELECT COUNT(*) FROM suratmenyurat",
];
foreach ($cc_queries as $k => $q) {
    if ($r = $koneksi->query($q)) {
        $cc_stats[$k] = (int)$r->fetch_row()[0];
        $r->free();
    }
}

$stats_cards = [
    ['label' => 'Pelayanan Pending',   'value' => $cc_stats['pelayanan_pending'], 'icon' => 'bi-clipboard-list',     'url' => 'pelayanan.php',     'color' => 'warning'],
    ['label' => 'Disposisi Pending',   'value' => $cc_stats['disposisi_pending'], 'icon' => 'bi-diagram-3',          'url' => 'disposisi.php',     'color' => 'info'],
    ['label' => 'Peminjaman Aktif',    'value' => $cc_stats['pinjaman_aktif'],   'icon' => 'bi-arrow-left-right',   'url' => 'peminjaman.php',    'color' => 'danger'],
    ['label' => 'Pegawai',             'value' => $cc_stats['pegawai'],          'icon' => 'bi-people',             'url' => 'pegawai.php',       'color' => 'primary'],
    ['label' => 'Item Inventaris',     'value' => $cc_stats['inventaris'],       'icon' => 'bi-boxes',              'url' => 'pengelolaan.php',   'color' => 'success'],
    ['label' => 'Surat Menyurat',      'value' => $cc_stats['surat'],            'icon' => 'bi-envelope',           'url' => 'surat_menyurat.php','color' => 'secondary'],
];

$menus = [
    ['Pelayanan Masyarakat', 'Verifikasi & tindak lanjut pengajuan layanan publik.', 'bi-clipboard-check', 'pelayanan.php'],
    ['Disposisi & Surat',     'Buat, setujui, atau tindak lanjuti disposisi surat.', 'bi-send-check',      'disposisi.php'],
    ['Surat Menyurat',        'Kelola surat masuk/keluar & korespondensi dinas.',     'bi-envelope-open',   'surat_menyurat.php'],
    ['SPT / Pengawasan',      'Surat Perintah Tugas & pengawasan pegawai.',          'bi-person-badge',    'pengawasan.php'],
    ['Kepegawaian',           'Data pegawai, jabatan, seksi, bidang & absensi.',     'bi-people',          'pegawai.php'],
    ['Inventaris',            'Data barang, kondisi aset & peminjaman.',              'bi-boxes',           'pengelolaan.php'],
    ['Laporan',               'Rekapitulasi & laporan kepegawaian/inventaris.',       'bi-bar-chart-line',  'laporan.php'],
];

$page_title  = 'Dashboard Tata Usaha';
$active_menu = 'tu';
include_once 'header.php';
?>
<div class="container-fluid">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h1 class="h3 fw-bold mb-1">Dashboard Tata Usaha</h1>
            <p class="text-muted mb-0">Command Center administrasi — pelayanan, persuratan, kepegawaian, aset, dan laporan.</p>
        </div>
    </div>

    <!-- Kartu Statistik (klik untuk filter) -->
    <div class="row g-3 mb-4">
        <?php foreach ($stats_cards as $sc): ?>
            <div class="col-6 col-md-4 col-lg-2">
                <a href="<?php echo e($sc['url']); ?>" class="text-decoration-none">
                    <div class="card border-0 shadow-sm h-100 border-start border-4 border-<?php echo e($sc['color']); ?>">
                        <div class="card-body text-center py-3">
                            <i class="bi <?php echo e($sc['icon']); ?> fs-4 text-<?php echo e($sc['color']); ?>"></i>
                            <h4 class="mb-0 mt-1"><?php echo $sc['value']; ?></h4>
                            <small class="text-muted"><?php echo e($sc['label']); ?></small>
                        </div>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Menu Singkat -->
    <div class="row g-3 mb-4">
        <?php foreach (array_slice($menus, 0, 4) as $m): ?>
            <div class="col-md-3">
                <a href="<?php echo e($m[3]); ?>" class="btn btn-outline-primary w-100 py-2"><i class="bi <?php echo e($m[2]); ?> me-1"></i> <?php echo e($m[0]); ?></a>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Kartu Modul -->
    <div class="row g-3">
        <?php foreach ($menus as $m): ?>
            <div class="col-md-4 col-lg-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <i class="bi <?php echo e($m[2]); ?> fs-1 text-primary mb-3"></i>
                        <h6 class="card-title"><?php echo e($m[0]); ?></h6>
                        <p class="card-text text-muted small"><?php echo e($m[1]); ?></p>
                        <a href="<?php echo e($m[3]); ?>" class="btn btn-sm btn-primary">Kelola</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php include_once 'footer.php'; ?>
