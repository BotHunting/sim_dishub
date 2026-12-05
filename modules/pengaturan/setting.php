<?php
require_once '../../core/auth.php';
sim_require_login('../auth/login.php');
require_once '../../core/Csrf.php';

$page_title  = 'Pengaturan Sistem';
$active_menu = 'sistem-menu';

include("../../views/layouts/admin_header.php");

$menu_pengaturan = [
    ['testi_home.php',              'Testimoni Home',        'Testimoni yang tampil di halaman utama',            'bi-chat-square-quote', 'primary'],
    ['testi_sistem.php',            'Testimoni Sistem',      'Testimoni kepuasan pengguna sistem',               'bi-emoji-smile',       'success'],
    ['setting_pelayanan.php',       'Menu Pelayanan',        'Kelola testimoni & harga layanan Dishub',          'bi-briefcase',         'info'],
    ['testi_pegawai.php',           'Testimoni Pegawai',     'Testimoni kinerja pegawai',                        'bi-person-badge',      'warning'],
    ['setting_pelayanan_kantor.php','Waktu Pelayanan',       'Atur jam & hari pelayanan kantor',                 'bi-clock-history',     'secondary'],
];
?>
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-gear me-2"></i>Menu Pengaturan</h5>
                    <a href="panel.php" class="btn btn-sm btn-outline-primary"><i class="bi bi-people me-1"></i>Manajemen Akun</a>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <?php foreach ($menu_pengaturan as [$href, $judul, $desc, $icon, $warna]): ?>
                            <div class="col-md-6 col-lg-4">
                                <a href="<?php echo e($href); ?>" class="card border h-100 text-decoration-none text-reset">
                                    <div class="card-body d-flex align-items-start gap-3">
                                        <div class="rounded-circle bg-<?php echo $warna; ?> bg-opacity-10 text-<?php echo $warna === 'warning' ? 'dark' : $warna; ?> d-flex align-items-center justify-content-center flex-shrink-0" style="width:44px;height:44px">
                                            <i class="bi <?php echo e($icon); ?> fs-5"></i>
                                        </div>
                                        <div>
                                            <div class="fw-semibold"><?php echo e($judul); ?></div>
                                            <div class="text-muted small"><?php echo e($desc); ?></div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
include("../../views/layouts/admin_footer.php");
?>
