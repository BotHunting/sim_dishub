<?php
require_once '../../core/auth.php';
sim_require_kepala('../auth/login.php');
require_once '../../core/Csrf.php';
include_once '../../assets/config.php';

// Inisialisasi variabel
$username = "";
$username_err = "";

// Cek parameter dari URL
if (isset($_GET['username']) && !empty($_GET['username'])) {
    $username = $_GET['username'];
    
    // Verifikasi CSRF token untuk link hapus
    $token = $_GET['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['_csrf'] ?? '', $token)) {
        http_response_code(419);
        exit('CSRF token tidak valid.');
    }
    
    // Verifikasi bahwa admin yang login tidak bisa menghapus diri sendiri
    $current_username = $_SESSION['username'] ?? '';
    if ($current_username === $username) {
        $_SESSION['flash_error'] = "Tidak bisa menghapus akun sendiri."; 
        header("Location: panel.php");
        exit();
    }
    
    // Verifikasi bahwa username target ada
    $select_sql = "SELECT * FROM admin WHERE username = ?";
    $select_stmt = $koneksi->prepare($select_sql);
    if (!$select_stmt) {
        error_log("hapus_admin prepare select gagal: " . $koneksi->error);
        $_SESSION['flash_error'] = "Terjadi kesalahan sistem.";
        header("Location: panel.php");
        exit();
    }
    
    $select_stmt->bind_param("s", $username);
    $select_stmt->execute();
    $select_stmt->store_result();
    
    if ($select_stmt->num_rows > 0) {
        $select_stmt->close();
    } else {
        $_SESSION['flash_error'] = "Admin tidak ditemukan.";
        $select_stmt->close();
        header("Location: panel.php");
        exit();
    }
}

// Proses penghapusan ketika konfirmasi dilakukan (POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    csrf_verify();
    
    $username = $_POST['username'] ?? '';
    if ($username === '') {
        $_SESSION['flash_error'] = "Username tidak valid.";
        header("Location: panel.php");
        exit();
    }
    
    // Verifikasi bahwa admin yang login tidak bisa menghapus diri sendiri
    $current_username = $_SESSION['username'] ?? '';
    if ($current_username === $username) {
        $_SESSION['flash_error'] = "Tidak bisa menghapus akun sendiri."; 
        header("Location: panel.php");
        exit();
    }
    
    // Hapus admin dari database menggunakan prepared statement
    $delete_sql = "DELETE FROM admin WHERE username = ?";
    $delete_stmt = $koneksi->prepare($delete_sql);
    if (!$delete_stmt) {
        error_log("hapus_admin prepare delete gagal: " . $koneksi->error);
        $_SESSION['flash_error'] = "Terjadi kesalahan sistem saat menghapus admin.";
        header("Location: panel.php");
        exit();
    }
    
    $delete_stmt->bind_param("s", $username);
    $delete_result = $delete_stmt->execute();
    $delete_stmt->close();
    
    if ($delete_result) {
        sim_audit_log($koneksi, 'sistem', 'akun_hapus', 'admin', null, "Hapus akun admin {$username}");
        $_SESSION['flash_success'] = "Admin $username berhasil dihapus.";
    } else {
        $_SESSION['flash_error'] = "Gagal menghapus admin.";
    }
    
    $koneksi->close();
    header("Location: panel.php");
    exit();
}
?>
<?php include("../../views/layouts/admin_header.php"); ?>
<div class="container">
    <h2>Hapus Admin</h2>
    <?php if (!empty($_SESSION['flash_error'])): ?>
        <div class="alert alert-danger"><?php echo $_SESSION['flash_error']; unset($_SESSION['flash_error']); ?></div>
    <?php endif; ?>
    <?php if (!empty($_SESSION['flash_success'])): ?>
        <div class="alert alert-success"><?php echo $_SESSION['flash_success']; unset($_SESSION['flash_success']); ?></div>
    <?php endif; ?>
    <?php if (!empty($username_err)): ?>
        <div class="alert alert-danger"><?php echo $username_err; ?></div>
    <?php endif; ?>
    <p>Apakah Anda yakin ingin menghapus admin dengan username: <strong><?php echo $username; ?></strong>?</p>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>?csrf_token=<?php echo csrf_token(); ?>&username=<?php echo urlencode($username); ?>" method="post"><?php echo csrf_field(); ?>
        <input type="hidden" name="username" value="<?php echo $username; ?>">
        <div class="form-group">
            <input type="submit" class="btn btn-danger" value="Hapus">
            <a href="panel.php" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
<?php include("../../views/layouts/admin_footer.php"); ?>
