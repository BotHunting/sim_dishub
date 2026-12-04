<?php
require_once '../../core/auth.php';
sim_require_login('login.php'); include_once '../../views/layouts/admin_header.php'; ?>

<div class="container">
    <h1>Edit Terminal</h1>
    <?php
    include_once '../../assets/config.php';

    // Cek apakah parameter id telah diterima dari URL
    if (isset($_GET['id']) && ctype_digit($_GET['id'])) {
        $id = (int) $_GET['id'];

        // Query untuk mengambil data terminal berdasarkan ID
        $stmt = $koneksi->prepare("SELECT * FROM Terminal WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $stmt->close();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
    ?>
            <!-- Form untuk mengedit terminal -->
            <form action="proses_edit_terminal.php" method="post" enctype="multipart/form-data"><?php echo csrf_field(); ?>
                <input type="hidden" name="id" value="<?php echo e($row['id']); ?>">
                <div class="mb-3">
                    <label for="lokasi" class="form-label">Lokasi Terminal:</label>
                    <input type="text" class="form-control" id="lokasi" name="lokasi" value="<?php echo e($row['lokasi']); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="alamat" class="form-label">Alamat:</label>
                    <input type="text" class="form-control" id="alamat" name="alamat" value="<?php echo e($row['alamat']); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="keterangan" class="form-label">Keterangan:</label>
                    <textarea class="form-control" id="keterangan" name="keterangan"><?php echo e($row['keterangan']); ?></textarea>
                </div>
                <div class="mb-3">
                    <label for="foto" class="form-label">Foto:</label>
                    <input type="file" class="form-control" id="foto" name="foto">
                </div>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="tambah_terminal.php" class="btn btn-secondary">Kembali</a>
            </form>
    <?php
        } else {
            echo "<p>Data terminal tidak ditemukan.</p>";
        }
    } else {
        echo "<p>Parameter ID tidak ditemukan.</p>";
    }
    $koneksi->close();
    ?>
</div>
<?php include_once '../../views/layouts/admin_footer.php'; ?>
