<?php
require_once '../../../core/auth.php';
sim_require_login('../login.php');
require_once '../../../core/Csrf.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') { csrf_verify(); }
require_once '../../../assets/config.php';
// Inisialisasi variabel dengan nilai default
$nomor_surat = $tanggal = $pengirim = $penerima = $subjek = $isi = $file_google_drive = "";  // Tambahkan inisialisasi variabel $file_google_drive
$error = "";

// Ambil data nama_seksi dari tabel seksi
$query_seksi = "SELECT * FROM seksi";
$result_seksi = mysqli_query($koneksi, $query_seksi);
$seksi_options = "";
if (mysqli_num_rows($result_seksi) > 0) {
    while ($row_seksi = mysqli_fetch_assoc($result_seksi)) {
        $seksi_options .= '<option value="' . $row_seksi["nama_seksi"] . '">' . $row_seksi["nama_seksi"] . '</option>';
    }
}

// Set status secara otomatis ke "Draft"
$status = "Draft";

// Cek apakah form telah disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil nilai dari form
    $nomor_surat = $_POST['nomor_surat'];
    $tanggal = $_POST['tanggal'];
    $pengirim = $_POST['pengirim'];
    $penerima = $_POST['penerima'];
    $subjek = $_POST['subjek'];
    $isi = $_POST['isi'];
    $file_google_drive = $_POST['file_google_drive']; // Ambil link Google Drive

    // Validasi input
    if (empty($nomor_surat) || empty($tanggal) || empty($pengirim) || empty($penerima) || empty($subjek) || empty($isi) || empty($file_google_drive)) {
        $error = "Semua kolom harus diisi";
    } else {
        // Insert data ke database
        $stmt = $koneksi->prepare("INSERT INTO suratmenyurat (nomor_surat, tanggal, pengirim, penerima, subjek, isi, status, file_google_drive) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("ssssssss", $nomor_surat, $tanggal, $pengirim, $penerima, $subjek, $isi, $status, $file_google_drive);
            if ($stmt->execute()) {
                $stmt->close();
                header("Location: surat_menyurat.php");
                exit;
            }
            $stmt->close();
        }
        $error = "Terjadi kesalahan saat menambahkan data.";
    }
}
?>
<?php include_once 'header.php'; ?>
<div class="container mt-5">
    <h2>Tambah Surat</h2>
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" enctype="multipart/form-data"><?php echo csrf_field(); ?>
        <div class="form-group">
            <label for="nomor_surat">Nomor Surat</label>
            <input type="text" class="form-control" id="nomor_surat" name="nomor_surat" value="<?php echo e($nomor_surat); ?>" required>
        </div>
        <div class="form-group">
            <label for="tanggal">Tanggal</label>
            <input type="date" class="form-control" id="tanggal" name="tanggal" value="<?php echo date('Y-m-d'); ?>" required>
        </div>
        <div class="form-group">
            <label>Pengirim :</label>
            <select class="form-control" id="pengirim" name="pengirim">
                <?php echo $seksi_options; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="penerima">Ditujukan Ke</label>
            <input type="text" class="form-control" id="penerima" name="penerima" value="<?php echo e($penerima); ?>" required>
        </div>
        <div class="form-group">
            <label for="subjek">Subjek</label>
            <input type="text" class="form-control" id="subjek" name="subjek" value="<?php echo e($subjek); ?>" required>
        </div>
        <div class="form-group">
            <label for="isi">Isi Surat</label>
            <textarea class="form-control" id="isi" name="isi" rows="5" required><?php echo e($isi); ?></textarea>
        </div>
        <div class="form-group">
            <label for="file_google_drive">Link Google Drive (File Surat)</label>
            <input type="url" class="form-control" id="file_google_drive" name="file_google_drive" value="<?php echo e($file_google_drive); ?>" placeholder="Masukkan link Google Drive" required>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="javascript:history.go(-1);" class="btn btn-secondary">Kembali</a>
        <?php if (!empty($error)) { ?>
            <div class="alert alert-danger mt-3"><?php echo $error; ?></div>
        <?php } ?>
    </form>
</div>
<div style="height: 100px;"></div>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php include_once 'footer.php'; ?>