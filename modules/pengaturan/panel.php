<?php
require_once '../../core/auth.php';
sim_require_kepala('../auth/login.php');
require_once('../../assets/config.php');
require_once '../../core/Csrf.php';

$page_title  = 'Manajemen Akun Admin';
$active_menu = 'sistem-akun';

$username = $password = $confirm_password = $nama = $nip = $rules = '';
$username_err = $password_err = $confirm_password_err = $nama_err = $nip_err = $rules_err = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    csrf_verify();
    if (empty(trim($_POST["username"]))) {
        $username_err = "Username wajib diisi.";
    } else {
        $sql = "SELECT id FROM admin WHERE username = ?";
        if ($stmt = $koneksi->prepare($sql)) {
            $stmt->bind_param("s", $param_username);
            $param_username = trim($_POST["username"]);
            if ($stmt->execute()) {
                $stmt->store_result();
                if ($stmt->num_rows == 1) {
                    $username_err = "Username sudah digunakan.";
                } else {
                    $username = trim($_POST["username"]);
                }
            }
            $stmt->close();
        }
    }
    if (empty(trim($_POST['password']))) {
        $password_err = "Password wajib diisi.";
    } elseif (strlen(trim($_POST['password'])) < 6) {
        $password_err = "Password minimal 6 karakter.";
    } else {
        $password = trim($_POST['password']);
    }
    if (empty(trim($_POST["confirm_password"]))) {
        $confirm_password_err = "Konfirmasi password wajib diisi.";
    } else {
        $confirm_password = trim($_POST["confirm_password"]);
        if (empty($password_err) && ($password != $confirm_password)) {
            $confirm_password_err = "Konfirmasi password tidak cocok.";
        }
    }
    if (empty(trim($_POST["nama"]))) {
        $nama_err = "Nama wajib diisi.";
    } else {
        $nama = mb_strtoupper(trim($_POST["nama"]), 'UTF-8');
    }
    if (empty(trim($_POST["nip"]))) {
        $nip_err = "NIP wajib diisi.";
    } else {
        $nip = trim($_POST["nip"]);
    }
    if (empty(trim($_POST["rules"]))) {
        $rules_err = "Pilih role akun.";
    } else {
        $rules = trim($_POST["rules"]);
    }
    if (empty($username_err) && empty($password_err) && empty($confirm_password_err) && empty($nama_err) && empty($nip_err) && empty($rules_err)) {
        $sql = "INSERT INTO admin (nip, nama, username, password, rules) VALUES (?, ?, ?, ?, ?)";
        if ($stmt = $koneksi->prepare($sql)) {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt->bind_param("sssss", $param_nip, $param_nama, $param_username, $param_password, $param_rules);
            $param_nip = $nip;
            $param_nama = $nama;
            $param_username = $username;
            $param_password = $hashed_password;
            $param_rules = $rules;
            if ($stmt->execute()) {
                sim_audit_log($koneksi, 'sistem', 'akun_tambah', 'admin', $stmt->insert_id,
                    "Tambah akun admin {$username} (role {$rules}, NIP {$nip})");
                $_SESSION['flash_success'] = "Akun {$username} berhasil ditambahkan.";
                $stmt->close();
                $koneksi->close();
                header("Location: panel.php");
                exit();
            }
            $stmt->close();
        }
        $username_err = "Gagal menyimpan akun. Silakan coba lagi.";
    }
}

// Data akun + statistik
$akun_list = [];
$stat = ['total' => 0, 'kepala' => 0, 'staff' => 0];
if ($r = $koneksi->query("SELECT id, nama, nip, username, rules FROM admin ORDER BY nama")) {
    while ($row = $r->fetch_assoc()) {
        $akun_list[] = $row;
        $stat['total']++;
        if ($row['rules'] === 'Kepala') $stat['kepala']++; else $stat['staff']++;
    }
}
$current_user = $_SESSION['username'] ?? '';

include("../../views/layouts/admin_header.php");
?>
<div class="container-fluid">
    <?php if (!empty($_SESSION['flash_success'])): ?>
        <div class="alert alert-success alert-dismissible fade show"><?php echo e($_SESSION['flash_success']); unset($_SESSION['flash_success']); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>

    <!-- Kartu Statistik -->
    <div class="row g-3 mb-3">
        <div class="col-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100"><div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center" style="width:46px;height:46px"><i class="bi bi-people fs-5"></i></div>
                <div><div class="fs-4 fw-bold"><?php echo $stat['total']; ?></div><div class="text-muted small">Total Akun</div></div>
            </div></div>
        </div>
        <div class="col-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100"><div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-warning bg-opacity-10 text-warning d-flex align-items-center justify-content-center" style="width:46px;height:46px"><i class="bi bi-star fs-5"></i></div>
                <div><div class="fs-4 fw-bold"><?php echo $stat['kepala']; ?></div><div class="text-muted small">Role Kepala / Admin</div></div>
            </div></div>
        </div>
        <div class="col-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100"><div class="card-body d-flex align-items-center gap-3">
                <div class="rounded-circle bg-info bg-opacity-10 text-info d-flex align-items-center justify-content-center" style="width:46px;height:46px"><i class="bi bi-person fs-5"></i></div>
                <div><div class="fs-4 fw-bold"><?php echo $stat['staff']; ?></div><div class="text-muted small">Role Staff</div></div>
            </div></div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Kolom Kiri: Tambah Akun -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header"><h5 class="mb-0"><i class="bi bi-person-plus me-2"></i>Tambah Akun Pengguna</h5></div>
                <div class="card-body">
                    <form method="post" action=""><?php echo csrf_field(); ?>
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" id="nama" name="nama" style="text-transform:uppercase" value="<?php echo e($nama); ?>" required>
                            <?php if ($nama_err): ?><div class="text-danger small"><?php echo e($nama_err); ?></div><?php endif; ?>
                        </div>
                        <div class="mb-3">
                            <label for="nip" class="form-label">NIP</label>
                            <input type="text" class="form-control" id="nip" name="nip" value="<?php echo e($nip); ?>" required>
                            <?php if ($nip_err): ?><div class="text-danger small"><?php echo e($nip_err); ?></div><?php endif; ?>
                        </div>
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control" id="username" name="username" value="<?php echo e($username); ?>" required>
                            <?php if ($username_err): ?><div class="text-danger small"><?php echo e($username_err); ?></div><?php endif; ?>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                            <?php if ($password_err): ?><div class="text-danger small"><?php echo e($password_err); ?></div><?php endif; ?>
                        </div>
                        <div class="mb-3">
                            <label for="confirm_password" class="form-label">Konfirmasi Password</label>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                            <?php if ($confirm_password_err): ?><div class="text-danger small"><?php echo e($confirm_password_err); ?></div><?php endif; ?>
                        </div>
                        <div class="mb-3">
                            <label for="rules" class="form-label">Role</label>
                            <select name="rules" id="rules" class="form-select" required>
                                <option value="">— Pilih Role —</option>
                                <option value="Staff" <?php echo $rules === 'Staff' ? 'selected' : ''; ?>>Staff</option>
                                <option value="Kepala" <?php echo $rules === 'Kepala' ? 'selected' : ''; ?>>Kepala</option>
                            </select>
                            <?php if ($rules_err): ?><div class="text-danger small"><?php echo e($rules_err); ?></div><?php endif; ?>
                        </div>
                        <button type="submit" class="btn btn-primary w-100"><i class="bi bi-check-lg me-1"></i>Simpan Akun</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Daftar Akun -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <h5 class="mb-0">Daftar Akun Pengguna <span class="badge bg-secondary"><?php echo count($akun_list); ?> akun</span></h5>
                        <div class="d-flex gap-2">
                            <select class="form-select form-select-sm" id="filterRole" style="width:auto">
                                <option value="">Semua Role</option>
                                <option value="Kepala">Kepala</option>
                                <option value="Staff">Staff</option>
                            </select>
                            <input type="search" class="form-control form-control-sm" id="cariAkun" placeholder="Cari nama/username..." style="width:200px">
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="tabelAkun">
                            <thead class="table-light">
                                <tr><th style="width:5%">No</th><th>Nama &amp; NIP</th><th>Username</th><th>Role</th><th style="width:18%" class="text-end">Aksi</th></tr>
                            </thead>
                            <tbody>
                            <?php foreach ($akun_list as $i => $a): ?>
                                <tr data-teks="<?php echo e(mb_strtolower($a['nama'] . ' ' . $a['username'] . ' ' . $a['nip'])); ?>" data-role="<?php echo e($a['rules']); ?>">
                                    <td><?php echo $i + 1; ?></td>
                                    <td>
                                        <div class="fw-semibold"><?php echo e($a['nama']); ?></div>
                                        <div class="text-muted small">NIP: <?php echo e($a['nip']); ?></div>
                                    </td>
                                    <td><code><?php echo e($a['username']); ?></code><?php if ($a['username'] === $current_user): ?> <span class="badge bg-success">Anda</span><?php endif; ?></td>
                                    <td><span class="badge bg-<?php echo $a['rules'] === 'Kepala' ? 'primary' : 'secondary'; ?>"><?php echo e($a['rules']); ?></span></td>
                                    <td class="text-end text-nowrap">
                                        <a href="edit_admin.php?username=<?php echo urlencode($a['username']); ?>" class="btn btn-warning btn-sm" title="Edit"><i class="bi bi-pencil"></i></a>
                                        <?php if ($a['username'] !== $current_user): ?>
                                            <a href="hapus_admin.php?csrf_token=<?php echo e(csrf_token()); ?>&username=<?php echo urlencode($a['username']); ?>" class="btn btn-danger btn-sm" title="Hapus" onclick="return confirm('Yakin ingin menghapus akun <?php echo e(addslashes($a['nama'])); ?>?')"><i class="bi bi-trash"></i></a>
                                        <?php else: ?>
                                            <button class="btn btn-danger btn-sm" disabled title="Tidak dapat menghapus akun sendiri"><i class="bi bi-trash"></i></button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($akun_list)): ?>
                                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada akun terdaftar.</td></tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var cari = document.getElementById('cariAkun');
    var role = document.getElementById('filterRole');
    function filterAkun() {
        var q = (cari.value || '').toLowerCase();
        var r = role.value || '';
        document.querySelectorAll('#tabelAkun tbody tr[data-teks]').forEach(function (tr) {
            var okQ = tr.dataset.teks.indexOf(q) !== -1;
            var okR = r === '' || tr.dataset.role === r;
            tr.style.display = (okQ && okR) ? '' : 'none';
        });
    }
    cari.addEventListener('input', filterAkun);
    role.addEventListener('change', filterAkun);
});
</script>
<?php
$koneksi->close();
include("../../views/layouts/admin_footer.php");
?>
