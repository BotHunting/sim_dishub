<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once '../../core/Csrf.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') { csrf_verify(); }

// Cek apakah pengguna sudah login, jika belum redirect ke halaman login
if (!isset($_SESSION["logged_in"]) || $_SESSION["logged_in"] !== true) {
    header("Location: ../auth/login.php");
    exit;
}

// Baca kunci yang diizinkan dari environment variable (DISHUB_AUTH_KEYS)
// Format: comma-separated, contoh: "key1,key2,key3"
// Fallback ke array kosong (tidak ada kunci valid) agar tidak ada hardcoded secret.
$env_keys = getenv('DISHUB_AUTH_KEYS');
$keys = $env_keys !== false && $env_keys !== '' ? array_map('trim', explode(',', $env_keys)) : [];

$error_message = "";

// Cek apakah form telah disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Periksa apakah kunci yang dimasukkan adalah salah satu dari yang diterima
    if (in_array($_POST['key'], $keys, true)) {
        // Jika benar, simpan kunci di session
        $_SESSION['authenticator_key'] = $_POST['key'];
        // Redirect ke halaman panel.php
        header("Location: panel.php");
        exit;
    } else {
        // Jika kunci tidak cocok, tampilkan pesan kesalahan
        $error_message = "Kunci yang dimasukkan tidak valid. Silakan coba lagi.";
    }
}
?>
<?php include("../../views/layouts/admin_header.php"); ?>
<div class="container">
    <h2>Set Authenticator Key</h2>
    <?php if (!empty($error_message)) : ?>
        <div class="alert alert-danger" role="alert">
            <?php echo e($error_message); ?>
        </div>
    <?php endif; ?>
    <?php if (empty($keys)): ?>
        <div class="alert alert-warning">
            <strong>Peringatan:</strong> Tidak ada kunci autentikator yang dikonfigurasi.
            Set environment variable <code>DISHUB_AUTH_KEYS</code> (comma-separated) di server.
        </div>
    <?php endif; ?>
    <p>Masukkan kunci dari aplikasi autentikasi:</p>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post"><?php echo csrf_field(); ?>
        <div class="form-group">
            <label for="key1">Key 1:</label>
            <input type="text" class="form-control" id="key1" name="key" value="">
        </div><br>
        <div class="form-group">
            <label for="key2">Key 2:</label>
            <input type="text" class="form-control" id="key2" name="key" value="">
        </div><br>
        <div class="form-group">
            <label for="key3">Key 3:</label>
            <input type="text" class="form-control" id="key3" name="key" value="">
        </div><br>
        <div class="form-group">
            <input type="submit" class="btn" value="Simpan">
            <a href="../../index.php" class="btn btn-secondary">Batal</a>
        </div><br>
    </form>
</div>
<?php include("../../views/layouts/admin_footer.php"); ?>