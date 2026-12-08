<?php
require_once '../../../core/auth.php';
sim_require_login('../../auth/login.php');
require_once '../../../assets/config.php';
include_once '_tu.php';

// Statistik pegawai per jabatan/seksi/bidang
$allowed_sort = ['nama_jabatan', 'seksi', 'bidang'];
$sort_by = $_GET['sort'] ?? 'nama_jabatan';
if (!in_array($sort_by, $allowed_sort, true)) { $sort_by = 'nama_jabatan'; }

$data = [];
$stmt = $koneksi->prepare("SELECT `$sort_by` AS kunci, SUM(jumlah_pegawai) AS total FROM jabatan GROUP BY `$sort_by` ORDER BY total DESC");
if ($stmt) {
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res) {
        while ($r = $res->fetch_assoc()) { $data[$r['kunci']] = (int)$r['total']; }
    }
    $stmt->close();
}
$total_pegawai = array_sum($data);

$sort_label = ['nama_jabatan' => 'Jabatan', 'seksi' => 'Seksi', 'bidang' => 'Bidang'][$sort_by];

$page_title  = 'Laporan SDM';
$active_menu = 'tu-laporan';
include_once 'header.php';
?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<div class="container-fluid">
    <div class="card border-0 shadow-sm">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h5 class="mb-1"><i class="bi bi-people me-2"></i>Laporan SDM</h5>
                <span class="badge bg-primary"><?php echo $total_pegawai; ?> Pegawai</span>
            </div>
            <div class="d-flex gap-2 align-items-center">
                <div class="btn-group btn-group-sm">
                    <?php foreach ($allowed_sort as $s): ?>
                        <a href="sdm.php?sort=<?php echo $s; ?>" class="btn btn-<?php echo $sort_by === $s ? 'primary' : 'outline-primary'; ?>"><?php echo ucfirst(str_replace('_', ' ', $s)); ?></a>
                    <?php endforeach; ?>
                </div>
                <a href="laporan.php" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
            </div>
        </div>
        <div class="card-body">
            <?php if ($data): ?>
                <div style="position:relative;height:320px" class="mb-4">
                    <canvas id="pegawaiChart"></canvas>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width:5%">No</th>
                                <th><?php echo e($sort_label); ?></th>
                                <th>Jumlah Pegawai</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 1; foreach ($data as $k => $v): ?>
                                <tr>
                                    <td><?php echo $i++; ?></td>
                                    <td class="fw-semibold"><?php echo e($k); ?></td>
                                    <td><span class="badge bg-primary rounded-pill"><?php echo $v; ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="text-center text-muted py-4 mb-0">Tidak ada data.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php if ($data): ?>
<script>
new Chart(document.getElementById('pegawaiChart'), {
    type: 'bar',
    data: {
        labels: <?php echo json_encode(array_keys($data)); ?>,
        datasets: [{
            label: 'Jumlah Pegawai',
            data: <?php echo json_encode(array_values($data)); ?>,
            backgroundColor: 'rgba(13,110,253,.55)',
            borderColor: 'rgba(13,110,253,1)',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
    }
});
</script>
<?php endif; ?>
<?php include_once 'footer.php'; ?>
