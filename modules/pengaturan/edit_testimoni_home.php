<?php
require_once '../../core/auth.php';
sim_require_login('../auth/login.php');
require_once '../../core/Csrf.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') { csrf_verify(); }
include_once '../../assets/config.php';

// Mengecek apakah parameter id tersedia
if (isset($_GET['id']) && ctype_digit($_GET['id'])) {
    $id = (int) $_GET['id'];

    // Query untuk mendapatkan data testimoni berdasarkan id
    $stmt = $koneksi->prepare("SELECT * FROM testimoni_home WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        $nama = $row['nama'];
        $jabatan = $row['jabatan'];
        $keterangan = $row['keterangan'];
        $foto_lama = $row['foto'];
    } else {
        // Redirect jika id tidak valid
        header("Location: ../../index.php");
        exit();
    }
} else {
    // Redirect jika id tidak tersedia
    header("Location: ../../index.php");
    exit();
}

// Proses update testimoni
if (isset($_POST['submit'])) {
    $nama_baru = $_POST['nama'];
    $jabatan_baru = $_POST['jabatan'];
    $keterangan_baru = $_POST['keterangan'];

    require_once '../../core/upload.php';
    $foto_baru = $foto_lama;
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $foto_baru = sim_save_upload($_FILES['foto'], '../../assets/img/testihome/');
        if ($foto_baru === null) {
            echo "Format atau ukuran file foto tidak didukung.";
            exit();
        }
    }

    // Update data testimoni
    $stmt = $koneksi->prepare("UPDATE testimoni_home SET nama=?, jabatan=?, keterangan=?, foto=? WHERE id=?");
    $stmt->bind_param("ssssi", $nama_baru, $jabatan_baru, $keterangan_baru, $foto_baru, $id);
    echo $stmt->execute() ? "Testimoni berhasil diperbarui." : "Gagal memperbarui testimoni.";
    $stmt->close();

    // Redirect ke halaman utama setelah update
    header("Location: testi_home.php");
    exit();
}
?>
<?php include("../../views/layouts/admin_header.php"); ?>
<div class="container mt-5">
    <h2 class="mb-4">Edit Testimoni</h2>
    <div class="row">
        <form action="" method="POST" enctype="multipart/form-data"><?php echo csrf_field(); ?>
            <label for="nama">Nama:</label><br>
            <input type="text" class="form-control" id="nama" name="nama" value="<?php echo $nama; ?>"><br><br>

            <label for="jabatan">Jabatan:</label><br>
            <input type="text" class="form-control" id="jabatan" name="jabatan" value="<?php echo $jabatan; ?>"><br><br>

            <label for="keterangan">Keterangan:</label><br>
            <textarea id="keterangan" class="form-control" name="keterangan"><?php echo $keterangan; ?></textarea><br><br>

            <label for="foto">Foto:</label><br>
            <input type="file" class="form-control" id="foto" name="foto"><br><br>
            <?php if (!empty($row['foto'])) : ?>
                <img src="../../assets/img/testihome/<?php echo e($row['foto']); ?>" alt="Foto Lama" style="max-width: 200px;">
                <input type="hidden" name="foto_lama" value="<?php echo e($row['foto']); ?>">
            <?php endif; ?>
    </div><br>

    <input type="submit" class="btn btn-primary" name="submit" value="Simpan">
    <a href="testi_home.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>
</div>
<?php include("../../views/layouts/admin_footer.php"); ?>