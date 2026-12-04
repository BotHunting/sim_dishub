<?php
require_once '../../core/auth.php';
sim_require_login('../auth/login.php');
require_once '../../core/Csrf.php';
csrf_verify_request();
include_once '../../assets/config.php';

// Memeriksa apakah parameter id telah diberikan
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int) $_GET['id'];

    // Memeriksa apakah pengguna telah mengonfirmasi penghapusan
    if (isset($_POST['hapus'])) {
        $stmt = $koneksi->prepare("DELETE FROM pelayanan_kantor WHERE id = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            echo "Data berhasil dihapus.";
        } else {
            echo "Terjadi kesalahan saat menghapus data.";
        }
        $stmt->close();
    }

    // Mengambil data pelayanan kantor berdasarkan id
    $stmt = $koneksi->prepare("SELECT * FROM pelayanan_kantor WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result_select = $stmt->get_result();

    if ($result_select->num_rows > 0) {
        $row_select = $result_select->fetch_assoc();
        $nama = $row_select['nama'];
    } else {
        echo "Data tidak ditemukan.";
    }
    $stmt->close();
} else {
    echo "Parameter id tidak ditemukan.";
}
?>
<?php include("../../views/layouts/admin_header.php"); ?>
<div class="container mt-5">
    <h2>Hapus Pelayanan</h2>
    <p>Apakah Anda yakin ingin menghapus data pelayanan kantor berikut?</p>
    <p>Nama: <?php echo $nama; ?></p>
    <form action="" method="POST"><?php echo csrf_field(); ?>
        <input type="submit" class="btn btn-primary" name="hapus" value="Ya">
        <a href="setting_pelayanan_kantor.php" class="btn btn-secondary">Tidak</a>
    </form>
</div>
<?php include("../../views/layouts/admin_footer.php"); ?>