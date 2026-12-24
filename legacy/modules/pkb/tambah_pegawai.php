<?php
require_once __DIR__ . '/_init.php';
sim_require_login('../auth/login.php');
$page_title  = 'Tambah Pegawai PKB';
$active_menu = 'pkb-pegawai';
include('../../views/layouts/admin_header.php');
?>
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-person-plus me-2"></i>Tambah Pegawai Baru</h5>
                    <a href="trainers.php" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali ke Data Pegawai</a>
                </div>
                <div class="card-body">
                    <form action="proses.php?aksi=simpan" method="POST" enctype="multipart/form-data"><?php echo csrf_field(); ?>
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Pegawai</label>
                            <input type="text" class="form-control" id="nama" name="nama" required>
                        </div>
                        <div class="mb-3">
                            <label for="jabatan" class="form-label">Jabatan / Tugas</label>
                            <input type="text" class="form-control" id="jabatan" name="jabatan" placeholder="mis. Kepala UPT, Penguji Kendaraan, Administrasi" required>
                        </div>
                        <div class="mb-3">
                            <label for="deskripsi" class="form-label">Deskripsi / Keterangan</label>
                            <textarea id="deskripsi" class="form-control" name="deskripsi" rows="3" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="foto" class="form-label">Foto Pegawai</label>
                            <input type="file" class="form-control" id="foto" name="foto" accept="image/*" required>
                            <div class="form-text">Format JPG/PNG/GIF, maks 2MB.</div>
                        </div>
                        <hr>
                        <h6 class="text-muted">Media Sosial (opsional)</h6>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="twitter" class="form-label">Twitter (URL)</label>
                                <input type="url" class="form-control" id="twitter" name="twitter">
                            </div>
                            <div class="col-md-6">
                                <label for="facebook" class="form-label">Facebook (URL)</label>
                                <input type="url" class="form-control" id="facebook" name="facebook">
                            </div>
                            <div class="col-md-6">
                                <label for="instagram" class="form-label">Instagram (URL)</label>
                                <input type="url" class="form-control" id="instagram" name="instagram">
                            </div>
                            <div class="col-md-6">
                                <label for="linkedin" class="form-label">LinkedIn (URL)</label>
                                <input type="url" class="form-control" id="linkedin" name="linkedin">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Simpan Pegawai</button>
                        <a href="trainers.php" class="btn btn-outline-secondary ms-2">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../../views/layouts/admin_footer.php'; ?>
