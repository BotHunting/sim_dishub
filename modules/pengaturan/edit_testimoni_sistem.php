<?php
require_once '../../core/auth.php';
sim_require_login('../auth/login.php');
include_once '../../assets/config.php';

// Cek apakah parameter id diberikan
if (isset($_GET['id']) && ctype_digit($_GET['id'])) {
    $id = (int) $_GET['id'];

    // Query untuk mengambil data testimoni dengan id tertentu
    $stmt = $koneksi->prepare("SELECT * FROM testimoni_sistem WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
?>
        <?php include("../../views/layouts/admin_header.php"); ?>
        <div class="container mt-5">
            <h2 class="mb-4">Edit Testimoni Sistem</h2>
            <div class="row">
                <form action="proses_edit_testimoni_sistem.php" method="POST" enctype="multipart/form-data"><?php echo csrf_field(); ?>
                    <input type="hidden" name="id" value="<?php echo e($row['id']); ?>">
                    <div>
                        <label for="nama">Nama:</label><br>
                        <input type="text" class="form-control" id="nama" name="nama" value="<?php echo e($row['nama']); ?>" required><br><br>
                    </div>
                    <div>
                        <label for="jabatan">Jabatan:</label><br>
                        <input type="text" class="form-control" id="jabatan" name="jabatan" value="<?php echo e($row['jabatan']); ?>" required><br><br>
                    </div>
                    <div>
                        <label for="keterangan">Keterangan:</label><br>
                        <textarea id="keterangan" class="form-control" name="keterangan" rows="4" required><?php echo e($row['keterangan']); ?></textarea><br><br>
                    </div>
                    <div>
                        <label for="foto">Foto:</label><br>
                        <input type="file" class="form-control" id="foto" name="foto" accept="image/*"><br><br>
                        <?php if (!empty($row['foto'])) : ?>
                            <img src="../../assets/img/testimonials/<?php echo e($row['foto']); ?>" alt="Foto Lama" style="max-width: 200px;">
                            <input type="hidden" name="foto_lama" value="<?php echo e($row['foto']); ?>">
                        <?php endif; ?>
                    </div><br>
                    <div>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <a href="testi_sistem.php" class="btn btn-secondary">Kembali</a>
                    </div><br>
                </form>
            </div>
        </div>
<?php
    } else {
        echo "Testimoni tidak ditemukan.";
    }
} else {
    echo "ID testimoni tidak diberikan.";
}
?>
<?php include("../../views/layouts/admin_footer.php"); ?>