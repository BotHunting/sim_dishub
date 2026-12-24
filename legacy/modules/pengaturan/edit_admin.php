<?php
require_once '../../core/auth.php';
sim_require_kepala('../auth/login.php');
require_once '../../core/Csrf.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') { csrf_verify(); }
include_once '../../assets/config.php';

$nip = $nama = $username = $rules = '';
$err = '';

$username_lama = trim($_GET['username'] ?? '');
if ($username_lama !== '') {
    $stmt = $koneksi->prepare("SELECT * FROM admin WHERE username = ?");
    $stmt->bind_param("s", $username_lama);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if (!$row) {
        header("Location: panel.php");
        exit();
    }
    $nip = $row['nip'];
    $nama = $row['nama'];
    $username = $row['username'];
    $rules = $row['rules'];
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && $username_lama !== '') {
    $password_baru = trim($_POST['password'] ?? '');
    if ($password_baru === '') {
        $err = 'Password baru wajib diisi.';
    } else {
        $stmt = $koneksi->prepare("UPDATE admin SET nip=?, nama=?, username=?, password=?, rules=? WHERE username=?");
        $param_nip = trim($_POST['nip']);
        $param_nama = mb_strtoupper(trim($_POST['nama']), 'UTF-8');
        $param_username = trim($_POST['username']);
        $param_password = password_hash($password_baru, PASSWORD_DEFAULT);
        $param_rules = in_array($_POST['rules'] ?? '', ['Staff', 'Kepala'], true) ? $_POST['rules'] : 'Staff';
        $stmt->bind_param("ssssss", $param_nip, $param_nama, $param_username, $param_password, $param_rules, $username_lama);
        if ($stmt->execute()) {
            sim_audit_log($koneksi, 'sistem', 'akun_edit', 'admin', null,
                "Edit akun {$username_lama} -> username {$param_username}, role {$param_rules}");
            if ($param_username !== $username_lama) {
                $_SESSION['username'] = $param_username;
            }
            $_SESSION['flash_success'] = 'Akun berhasil diperbarui.';
            $stmt->close();
            $koneksi->close();
            header("Location: panel.php");
            exit();
        }
        $err = 'Gagal memperbarui akun. Silakan coba lagi.';
        $stmt->close();
    }
}

$page_title  = 'Edit Akun Admin';
$active_menu = 'sistem-akun';
include("../../views/layouts/admin_header.php");
?>
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-9 col-xl-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Edit Akun Admin</h5>
                    <a href="panel.php" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
                </div>
                <form action="edit_admin.php?username=<?php echo urlencode($username_lama); ?>" method="post">
                    <?php echo csrf_field(); ?>
                    <div class="card-body">
                        <?php if ($err !== ''): ?>
                            <div class="alert alert-danger py-2"><?php echo e($err); ?></div>
                        <?php endif; ?>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="nip" class="form-label fw-semibold">NIP</label>
                                <input type="text" class="form-control" id="nip" name="nip" value="<?php echo e($nip); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="nama" class="form-label fw-semibold">Nama Lengkap</label>
                                <input type="text" class="form-control" id="nama" name="nama" style="text-transform:uppercase" value="<?php echo e($nama); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="username" class="form-label fw-semibold">Username</label>
                                <input type="text" class="form-control" id="username" name="username" value="<?php echo e($username); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="password" class="form-label fw-semibold">Password Baru</label>
                                <input type="password" class="form-control" id="password" name="password" minlength="6" required>
                                <div class="form-text">Minimal 6 karakter. Wajib diisi ulang untuk keamanan.</div>
                            </div>
                            <div class="col-md-6">
                                <label for="rules" class="form-label fw-semibold">Role</label>
                                <select name="rules" id="rules" class="form-select" required>
                                    <option value="">— Pilih Role —</option>
                                    <option value="Staff" <?php echo $rules === 'Staff' ? 'selected' : ''; ?>>Staff</option>
                                    <option value="Kepala" <?php echo $rules === 'Kepala' ? 'selected' : ''; ?>>Kepala</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent border-top d-flex gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan Perubahan</button>
                        <a href="panel.php" class="btn btn-outline-secondary"><i class="bi bi-x-lg me-1"></i>Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php
$koneksi->close();
include("../../views/layouts/admin_footer.php");
?>
