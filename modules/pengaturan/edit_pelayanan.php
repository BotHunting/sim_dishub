<?php
require_once '../../core/auth.php';
sim_require_login('../auth/login.php');
require_once '../../core/Csrf.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') { csrf_verify(); }
include_once '../../assets/config.php';

// Memeriksa apakah parameter id telah diberikan
if (isset($_GET['id']) && ctype_digit($_GET['id'])) {
    $id = (int) $_GET['id'];

    // Memeriksa apakah form telah disubmit
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        require_once '../../core/upload.php';

        // Memperbarui data pelayanan kantor di database
        $nama = $_POST['nama'];
        $jadwal = $_POST['jadwal'];
        $keterangan = $_POST['keterangan'];

        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            $foto = sim_save_upload($_FILES['foto'], '../../assets/img/servis/');
            if ($foto === null) {
                echo "Format atau ukuran file foto tidak didukung.";
                exit();
            }
        } else {
            // Jika tidak ada file yang diunggah, gunakan foto lama
            $stmt = $koneksi->prepare("SELECT foto FROM pelayanan_kantor WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            $stmt->close();

            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();
                $foto = $row['foto'];
            }
        }

        $stmt = $koneksi->prepare("UPDATE pelayanan_kantor SET nama=?, jadwal=?, keterangan=?, foto=? WHERE id=?");
        $stmt->bind_param("ssssi", $nama, $jadwal, $keterangan, $foto, $id);
        echo $stmt->execute() ? "Data berhasil diperbarui." : "Terjadi kesalahan saat memperbarui data.";
        $stmt->close();
    }

    // Mengambil data pelayanan kantor berdasarkan id
    $stmt = $koneksi->prepare("SELECT * FROM pelayanan_kantor WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result_select = $stmt->get_result();
    $stmt->close();

    if ($result_select->num_rows > 0) {
        $row_select = $result_select->fetch_assoc();
        $nama = $row_select['nama'];
        $jadwal = $row_select['jadwal'];
        $keterangan = $row_select['keterangan'];
        $foto = $row_select['foto'];
    } else {
        echo "Data tidak ditemukan.";
    }
} else {
    echo "Parameter id tidak ditemukan.";
}
?>
<?php include("../../views/layouts/admin_header.php"); ?>
<main class="main">
    <div class="container mt-5">
        <h2>Edit Pelayanan</h2>
        <form action="" method="POST" enctype="multipart/form-data"><?php echo csrf_field(); ?>
            <label for="nama">Nama:</label><br>
            <input type="text" id="nama" class="form-control" name="nama" value="<?php echo $nama; ?>" required><br><br>

            <label for="jadwal">Jadwal:</label><br>
            <input type="text" id="jadwal" class="form-control" name="jadwal" value="<?php echo $jadwal; ?>" required><br><br>

            <label for="keterangan">Keterangan:</label><br>
            <textarea id="keterangan" class="form-control" name="keterangan" rows="4" required><?php echo $keterangan; ?></textarea><br><br>

            <label for="foto">Foto:</label><br>
            <input type="file" id="foto" class="form-control" name="foto" accept="image/*"><br><br>

            <img src="../../assets/img/servis/<?php echo $foto; ?>" alt="Foto Lama" width="200"><br><br>

            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="setting_pelayanan_kantor.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</main>
<?php include("../../views/layouts/admin_footer.php"); ?>