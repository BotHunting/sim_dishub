<?php
require_once '../../../core/auth.php';
sim_require_login('../login.php');
require_once '../../../core/Csrf.php';
csrf_verify_request();
// Mulai sesi
if (session_status() === PHP_SESSION_NONE) { session_start(); } 

// Sertakan file koneksi ke database
require_once '../../../assets/config.php';

// Inisialisasi variabel untuk menyimpan pesan error
$error = '';

// Periksa apakah parameter id jabatan telah diterima dari URL
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id_jabatan = (int) $_GET['id'];

    // Query untuk mengambil data jabatan berdasarkan ID
    $stmt = $koneksi->prepare("SELECT * FROM jabatan WHERE id = ?");
    $stmt->bind_param("i", $id_jabatan);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();

    // Periksa apakah query berhasil dijalankan
    if ($result && $result->num_rows > 0) {
        // Ambil data jabatan
        $jabatan = $result->fetch_assoc();
    } else {
        // Redirect ke halaman daftar jabatan jika data jabatan tidak ditemukan
        header("Location: jabatan.php");
        exit;
    }
} else {
    // Redirect ke halaman daftar jabatan jika parameter id jabatan tidak diterima
    header("Location: jabatan.php");
    exit;
}

// Periksa apakah form telah disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Periksa apakah pengguna yakin ingin menghapus jabatan
    if ($_POST['konfirmasi'] == 'ya') {
        // Query untuk menghapus jabatan dari database
        $stmt_del = $koneksi->prepare("DELETE FROM jabatan WHERE id = ?");
        $stmt_del->bind_param("i", $id_jabatan);

        // Jalankan query
        if ($stmt_del->execute()) {
            $stmt_del->close();
            // Redirect ke halaman daftar jabatan setelah berhasil menghapus jabatan
            header("Location: jabatan.php");
            exit;
        } else {
            $error = "Error: " . $koneksi->error;
        }
    } else {
        // Redirect ke halaman daftar jabatan jika pengguna membatalkan penghapusan
        header("Location: jabatan.php");
        exit;
    }
}
?>
<?php include_once 'header.php'; ?>
<div class="container mt-5">
    <h1>Hapus Jabatan</h1>
    <p>Apakah Anda yakin ingin menghapus jabatan "<?php echo e($jabatan['nama_jabatan']); ?>"?</p>
    <form action="" method="post"><?php echo csrf_field(); ?>
        <input type="hidden" name="konfirmasi" value="ya">
        <?php if ($error) : ?>
            <div class="alert alert-danger" role="alert">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
        <button type="submit" class="btn btn-danger">Ya, Hapus</button>
        <a href="jabatan.php" class="btn btn-secondary">Tidak, Batalkan</a>
    </form>
</div>
<?php include_once 'footer.php'; ?>