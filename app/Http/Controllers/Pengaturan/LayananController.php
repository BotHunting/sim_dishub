<?php

namespace App\Http\Controllers\Pengaturan;

use App\Http\Controllers\Controller;
use App\Models\PelayananKantor;
use App\Models\TestimoniHome;
use App\Models\TestimoniPegawai;
use App\Models\TestimoniPelayanan;
use App\Models\TestimoniSistem;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

/**
 * Port dari proses.php + testi_*.php + setting_pelayanan*.php +
 * edit_testimoni*.php + edit_pelayanan.php + hapus_*.php.
 *
 * Satu slug URL mewakili satu jenis konten (sesuai $CFG di proses.php lama):
 *   testimoni-home → testimoni_home      (foto → assets/img/testihome)
 *   testimoni-sistem → testimoni_sistem  (foto → assets/img/testimonials)
 *   testimoni-pegawai → testimoni_pegawai (foto → assets/img/team)
 *   pelayanan → testimoni_pelayanan      (foto → assets/img/trainers,
 *                                        gambar → assets/img/pelayanan)
 *   pelayanan-kantor → pelayanan_kantor  (foto → assets/img/servis)
 */
class LayananController extends Controller
{
    /** Konfigurasi per slug — selaras $CFG proses.php lama. */
    private const JENIS = [
        'testimoni-home' => [
            'jenis' => 'home', 'model' => TestimoniHome::class,
            'judul' => 'Testimoni Home', 'icon' => 'bi-chat-square-quote', 'warna' => 'primary',
            'kosong' => 'Belum ada testimoni.',
            'fields' => ['nama', 'jabatan', 'keterangan'],
            'upload' => ['foto' => 'testihome'],
        ],
        'testimoni-sistem' => [
            'jenis' => 'sistem', 'model' => TestimoniSistem::class,
            'judul' => 'Testimoni Sistem', 'icon' => 'bi-emoji-smile', 'warna' => 'success',
            'kosong' => 'Tidak ada testimoni yang tersedia.',
            'fields' => ['nama', 'jabatan', 'keterangan'],
            'upload' => ['foto' => 'testimonials'],
        ],
        'testimoni-pegawai' => [
            'jenis' => 'pegawai', 'model' => TestimoniPegawai::class,
            'judul' => 'Testimoni Pegawai', 'icon' => 'bi-person-badge', 'warna' => 'warning',
            'kosong' => 'Belum ada testimoni.',
            'fields' => ['nama', 'jabatan', 'keterangan'],
            'upload' => ['foto' => 'team'],
        ],
        'pelayanan' => [
            'jenis' => 'pelayanan', 'model' => TestimoniPelayanan::class,
            'judul' => 'Menu Pelayanan', 'icon' => 'bi-briefcase', 'warna' => 'info',
            'kosong' => 'Data tidak ditemukan.',
            'fields' => ['sebutan', 'harga', 'nama', 'keterangan', 'pejabat'],
            'upload' => ['foto' => 'trainers', 'gambar' => 'pelayanan'],
        ],
        'pelayanan-kantor' => [
            'jenis' => 'kantor', 'model' => PelayananKantor::class,
            'judul' => 'Waktu & Hari Pelayanan Kantor', 'icon' => 'bi-clock-history', 'warna' => 'secondary',
            'kosong' => 'Data tidak ditemukan.',
            'fields' => ['nama', 'jadwal', 'keterangan'],
            'upload' => ['foto' => 'servis'],
        ],
    ];

    /** /pengaturan/layanan — menu pilih jenis konten. */
    public function menu()
    {
        $menu = [];
        foreach (self::JENIS as $slug => $cfg) {
            $menu[] = [
                'slug'  => $slug,
                'judul' => $cfg['judul'],
                'desc'  => $this->deskripsi($slug),
                'icon'  => $cfg['icon'],
                'warna' => $cfg['warna'],
            ];
        }

        return view('pengaturan.layanan-menu', [
            'menu'       => $menu,
            'activeMenu' => 'sistem-layanan',
        ]);
    }

    /** Halaman daftar + tambah (testi_*.php / setting_pelayanan*.php). */
    public function index(string $jenis)
    {
        $cfg = $this->cfg($jenis);
        $items = $cfg['model']::orderByDesc('id')->get();

        return view('pengaturan.layanan-index', [
            'cfg'        => $cfg,
            'slug'       => $jenis,
            'items'      => $items,
            'activeMenu' => 'sistem-layanan',
        ]);
    }

    /** Halaman edit (edit_testimoni*.php / edit_pelayanan.php). */
    public function edit(string $jenis, int $id)
    {
        $cfg = $this->cfg($jenis);
        $row = $cfg['model']::find($id);
        abort_if($row === null, 404);

        return view('pengaturan.layanan-edit', [
            'cfg'        => $cfg,
            'slug'       => $jenis,
            'row'        => $row,
            'activeMenu' => 'sistem-layanan',
        ]);
    }

    /** proses.php?aksi=simpan — insert + upload opsional. */
    public function store(Request $request, string $jenis)
    {
        $cfg = $this->cfg($jenis);

        $data = $this->validated($request, $cfg, required: true);
        $uploads = $this->simpanUploads($request, $cfg);

        $record = $cfg['model']::forceCreate(array_merge($data, $uploads));

        AuditService::log('pengaturan', 'tambah_konten', $this->tableName($cfg), $record->id,
            "Tambah konten {$cfg['jenis']}: " . ($data['nama'] ?? $data['sebutan'] ?? ''));

        return redirect()->route('pengaturan.layanan.index', $jenis)
            ->with('success', 'Data berhasil disimpan.');
    }

    /** proses.php?aksi=update — update + ganti upload, hapus file lama. */
    public function update(Request $request, string $jenis, int $id)
    {
        $cfg = $this->cfg($jenis);
        $row = $cfg['model']::findOrFail($id);

        $data = $this->validated($request, $cfg, required: false);
        $uploads = $this->simpanUploads($request, $cfg);

        // File baru ada → hapus file lama di disk, pakai nama baru
        foreach ($uploads as $field => $namaBaru) {
            $dir = $cfg['upload'][$field];
            $this->hapusFile($row->{$field}, $dir);
        }

        $row->forceFill(array_merge($data, $uploads))->save();

        AuditService::log('pengaturan', 'edit_konten', $this->tableName($cfg), $id,
            "Edit konten {$cfg['jenis']} #{$id}");

        return redirect()->route('pengaturan.layanan.index', $jenis)
            ->with('success', 'Data berhasil diperbarui.');
    }

    /** proses.php?aksi=hapus — hapus record + file lampiran. */
    public function destroy(string $jenis, int $id)
    {
        $cfg = $this->cfg($jenis);
        $row = $cfg['model']::findOrFail($id);

        foreach ($cfg['upload'] as $field => $dir) {
            $this->hapusFile($row->{$field}, $dir);
        }

        $row->delete();

        AuditService::log('pengaturan', 'hapus_konten', $this->tableName($cfg), $id,
            "Hapus konten {$cfg['jenis']} #{$id}");

        return redirect()->route('pengaturan.layanan.index', $jenis)
            ->with('success', 'Data berhasil dihapus.');
    }

    // ── Internal ──────────────────────────────────────────

    private function cfg(string $jenis): array
    {
        abort_unless(isset(self::JENIS[$jenis]), 404);
        return self::JENIS[$jenis];
    }

    private function deskripsi(string $slug): string
    {
        return [
            'testimoni-home'     => 'Testimoni yang tampil di halaman utama',
            'testimoni-sistem'   => 'Testimoni kepuasan pengguna sistem',
            'testimoni-pegawai'  => 'Testimoni kinerja pegawai',
            'pelayanan'          => 'Kelola testimoni & harga layanan Dishub',
            'pelayanan-kantor'   => 'Atur jam & hari pelayanan kantor',
        ][$slug] ?? '';
    }

    /**
     * Validasi input — padanan csrf_verify + trim POST lama.
     * File upload divalidasi terpisah (nullable/kecuali store).
     */
    private function validated(Request $request, array $cfg, bool $required): array
    {
        $rules = [];
        foreach ($cfg['fields'] as $f) {
            $rules[$f] = match ($f) {
                'harga' => ['required', 'integer', 'min:0'],
                'keterangan' => ['required', 'string'],
                default => ['required', 'string', 'max:255'],
            };
        }

        // Upload: wajib saat simpan (sesuai atribut required di form lama),
        // opsional saat update (form lama: "Kosongkan bila tidak ingin mengganti").
        foreach ($cfg['upload'] as $field => $dir) {
            $rules[$field] = array_merge(
                $required ? ['required'] : ['nullable'],
                ['image', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120']
            );
        }

        $validator = Validator::make($request->all(), $rules);
        $validator->validate();

        $data = [];
        foreach ($cfg['fields'] as $f) {
            $data[$f] = trim((string) $request->input($f));
        }
        if (isset($data['harga'])) {
            $data['harga'] = (int) $data['harga'];
        }
        return $data;
    }

    /**
     * Simpan file upload ke public/assets/img/<dir>/ dengan nama acak
     * (padanan sim_save_upload). Return nama file per field, atau redirect
     * error bila ada file yang gagal disimpan.
     */
    private function simpanUploads(Request $request, array $cfg): array
    {
        $hasil = [];
        foreach ($cfg['upload'] as $field => $dir) {
            $file = $request->file($field);
            if (!$file || !$file->isValid()) {
                continue;
            }
            $nama = bin2hex(random_bytes(8)) . '.' . strtolower($file->extension() ?: $file->getClientOriginalExtension());
            $tujuan = public_path('assets/img/' . $dir);
            if (!is_dir($tujuan)) {
                mkdir($tujuan, 0755, true);
            }
            $file->move($tujuan, $nama);
            $hasil[$field] = $nama;
        }
        return $hasil;
    }

    /** Hapus file lama di disk (hanya basename — anti path traversal). */
    private function hapusFile(?string $namaFile, string $dir): void
    {
        if (empty($namaFile)) {
            return;
        }
        $path = public_path('assets/img/' . $dir . '/' . basename($namaFile));
        if (is_file($path)) {
            unlink($path);
        }
    }

    /** Nama tabel untuk audit log — dari model. */
    private function tableName(array $cfg): string
    {
        return (new $cfg['model'])->getTable();
    }
}
