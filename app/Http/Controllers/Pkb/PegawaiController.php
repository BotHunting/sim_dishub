<?php

namespace App\Http\Controllers\Pkb;

use App\Http\Controllers\Controller;
use App\Models\Pegawai;
use App\Models\PegawaiPkb;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Data Pegawai PKB — port dari modules/pkb/trainers.php,
 * tambah_pegawai.php, edit_pegawai.php, proses.php.
 * Upload foto ke public/assets/img/trainers/ (nama acak,
 * whitelist ekstensi + verifikasi gambar + maks 2MB).
 */
class PegawaiController extends Controller
{
    private const DIR_FOTO = 'assets/img/trainers/';

    /** trainers.php — daftar seluruh pegawai PKB untuk tabel manajemen. */
    public function index()
    {
        $pegawai = PegawaiPkb::orderBy('jabatan')->orderBy('nama')->get();

        return view('pkb.pegawai', [
            'pegawai'    => $pegawai,
            'flash_success' => session('flash_success'),
            'flash_error'   => session('flash_error'),
            'activeMenu' => 'pkb-pegawai',
        ]);
    }

    /** tambah_pegawai.php — form tambah pegawai. */
    public function create()
    {
        return view('pkb.pegawai-form', [
            'mode'          => 'create',
            'pegawai'       => null,
            'daftarPegawai' => $this->daftarPegawai(),
            'activeMenu'    => 'pkb-pegawai',
        ]);
    }

    /** edit_pegawai.php — form edit pegawai. */
    public function edit(Request $request)
    {
        $id = (int) $request->query('id', 0);
        $pegawai = $id > 0 ? PegawaiPkb::find($id) : null;
        if (!$pegawai) {
            return redirect('/pkb/pegawai');
        }
        return view('pkb.pegawai-form', [
            'mode'          => 'edit',
            'pegawai'       => $pegawai,
            'daftarPegawai' => $this->daftarPegawai(),
            'activeMenu'    => 'pkb-pegawai',
        ]);
    }

    /** Daftar pegawai instansi untuk combobox Nama Pegawai (urutan nama). */
    private function daftarPegawai()
    {
        return Pegawai::orderBy('nama')->get(['id', 'nama', 'nip', 'jabatan']);
    }

    /**
     * proses.php — handler terpusat Data Pegawai PKB.
     * ?aksi=simpan  — POST multipart (insert + foto wajib)
     * ?aksi=update  — POST multipart (update + ganti foto opsional)
     * ?aksi=hapus   — GET/POST ?id=N (csrf_token untuk GET)
     */
    public function proses(Request $request)
    {
        $aksi = (string) ($request->input('aksi') ?? $request->query('aksi', ''));

        if ($aksi === 'simpan') {
            return $this->simpan($request);
        }
        if ($aksi === 'update') {
            return $this->update($request);
        }
        if ($aksi === 'hapus') {
            return $this->hapus($request);
        }
        abort(400, 'Aksi tidak valid.');
    }

    private function fields(Request $request): array
    {
        return [
            'nama'      => trim((string) $request->input('nama', '')),
            'jabatan'   => trim((string) $request->input('jabatan', '')),
            'deskripsi' => trim((string) $request->input('deskripsi', '')),
            'twitter'   => trim((string) $request->input('twitter', '')),
            'facebook'  => trim((string) $request->input('facebook', '')),
            'instagram' => trim((string) $request->input('instagram', '')),
            'linkedin'  => trim((string) $request->input('linkedin', '')),
        ];
    }

    /**
     * Input foto kini berupa link gambar (URL http/https), opsional.
     * Return ['status' => 'kosong'|'valid'|'invalid', 'url' => ?string].
     */
    private function fotoDariRequest(Request $request): array
    {
        $url = trim((string) $request->input('foto', ''));
        if ($url === '') {
            return ['status' => 'kosong', 'url' => null];
        }
        if (!preg_match('~^https?://~i', $url) || filter_var($url, FILTER_VALIDATE_URL) === false) {
            return ['status' => 'invalid', 'url' => null];
        }
        return ['status' => 'valid', 'url' => $url];
    }

    /** Hapus file foto lama di disk (hanya file lokal legacy, bukan URL). */
    private function hapusFoto(?string $namaFile): void
    {
        $namaFile = trim((string) $namaFile);
        if ($namaFile === '' || preg_match('~^https?://~i', $namaFile)) {
            return;
        }
        $path = public_path(self::DIR_FOTO . basename($namaFile));
        if (is_file($path)) {
            unlink($path);
        }
    }

    private function simpan(Request $request)
    {
        if (!$request->isMethod('post')) {
            return redirect('/pkb/pegawai');
        }

        $f = $this->fields($request);
        $foto = $this->fotoDariRequest($request);
        if ($foto['status'] === 'invalid') {
            session()->flash('flash_error', 'Link gambar tidak valid. Gunakan URL http:// atau https:// yang benar.');
            return redirect('/pkb/tambah-pegawai');
        }
        $f['foto'] = $foto['url'] ?? '';

        try {
            $id = DB::table('pegawai_pkb')->insertGetId($f);
            AuditService::log('pkb', 'tambah_pegawai', 'pegawai_pkb', $id, "Tambah pegawai PKB: {$f['nama']}");
            session()->flash('flash_success', 'Data pegawai berhasil ditambahkan.');
        } catch (\Throwable $e) {
            report($e);
            session()->flash('flash_error', 'Gagal menyimpan data pegawai.');
        }
        return redirect('/pkb/pegawai');
    }

    private function update(Request $request)
    {
        if (!$request->isMethod('post')) {
            return redirect('/pkb/pegawai');
        }

        $id = (int) $request->input('id', 0);
        if ($id <= 0) {
            return redirect('/pkb/pegawai');
        }

        $f = $this->fields($request);
        $pegawai = PegawaiPkb::find($id);
        if (!$pegawai) {
            return redirect('/pkb/pegawai');
        }

        $fotoInput = $this->fotoDariRequest($request);
        if ($fotoInput['status'] === 'invalid') {
            session()->flash('flash_error', 'Link gambar tidak valid. Gunakan URL http:// atau https:// yang benar.');
            return redirect('/pkb/edit-pegawai?id=' . $id);
        }
        // Kosong = tidak diganti; valid = URL baru menggantikan nilai lama.
        if ($fotoInput['status'] === 'valid') {
            $this->hapusFoto($pegawai->foto);
            $f['foto'] = $fotoInput['url'];
        } else {
            $f['foto'] = (string) $pegawai->foto;
        }

        try {
            DB::table('pegawai_pkb')->where('id', $id)->update($f);
            AuditService::log('pkb', 'edit_pegawai', 'pegawai_pkb', $id, "Edit pegawai PKB: {$f['nama']}");
            session()->flash('flash_success', 'Data pegawai berhasil diperbarui.');
        } catch (\Throwable $e) {
            report($e);
            session()->flash('flash_error', 'Gagal memperbarui data pegawai.');
        }
        return redirect('/pkb/pegawai');
    }

    private function hapus(Request $request)
    {
        $id = (int) $request->input('id', 0);

        // GET memakai csrf_token query (padanan csrf_verify_request)
        if ($request->isMethod('get')) {
            $token = (string) $request->query('csrf_token', '');
            if ($token === '' || !hash_equals((string) csrf_token(), $token)) {
                abort(419, 'Sesi kedaluwarsa atau token tidak valid. Muat ulang halaman.');
            }
        }

        if ($id > 0) {
            $pegawai = PegawaiPkb::find($id);
            try {
                DB::table('pegawai_pkb')->where('id', $id)->delete();
                $this->hapusFoto($pegawai?->foto);
                AuditService::log('pkb', 'hapus_pegawai', 'pegawai_pkb', $id, 'Hapus pegawai PKB');
                session()->flash('flash_success', 'Data pegawai berhasil dihapus.');
            } catch (\Throwable $e) {
                report($e);
                session()->flash('flash_error', 'Gagal menghapus data pegawai.');
            }
        } else {
            session()->flash('flash_error', 'Parameter tidak valid.');
        }
        return redirect('/pkb/pegawai');
    }
}
