<?php
require_once '../../core/auth.php';
sim_require_login('../auth/login.php');
require_once '../../core/Csrf.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') { csrf_verify(); }
require_once('../../assets/config.php');
$nama = $jabatan = $nip = $jadwal_kerja = $telepon = '';
$nama_err = $jabatan_err = $nip_err = $jadwal_kerja_err = $telepon_err = '';
$success_message = '';
$parkir_options = '';
// Gunakan prepared statement untuk SELECT dari tabel parkir (tidak sensitif)
$sql_parkir = "SELECT lokasi FROM parkir";
$stmt_parkir = $koneksi->prepare($sql_parkir);
if ($stmt_parkir) {
    $stmt_parkir->execute();
    $result_parkir = $stmt_parkir->get_result();
    if ($result_parkir->num_rows > 0) {
        while ($row_parkir = $result_parkir->fetch_assoc()) {
            $parkir_options .= '<option value="' . htmlspecialchars($row_parkir["lokasi"]) . '">' . htmlspecialchars($row_parkir["lokasi"]) . '</option>';
        }
    }
    $stmt_parkir->close();
}
// Proses saat formulir disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validasi nama
    if (empty(trim($_POST["nama"]))) {
        $nama_err = "Masukkan nama petugas.";
    } else {
        $nama = trim($_POST["nama"]);
    }
    // Validasi jabatan
    if (empty(trim($_POST["jabatan"]))) {
        $jabatan_err = "Masukkan jabatan petugas.";
    } else {
        $jabatan = trim($_POST["jabatan"]);
    }
    // Validasi NIP
    if (empty(trim($_POST["nip"]))) {
        $nip_err = "Masukkan NIP petugas.";
    } else {
        $nip = trim($_POST["nip"]);
    }
    // Validasi jadwal kerja
    if (empty(trim($_POST["jadwal_kerja"]))) {
        $jadwal_kerja_err = "Pilih jadwal kerja petugas.";
    } else {
        $jadwal_kerja = trim($_POST["jadwal_kerja"]);
    }
    // Validasi telepon
    if (empty(trim($_POST["telepon"]))) {
        $telepon_err = "Masukkan nomor telepon petugas.";
    } else {
        $telepon = trim($_POST["telepon"]);
    }
    // Jika tidak ada kesalahan validasi, tambahkan data ke database
    if (empty($nama_err) && empty($jabatan_err) && empty($nip_err) && empty($jadwal_kerja_err) && empty($telepon_err)) {
        // Query INSERT dengan prepared statement
        $sql = "INSERT INTO petugas (nama, jabatan, nip, jadwal_kerja, telepon) VALUES (?, ?, ?, ?, ?)";
        $stmt = $koneksi->prepare($sql);
        if ($stmt) {
            // Bind parameter ke query
            $stmt->bind_param("sssss", $nama, $jabatan, $nip, $jadwal_kerja, $telepon);
            if ($stmt->execute()) {
                $success_message = "Data petugas berhasil disimpan.";
                $nama = $jabatan = $nip = $jadwal_kerja = $telepon = '';
            } else {
                error_log("daftar_petugas execute gagal: " . $stmt->error);
                $success_message = "Terjadi kesalahan saat menyimpan data."; 
            }
            $stmt->close();
        }
    }
}
// Dapatkan daftar petugas dengan SELECT yang aman (hanya kolom non-sensitif)
$sql = "SELECT id, nama, nip, jabatan, jadwal_kerja, telepon FROM petugas_parkir";
$statement = $koneksi->prepare($sql);
if ($statement) {
    $statement->execute();
    $result = $statement->get_result();
} else {
    error_log("daftar_petugas prepare gagal: " . $koneksi->error);
    $result = null;
}
$no = 1;
?>
<?php include '../../views/layouts/admin_header.php'; ?>
<header>
    <h1>Daftar dan Tambah Petugas Baru</h1>
</header>
<div class="container">
    <?php if (!empty($success_message)) : ?>
        <div class="success-message"><?php echo $success_message; ?></div>
    <?php endif; ?>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post"><?php echo csrf_field(); ?>
        <div class="form-group <?php echo (!empty($nama_err)) ? 'has-error' : ''; ?>">
            <label>Nama Petugas</label>
            <input type="text" name="nama" value="<?php echo htmlspecialchars($nama); ?>">
            <span class="help-block"><?php echo $nama_err; ?></span>
        </div>
        <div class="form-group <?php echo (!empty($jabatan_err)) ? 'has-error' : ''; ?>">
            <label>Jabatan Petugas</label>
            <input type="text" name="jabatan" value="<?php echo htmlspecialchars($jabatan); ?>">
            <span class="help-block"><?php echo $jabatan_err; ?></span>
        </div>
        <div class="form-group <?php echo (!empty($nip_err)) ? 'has-error' : ''; ?>">
            <label>NIP Petugas</label>
            <input type="text" name="nip" value="<?php echo htmlspecialchars($nip); ?>">
            <span class="help-block"><?php echo $nip_err; ?></span>
        </div>
        <div class="form-group <?php echo (!empty($jadwal_kerja_err)) ? 'has-error' : ''; ?>">
            <label>Jadwal Kerja Petugas</label>
            <select name="jadwal_kerja">
                <option value="" disabled selected>Pilih Jadwal Kerja</option>
                <?php echo $parkir_options; ?>
            </select>
            <span class="help-block"><?php echo $jadwal_kerja_err; ?></span>
        </div>
        <div class="form-group <?php echo (!empty($telepon_err)) ? 'has-error' : ''; ?>">
            <label>Telepon Petugas</label>
            <input type="text" name="telepon" value="<?php echo htmlspecialchars($telepon); ?>">
            <span class="help-block"><?php echo $telepon_err; ?></span>
        </div>
        <div class="form-group">
            <input type="submit" class="btn-submit" value="Tambah Petugas">
        </div>
    </form>
</div>
<div class="container">
    <table>
        <tr>
            <th>No.</th>
            <th>Nama</th>
            <th>NIP</th>
            <th>Jabatan</th>
            <th>Jadwal Kerja</th>
            <th>Telepon</th>
            <th>Aksi</th>
        </tr>
        <?php
        if ($result && $result->num_rows > 0):
            while ($row = $result->fetch_assoc()):
                echo "<tr>";
                echo "<td>" . $no++ . "</td>";
                echo "<td>" . htmlspecialchars($row["nama"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["nip"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["jabatan"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["jadwal_kerja"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["telepon"]) . "</td>";
                echo '<td class="aksi">';
                echo '<a href="edit_petugas.php?id=' . (int)$row["id"] . '">Edit</a>';
                echo ' | ';
                echo '<a href="hapus_petugas.php?csrf_token=' . csrf_token() . '&id=' . (int)$row["id"] . '">Hapus</a>';
                echo '</td>';
                echo "</tr>";
            endwhile;
        else:
            echo "<tr><td colspan='6'>Tidak ada data petugas</td></tr>";
        endif;
        ?>
    </table>
</div>
<?php include '../../views/layouts/admin_footer.php'; ?>