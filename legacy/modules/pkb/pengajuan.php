<?php
require_once __DIR__ . '/_init.php';

// ============================================================
// Pengajuan Rekomendasi PKB — wizard 3 langkah (1 pintu)
// Layanan: mutasi masuk/keluar, numpang uji masuk/keluar,
//          rubah bentuk, rubah sifat.
// ============================================================

$LAYANAN = [
    'mutasi_masuk'      => ['label' => 'Mutasi Masuk',      'tabel' => 'mutasi_masuk',      'butuh_tujuan' => true],
    'mutasi_keluar'     => ['label' => 'Mutasi Keluar',     'tabel' => 'mutasi_keluar',     'butuh_tujuan' => true],
    'numpanguji_masuk'  => ['label' => 'Numpang Uji Masuk', 'tabel' => 'numpanguji_masuk',  'butuh_tujuan' => true],
    'numpanguji_keluar' => ['label' => 'Numpang Uji Keluar','tabel' => 'numpanguji_keluar', 'butuh_tujuan' => true],
    'rubah_bentuk'      => ['label' => 'Rubah Bentuk',      'tabel' => 'rubah_bentuk',      'butuh_tujuan' => false],
    'rubah_sifat'       => ['label' => 'Rubah Sifat',       'tabel' => 'rubah_sifat',       'butuh_tujuan' => false],
];

$errors  = [];
$success = null;
$input   = $_POST;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    $layanan = $input['layanan'] ?? '';
    if (!isset($LAYANAN[$layanan])) {
        $errors[] = 'Jenis layanan tidak valid.';
    } else {
        $cfg = $LAYANAN[$layanan];

        // Validasi field wajib
        $wajib = ['nomor_kendaraan', 'nomor_uji', 'nama_pemilik'];
        if ($cfg['butuh_tujuan']) {
            $wajib[] = 'tujuan';
        } else {
            $wajib[] = 'keterangan';
        }
        foreach ($wajib as $f) {
            if (trim((string)($input[$f] ?? '')) === '') {
                $errors[] = 'Field ' . $f . ' wajib diisi.';
            }
        }

        if (!$errors) {
            $nomor_kendaraan = sim_clean_vehicle_code($input['nomor_kendaraan'] ?? '');
            $nomor_uji       = sim_clean_vehicle_code($input['nomor_uji'] ?? '');

            // Aturan 1 permohonan per nomor uji dalam 3 bulan (kecuali reject)
            $dup = pkb_cari_anti_duplikat($koneksi, $nomor_uji);
            if ($dup !== null) {
                $tgl = date('d-m-Y', strtotime($dup['created_at']));
                $errors[] = "Nomor uji {$nomor_uji} sudah memiliki permohonan {$dup['layanan']} berstatus " . strtoupper($dup['status_verifikasi']) . " pada {$tgl}. Pengajuan baru hanya dapat dilakukan setelah 3 bulan, kecuali permohonan sebelumnya berstatus REJECT.";
            }
        }

        if (!$errors) {
            $nama_pemilik    = trim($input['nama_pemilik']);
            $nomor_surat     = trim((string)($input['nomor_surat'] ?? '')) ?: '-';
            $link_gdrive     = trim((string)($input['link_file_gdrive'] ?? '')) ?: '-';

            if (in_array($layanan, ['mutasi_masuk', 'mutasi_keluar', 'numpanguji_masuk', 'numpanguji_keluar'], true)) {
                $tujuan = trim($input['tujuan']);
                $stmt = $koneksi->prepare(
                    "INSERT INTO {$cfg['tabel']} (nomor_kendaraan, nomor_uji, nama_pemilik, tujuan, nomor_surat, link_file_gdrive)
                     VALUES (?, ?, ?, ?, ?, ?)"
                );
                $stmt->bind_param('ssssss', $nomor_kendaraan, $nomor_uji, $nama_pemilik, $tujuan, $nomor_surat, $link_gdrive);
            } else {
                // rubah_bentuk -> kolom rubah_bentuk_ke, rubah_sifat -> kolom rubah_sifat
                $kolom = $layanan === 'rubah_bentuk' ? 'rubah_bentuk_ke' : 'rubah_sifat';
                $keterangan = trim($input['keterangan']);
                $stmt = $koneksi->prepare(
                    "INSERT INTO {$cfg['tabel']} (nomor_kendaraan, nomor_uji, nama_pemilik, {$kolom}, nomor_surat, link_file_gdrive)
                     VALUES (?, ?, ?, ?, ?, ?)"
                );
                $stmt->bind_param('ssssss', $nomor_kendaraan, $nomor_uji, $nama_pemilik, $keterangan, $nomor_surat, $link_gdrive);
            }

            if ($stmt && $stmt->execute()) {
                sim_audit_log($koneksi, 'pkb', 'input', $cfg['tabel'], $stmt->insert_id,
                    "Pengajuan {$cfg['label']} — nomor uji {$nomor_uji}, kendaraan {$nomor_kendaraan}");
                $success = [
                    'layanan'      => $cfg['label'],
                    'nomor_uji'    => $nomor_uji,
                    'nomor_kendaraan' => $nomor_kendaraan,
                    'waktu'        => date('d-m-Y H:i'),
                ];
            } else {
                error_log('pengajuan PKB gagal [' . $layanan . ']: ' . ($stmt ? $stmt->error : $koneksi->error));
                $errors[] = 'Gagal menyimpan pengajuan. Silakan coba lagi atau hubungi petugas.';
            }
            if ($stmt) $stmt->close();
        }
    }
}
?>
<?php include('header.php'); ?>

<main class="main">
    <div class="page-title" data-aos="fade">
        <div class="heading">
            <div class="container">
                <div class="row d-flex justify-content-center text-center">
                    <div class="col-lg-8">
                        <h1>Ajukan Rekomendasi PKB</h1>
                        <p class="mb-0">Ajukan rekomendasi Mutasi, Numpang Uji, Rubah Bentuk, atau Rubah Sifat kendaraan bermotor Anda dalam 3 langkah mudah.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="container" style="max-width: 860px;">

            <?php if ($success): ?>
                <!-- ===== HALAMAN SUKSES ===== -->
                <div class="card shadow-sm border-success">
                    <div class="card-body text-center p-5">
                        <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
                        <h2 class="mt-3">Pengajuan Berhasil Dikirim!</h2>
                        <p class="text-muted">Rekomendasi <strong><?= e($success['layanan']) ?></strong> Anda telah masuk ke sistem dan akan diproses petugas.</p>
                        <div class="row justify-content-center mt-4">
                            <div class="col-md-6">
                                <table class="table table-bordered">
                                    <tr><th>Nomor Uji</th><td><strong><?= e($success['nomor_uji']) ?></strong></td></tr>
                                    <tr><th>Nomor Kendaraan</th><td><?= e($success['nomor_kendaraan']) ?></td></tr>
                                    <tr><th>Layanan</th><td><?= e($success['layanan']) ?></td></tr>
                                    <tr><th>Waktu</th><td><?= e($success['waktu']) ?></td></tr>
                                </table>
                            </div>
                        </div>
                        <p class="mt-3">Simpan <strong>Nomor Uji</strong> Anda untuk melacak status di menu <em>Cek Status Berkas</em>.</p>
                        <a href="cek_status.php" class="btn btn-primary me-2"><i class="bi bi-search"></i> Cek Status Berkas</a>
                        <a href="index.php" class="btn btn-outline-secondary">Kembali ke Beranda</a>
                    </div>
                </div>

            <?php else: ?>
                <!-- ===== FORM WIZARD ===== -->
                <?php foreach ($errors as $err): ?>
                    <div class="alert alert-danger"><?= e($err) ?></div>
                <?php endforeach; ?>

                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <!-- Step indicator -->
                        <ul class="nav nav-pills nav-fill mb-4" id="wizardSteps">
                            <li class="nav-item"><span class="nav-link active" id="stepLabel1"><i class="bi bi-1-circle"></i> Pilih Layanan</span></li>
                            <li class="nav-item"><span class="nav-link" id="stepLabel2"><i class="bi bi-2-circle"></i> Data Kendaraan</span></li>
                            <li class="nav-item"><span class="nav-link" id="stepLabel3"><i class="bi bi-3-circle"></i> Konfirmasi</span></li>
                        </ul>

                        <form method="POST" id="formPengajuan" novalidate>
                            <?= csrf_field() ?>
                            <input type="hidden" name="layanan" id="layanan" value="<?= e($input['layanan'] ?? '') ?>">

                            <!-- STEP 1: pilih layanan -->
                            <div id="step1">
                                <div class="row g-3">
                                    <?php foreach ($LAYANAN as $key => $cfg): ?>
                                        <div class="col-md-4">
                                            <label class="layanan-card d-block border rounded p-3 text-center h-100" style="cursor:pointer;">
                                                <input type="radio" name="layanan_pilih" value="<?= e($key) ?>" class="d-none" <?= (($input['layanan'] ?? '') === $key) ? 'checked' : '' ?>>
                                                <i class="bi bi-card-checklist" style="font-size:2rem;color:#5578ff;"></i>
                                                <div class="fw-bold mt-2"><?= e($cfg['label']) ?></div>
                                                <small class="text-muted"><?= $cfg['butuh_tujuan'] ? 'Perpindahan domisili/tujuan' : 'Perubahan bentuk/sifat kendaraan' ?></small>
                                            </label>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                <div class="text-end mt-4">
                                    <button type="button" class="btn btn-primary" id="btnNext1">Lanjut <i class="bi bi-arrow-right"></i></button>
                                </div>
                            </div>

                            <!-- STEP 2: data kendaraan -->
                            <div id="step2" style="display:none;">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Nomor Kendaraan <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="nomor_kendaraan" id="f_nokend" style="text-transform:uppercase" placeholder="Contoh: L1401ZF" value="<?= e($input['nomor_kendaraan'] ?? '') ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Nomor Uji <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="nomor_uji" id="f_nouji" style="text-transform:uppercase" placeholder="Contoh: 123456789012" value="<?= e($input['nomor_uji'] ?? '') ?>" required>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Nama Pemilik <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="nama_pemilik" value="<?= e($input['nama_pemilik'] ?? '') ?>" required>
                                    </div>
                                    <div class="col-12" id="wrap_tujuan">
                                        <label class="form-label" id="label_tujuan">Daerah Tujuan / Asal <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="tujuan" id="f_tujuan" value="<?= e($input['tujuan'] ?? '') ?>">
                                    </div>
                                    <div class="col-12" id="wrap_keterangan" style="display:none;">
                                        <label class="form-label" id="label_keterangan">Keterangan Perubahan <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="keterangan" id="f_ket" value="<?= e($input['keterangan'] ?? '') ?>" placeholder="mis. rubah bentuk ke Truk, atau sifat ke Angkutan">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Nomor Surat (opsional)</label>
                                        <input type="text" class="form-control" name="nomor_surat" value="<?= e($input['nomor_surat'] ?? '') ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Link Google Drive (opsional)</label>
                                        <input type="url" class="form-control" name="link_file_gdrive" value="<?= e($input['link_file_gdrive'] ?? '') ?>">
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between mt-4">
                                    <button type="button" class="btn btn-outline-secondary" id="btnBack1"><i class="bi bi-arrow-left"></i> Kembali</button>
                                    <button type="button" class="btn btn-primary" id="btnNext2">Lanjut <i class="bi bi-arrow-right"></i></button>
                                </div>
                            </div>

                            <!-- STEP 3: konfirmasi -->
                            <div id="step3" style="display:none;">
                                <h5 class="mb-3">Konfirmasi Pengajuan</h5>
                                <table class="table table-bordered" id="tabelKonfirmasi"></table>
                                <div class="alert alert-info small mb-0">
                                    <i class="bi bi-info-circle"></i> Dengan mengirim formulir ini, Anda menyatakan data yang diisi benar. Simpan <strong>Nomor Uji</strong> untuk melacak status pengajuan.
                                </div>
                                <div class="d-flex justify-content-between mt-4">
                                    <button type="button" class="btn btn-outline-secondary" id="btnBack2"><i class="bi bi-arrow-left"></i> Kembali</button>
                                    <button type="submit" class="btn btn-success btn-lg"><i class="bi bi-send"></i> Kirim Pengajuan</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<script>
(function () {
    var layananLabels = <?= json_encode(array_map(function ($c) { return $c['label']; }, $LAYANAN)) ?>;
    var layananTujuan  = <?= json_encode(array_map(function ($c) { return $c['butuh_tujuan']; }, $LAYANAN)) ?>;
    var langkah = [document.getElementById('step1'), document.getElementById('step2'), document.getElementById('step3')];
    var labels  = [document.getElementById('stepLabel1'), document.getElementById('stepLabel2'), document.getElementById('stepLabel3')];
    var idx = 0;

    function layananTerpilih() {
        var r = document.querySelector('input[name="layanan_pilih"]:checked');
        return r ? r.value : null;
    }
    function setLayanan(key) { document.getElementById('layanan').value = key || ''; }
    function tampilkan(i) {
        langkah.forEach(function (el, n) { el.style.display = (n === i) ? 'block' : 'none'; });
        labels.forEach(function (el, n) {
            el.classList.toggle('active', n === i);
        });
        idx = i;
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
    function isiKonfirmasi() {
        var key = layananTerpilih();
        var butuhTujuan = !!layananTujuan[key];
        var rows = [
            ['Layanan', layananLabels[key] || '-'],
            ['Nomor Kendaraan', document.querySelector('[name=nomor_kendaraan]').value],
            ['Nomor Uji', document.querySelector('[name=nomor_uji]').value],
            ['Nama Pemilik', document.querySelector('[name=nama_pemilik]').value]
        ];
        var tujuan = document.querySelector('[name=tujuan]').value.trim();
        var ket = document.querySelector('[name=keterangan]').value.trim();
        if (butuhTujuan && tujuan) rows.push(['Daerah Tujuan/Asal', tujuan]);
        if (!butuhTujuan && ket) rows.push(['Keterangan', ket]);
        var ns = document.querySelector('[name=nomor_surat]').value, gd = document.querySelector('[name=link_file_gdrive]').value;
        if (ns.trim()) rows.push(['Nomor Surat', ns.trim()]);
        if (gd.trim()) rows.push(['Link Drive', gd.trim()]);
        document.getElementById('tabelKonfirmasi').innerHTML = rows.map(function (r) {
            return '<tr><th style="width:35%">' + r[0] + '</th><td>' + r[1].replace(/</g,'&lt;') + '</td></tr>';
        }).join('');
    }

    // Sinkron kartu -> hidden input + toggle field tujuan/keterangan
    document.querySelectorAll('input[name="layanan_pilih"]').forEach(function (r) {
        r.addEventListener('change', function () {
            setLayanan(this.value);
            var butuhTujuan = layananTujuan[this.value];
            document.getElementById('wrap_tujuan').style.display = butuhTujuan ? 'block' : 'none';
            document.getElementById('wrap_keterangan').style.display = butuhTujuan ? 'none' : 'block';
            document.getElementById('label_tujuan').innerHTML = (this.value === 'mutasi_keluar' || this.value === 'numpanguji_keluar')
                ? 'Daerah Tujuan <span class="text-danger">*</span>' : 'Daerah Asal / Tujuan <span class="text-danger">*</span>';
            document.getElementById('label_keterangan').innerHTML = (this.value === 'rubah_bentuk')
                ? 'Rubah Bentuk Ke <span class="text-danger">*</span>' : 'Rubah Sifat Ke <span class="text-danger">*</span>';
            document.querySelectorAll('.layanan-card').forEach(function (c) { c.classList.remove('border-primary', 'bg-light'); });
            this.closest('.layanan-card').classList.add('border-primary', 'bg-light');
        });
        if (r.checked) r.dispatchEvent(new Event('change'));
    });

    document.getElementById('btnNext1').addEventListener('click', function () {
        if (!layananTerpilih()) { alert('Pilih jenis layanan terlebih dahulu.'); return; }
        tampilkan(1);
    });
    document.getElementById('btnNext2').addEventListener('click', function () {
        var ok = true;
        document.querySelectorAll('#step2 [required]').forEach(function (el) {
            var wrap = el.closest('.col-12, .col-md-6');
            if (wrap && wrap.offsetParent === null) return; // field tersembunyi
            if (!el.value.trim()) { ok = false; el.classList.add('is-invalid'); } else { el.classList.remove('is-invalid'); }
        });
        // field wajib yang sedang tampil (tujuan/keterangan)
        ['f_tujuan', 'f_ket'].forEach(function (id) {
            var el = document.getElementById(id);
            if (el && el.offsetParent !== null && !el.value.trim()) { ok = false; el.classList.add('is-invalid'); }
        });
        if (!ok) { alert('Mohon lengkapi semua field yang wajib diisi.'); return; }
        isiKonfirmasi();
        tampilkan(2);
    });
    document.getElementById('btnBack1').addEventListener('click', function () { tampilkan(0); });
    document.getElementById('btnBack2').addEventListener('click', function () { tampilkan(1); });

    // Pulihkan step jika ada error validasi server
    <?php if ($errors): ?>tampilkan(1);<?php endif; ?>
})();
</script>

<?php include('footer.php'); ?>
