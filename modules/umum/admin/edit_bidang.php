<?php
require_once '../../../core/auth.php';
sim_require_login('../login.php');
require_once '../../../core/Csrf.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') { csrf_verify(); }
// Mulai sesi
if (session_status() === PHP_SESSION_NONE) { session_start(); } 

// Sertakan file koneksi ke database
require_once '../../../assets/config.php';

// Inisialisasi variabel untuk menyimpan pesan error
$error = '';

// Periksa apakah parameter id bidang telah diterima dari URL
if (isset($_GET['id']) && ctype_digit((string) $_GET['id'])) {
    $id_bidang = (int) $_GET['id'];

    // Query untuk mengambil data bidang berdasarkan ID
    $stmt = $koneksi->prepare("SELECT * FROM bidang WHERE id = ?");
    $stmt->bind_param("i", $id_bidang);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();

    // Periksa apakah query berhasil dijalankan
    if ($result && $result->num_rows > 0) {
        // Ambil data bidang
        $bidang = $result->fetch_assoc();
    } else {
        // Redirect ke halaman daftar bidang jika data bidang tidak ditemukan
        header("Location: jabatan.php");
        exit;
    }
} else {
    // Redirect ke halaman daftar bidang jika parameter id bidang tidak diterima
    header("Location: jabatan.php");
    exit;
}

// Periksa apakah form telah disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data yang dikirimkan melalui form dan gunakan mysqli_real_escape_string
    $nama_bidang_baru = mysqli_real_escape_string($koneksi, $_POST['nama_bidang']);

    // Validasi nama bidang baru
    if (empty($nama_bidang_baru)) {
        $error = "Nama bidang harus diisi";
    } else {
        // Query untuk memperbarui nama bidang
        $stmt_update = $koneksi->prepare("UPDATE bidang SET nama_bidang = ? WHERE id = ?");
        $nama_bidang_baru = $_POST['nama_bidang'];
        $stmt_update->bind_param("si", $nama_bidang_baru, $id_bidang);

        // Jalankan query
        if ($stmt_update->execute()) {
            $stmt_update->close();
            // Redirect ke halaman daftar bidang setelah berhasil mengupdate data bidang
            header("Location: jabatan.php");
            exit;
        } else {
            $error = "Error: " . $koneksi->error;
        }
    }
}
?>
<?php include_once 'header.php'; ?>
<div class="container mt-5">
    <h1>Edit Bidang</h1>
    <!-- Form untuk mengedit bidang -->
    <form action="" method="post"><?php echo csrf_field(); ?>
        <div class="form-group">
            <label for="nama_bidang">Nama Bidang:</label>
            <input type="text" class="form-control" id="nama_bidang" name="nama_bidang" value="<?php echo htmlspecialchars($bidang['nama_bidang']); ?>" required>
        </div>
        <?php if ($error) : ?>
            <div class="alert alert-danger" role="alert">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        <a href="javascript:history.go(-1);" class="btn btn-secondary">Kembali</a>
    </form>
</div>
<div style="height: 100px;"></div>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php include_once 'footer.php'; ?>