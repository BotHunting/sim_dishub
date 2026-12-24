<?php

namespace App\Http\Controllers\Umum\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pegawai;
use App\Models\Pengelolaan;
use App\Models\Pinjaman;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class InventarisController extends Controller
{
    private const FOTO_DIR = 'uploads/pengelolaan';
    private const FOTO_URL = 'assets/uploads/pengelolaan';

    /** URL kembali yang aman — hanya path lokal, fallback ke default. */
    private function safeReturn(Request $request, string $default): string
    {
        $ret = (string) ($request->query('return') ?? $request->input('return') ?? '');
        if ($ret !== '' && str_starts_with($ret, '/') && ! str_starts_with($ret, '//') && ! str_contains($ret, '..')) {
            return $ret;
        }
        return $default;
    }

    /** Hapus file foto barang di disk public (bila ada). */
    private function hapusFotoDisk(?string $foto): void
    {
        if ($foto === null || $foto === '') {
            return;
        }
        $path = public_path(self::FOTO_URL . '/' . basename($foto));
        if (is_file($path)) {
            @unlink($path);
        }
    }

    /** Simpan file upload foto; kembalikan basename atau null bila gagal. */
    private function simpanFoto(Request $request): ?string
    {
        $file = $request->file('foto');
        if (! $file || ! $file->isValid()) {
            return null;
        }
        $stored = $file->store(self::FOTO_DIR, 'public');
        return $stored ? basename($stored) : null;
    }

    // ── Daftar inventaris (pengelolaan.php) ──────────────────────────────
    public function pengelolaan(Request $request)
    {
        if ($request->query('aksi') === 'hapus') {
            abort_unless(hash_equals(csrf_token(), (string) $request->query('csrf_token')), 419);
            $id = (int) $request->query('id');
            $barang = Pengelolaan::find($id);
            $ok = false;
            if ($barang) {
                $this->hapusFotoDisk($barang->foto);
                $ok = (bool) $barang->delete();
                if ($ok) {
                    AuditService::log('umum', 'hapus', 'pengelolaan', $id, 'Hapus data pengelolaan');
                }
            }
            session()->flash($ok ? 'flash_success' : 'flash_error', $ok
                ? 'Data berhasil dihapus.'
                : 'Gagal menghapus data.');

            return redirect('/umum/admin/pengelolaan');
        }

        $rows = Pengelolaan::orderByDesc('tahun')->paginate(15);

        return view('umum.admin.pengelolaan', [
            'rows'       => $rows,
            'returnUrl'  => $this->safeReturn($request, '/umum/admin/pengelolaan'),
            'isStaff'    => auth()->user()->rules === 'Staff',
            'activeMenu' => 'tu-inventaris',
            'pageTitle'  => 'Inventaris & Peminjaman',
        ]);
    }

    // ── Tambah barang (tambah_barang.php) ────────────────────────────────
    public function tambahBarang(Request $request)
    {
        $returnUrl = $this->safeReturn($request, '/umum/admin/pengelolaan');
        $old = $request->only(['nomor_inventaris', 'nama_barang', 'jumlah', 'kondisi', 'tahun']);
        $error = '';

        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'nomor_inventaris' => 'required|string|max:255',
                'nama_barang'      => 'required|string|max:255',
                'jumlah'           => 'required|integer|min:0',
                'kondisi'          => 'required|in:Baik,Rusak,Rusak Berat',
                'tahun'            => 'required|integer|min:1|max:9999',
                'foto'             => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:5120',
            ], [
                'required' => 'Semua kolom wajib harus diisi dengan benar.',
            ]);

            if ($validator->fails()) {
                $error = $validator->errors()->first();
            } else {
                $fotoName = null;
                if ($request->hasFile('foto')) {
                    $fotoName = $this->simpanFoto($request);
                    if ($request->file('foto')->isValid() && $fotoName === null) {
                        $error = 'File harus berupa gambar (jpg, jpeg, png, gif, webp) maksimal 5MB.';
                    }
                }

                if ($error === '') {
                    $barang = new Pengelolaan;
                    $barang->forceFill([
                        'nomor_inventaris' => trim((string) $request->input('nomor_inventaris')),
                        'nama_barang'      => trim((string) $request->input('nama_barang')),
                        'jumlah'           => (int) $request->input('jumlah'),
                        'kondisi'          => $request->input('kondisi'),
                        'tahun'            => (int) $request->input('tahun'),
                        'foto'             => $fotoName,
                    ])->save();

                    AuditService::log('umum', 'tambah', 'pengelolaan', $barang->id, 'Tambah barang inventaris');
                    session()->flash('flash_success', 'Barang berhasil ditambahkan.');

                    return redirect('/umum/admin/pengelolaan');
                }
            }
            $old = $request->only(array_keys($old));
        }

        return view('umum.admin.tambah_barang', [
            'error'      => $error,
            'old'        => $old,
            'returnUrl'  => $returnUrl,
            'activeMenu' => 'tu-inventaris',
            'pageTitle'  => 'Tambah Barang',
        ]);
    }

    // ── Edit barang (edit_barang.php) ────────────────────────────────────
    public function editBarang(Request $request)
    {
        $id = (int) ($request->query('id') ?? $request->input('id') ?? 0);
        $barang = Pengelolaan::find($id);
        if (! $barang) {
            return redirect('/umum/admin/pengelolaan');
        }

        $returnUrl = $this->safeReturn($request, '/umum/admin/pengelolaan');
        $error = '';

        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'nomor_inventaris' => 'required|string|max:255',
                'nama_barang'      => 'required|string|max:255',
                'jumlah'           => 'required|integer|min:0',
                'kondisi'          => 'required|in:Baik,Rusak,Rusak Berat',
                'tahun'            => 'required|integer|min:1|max:9999',
                'foto'             => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:5120',
            ], [
                'required' => 'Semua kolom wajib harus diisi dengan benar.',
            ]);

            if ($validator->fails()) {
                $error = $validator->errors()->first();
            } else {
                $fotoBaru = null;
                $adaUpload = $request->hasFile('foto') && $request->file('foto')->getClientOriginalName() !== '';
                if ($adaUpload) {
                    $fotoBaru = $this->simpanFoto($request);
                    if ($request->file('foto')->isValid() && $fotoBaru === null) {
                        $error = 'File harus berupa gambar (jpg, jpeg, png, gif, webp) maksimal 5MB.';
                    }
                }

                if ($error === '') {
                    if ($fotoBaru !== null) {
                        $this->hapusFotoDisk($barang->foto);
                        $barang->foto = $fotoBaru;
                    }
                    $barang->forceFill([
                        'nomor_inventaris' => trim((string) $request->input('nomor_inventaris')),
                        'nama_barang'      => trim((string) $request->input('nama_barang')),
                        'jumlah'           => (int) $request->input('jumlah'),
                        'kondisi'          => $request->input('kondisi'),
                        'tahun'            => (int) $request->input('tahun'),
                    ]);
                    $barang->save();

                    AuditService::log('umum', 'edit', 'pengelolaan', $id, 'Edit barang inventaris');
                    session()->flash('flash_success', 'Barang berhasil diperbarui.');

                    return redirect('/umum/admin/pengelolaan');
                }
            }
        }

        return view('umum.admin.edit_barang', [
            'barang'     => $barang,
            'error'      => $error,
            'returnUrl'  => $returnUrl,
            'fotoUrl'    => $barang->foto ? asset(self::FOTO_URL . '/' . basename($barang->foto)) : null,
            'activeMenu' => 'tu-inventaris',
            'pageTitle'  => 'Edit Barang',
        ]);
    }

    // ── Form pinjam barang (pinjam_barang.php) ───────────────────────────
    public function pinjamBarang(Request $request)
    {
        $returnUrl = $this->safeReturn($request, '/umum/admin/peminjaman');

        if ($request->isMethod('post')) {
            $data = $request->validate([
                'id_barang'  => 'required|integer|min:1',
                'id_pegawai' => 'required|integer|min:1',
            ]);

            $pinjaman = new Pinjaman;
            $pinjaman->forceFill([
                'id_barang'  => (int) $data['id_barang'],
                'id_pegawai' => (int) $data['id_pegawai'],
                'status'     => 'Belum Dikembalikan',
            ])->save();

            AuditService::log('umum', 'pinjam', 'pinjaman', $pinjaman->id,
                "Pinjam barang #{$data['id_barang']} oleh pegawai #{$data['id_pegawai']}");
            session()->flash('flash_success', 'Peminjaman barang berhasil disimpan.');

            return redirect($returnUrl);
        }

        return view('umum.admin.pinjam_barang', [
            'barangList'  => Pengelolaan::orderBy('nama_barang')->get(['id', 'nama_barang', 'nomor_inventaris']),
            'pegawaiList' => Pegawai::orderBy('nama')->get(['id', 'nama']),
            'prefill'     => (int) $request->query('id', 0),
            'returnUrl'   => $returnUrl,
            'activeMenu'  => 'tu-inventaris',
            'pageTitle'   => 'Pinjam Barang',
        ]);
    }

    // ── Daftar peminjaman (peminjaman.php) ───────────────────────────────
    public function peminjaman(Request $request)
    {
        $returnUrl = $this->safeReturn($request, '/umum/admin/pengelolaan');

        if ($request->query('aksi') === 'kembalikan') {
            abort_unless(hash_equals(csrf_token(), (string) $request->query('csrf_token')), 419);
            $id = (int) $request->query('id');
            $pinjaman = Pinjaman::find($id);
            $ok = false;
            if ($pinjaman) {
                $pinjaman->forceFill([
                    'waktu_kembali' => now(),
                    'status'        => 'Sudah Dikembalikan',
                ])->save();
                $ok = true;
                AuditService::log('umum', 'kembalikan', 'pinjaman', $id, 'Pengembalian barang pinjaman');
            }
            session()->flash($ok ? 'flash_success' : 'flash_error', $ok
                ? 'Barang berhasil ditandai sudah dikembalikan.'
                : 'Gagal mengembalikan barang.');

            return redirect($returnUrl);
        }

        $mode   = $request->query('status') === 'riwayat' ? 'riwayat' : 'aktif';
        $status = $mode === 'riwayat' ? 'Sudah Dikembalikan' : 'Belum Dikembalikan';

        $rows = Pinjaman::query()
            ->join('pengelolaan', 'pinjaman.id_barang', '=', 'pengelolaan.id')
            ->join('pegawai', 'pinjaman.id_pegawai', '=', 'pegawai.id')
            ->where('pinjaman.status', $status)
            ->orderByDesc('pinjaman.waktu_pinjam')
            ->select([
                'pinjaman.id',
                'pengelolaan.nama_barang',
                'pegawai.nama as nama_pegawai',
                'pinjaman.waktu_pinjam',
                'pinjaman.waktu_kembali',
                'pinjaman.status',
            ])
            ->paginate(15)
            ->appends($request->query());

        $statAktif = Pinjaman::where('status', 'Belum Dikembalikan')->count();

        return view('umum.admin.peminjaman', [
            'rows'       => $rows,
            'mode'       => $mode,
            'statAktif'  => $statAktif,
            'returnUrl'  => $returnUrl,
            'isStaff'    => auth()->user()->rules === 'Staff',
            'activeMenu' => 'tu-inventaris',
            'pageTitle'  => 'Peminjaman Barang',
        ]);
    }

    // ── Riwayat peminjaman (riwayat_pinjam.php) ──────────────────────────
    public function riwayatPinjam(Request $request)
    {
        $rows = Pinjaman::query()
            ->join('pengelolaan', 'pinjaman.id_barang', '=', 'pengelolaan.id')
            ->join('pegawai', 'pinjaman.id_pegawai', '=', 'pegawai.id')
            ->where('pinjaman.status', 'Sudah Dikembalikan')
            ->orderByDesc('pinjaman.waktu_kembali')
            ->select([
                'pinjaman.id',
                'pengelolaan.nama_barang',
                'pegawai.nama as nama_pegawai',
                'pinjaman.waktu_pinjam',
                'pinjaman.waktu_kembali',
                'pinjaman.status',
            ])
            ->paginate(15)
            ->appends($request->query());

        return view('umum.admin.riwayat_pinjam', [
            'rows'       => $rows,
            'activeMenu' => 'tu-inventaris',
            'pageTitle'  => 'Riwayat Peminjaman',
        ]);
    }
}
