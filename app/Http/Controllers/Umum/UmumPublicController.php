<?php

namespace App\Http\Controllers\Umum;

use App\Http\Controllers\Controller;
use App\Models\Jabatan;
use App\Models\Pegawai;
use App\Models\Pelayananumum;
use App\Models\Pengawasan;
use App\Models\Pengelolaan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Halaman publik modul Tata Usaha (umum) — padanan file-file lama di
 * modules/umum/ yang TIDAK memakai sim_require_login().
 */
class UmumPublicController extends Controller
{
    /** index.php — halaman depan Tata Usaha + statistik ringkas. */
    public function index(): View
    {
        return view('umum.index', [
            'total_pegawai'            => Pegawai::count(),
            'total_pelayanan'          => Pelayananumum::count(),
            'total_pelayanan_approved' => Pelayananumum::where('status', 'Approved')->count(),
            'jumlah_inventaris'        => Pengelolaan::count(),
        ]);
    }

    /** pelayanan.php — daftar pelayanan masyarakat (publik). */
    public function pelayanan(): View
    {
        $pelayanan = Pelayananumum::orderByDesc('tanggal')->get();

        return view('umum.pelayanan', compact('pelayanan'));
    }

    /** tambah_pelayanan.php (GET) — form pengajuan pelayanan + CAPTCHA sederhana. */
    public function tambahPelayanan(Request $request): View
    {
        return view('umum.tambah_pelayanan', [
            'captcha'   => $this->newCaptcha($request),
            'returnUrl' => $this->safeReturnUrl($request->query('return')),
        ]);
    }

    /** tambah_pelayanan.php (POST) — simpan pengajuan dengan status Pending. */
    public function storePelayanan(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_layanan'      => 'required|string|max:255',
            'deskripsi'         => 'nullable|string',
            'pemohon'           => 'required|string|max:255',
            'file_google_drive' => 'required|url|max:255',
            'captcha'           => 'required',
        ], [
            'nama_layanan.required'      => 'Perihal wajib diisi.',
            'pemohon.required'           => 'Nama pemohon wajib diisi.',
            'file_google_drive.required' => 'Link Google Drive wajib diisi.',
            'file_google_drive.url'      => 'Link Google Drive harus berupa URL valid.',
        ]);

        // CAPTCHA sederhana (penjumlahan 2 angka) — jawaban disimpan di session.
        $expected = $request->session()->pull('umum_captcha_answer');
        if ($expected === null || trim((string) $validated['captcha']) !== (string) $expected) {
            return back()
                ->withInput($request->except('captcha'))
                ->withErrors(['captcha' => 'Jawaban Salah!!']);
        }

        // Link wajib mengarah ke Google Drive (sesuai logika lama).
        if (! str_contains($validated['file_google_drive'], 'drive.google.com')) {
            return back()
                ->withInput($request->except('captcha'))
                ->withErrors(['file_google_drive' => 'Link Google Drive tidak valid.']);
        }

        DB::table('pelayananumum')->insert([
            'tanggal'           => now(),
            'nama_layanan'      => $validated['nama_layanan'],
            'deskripsi'         => $validated['deskripsi'] ?? null,
            'pemohon'           => $validated['pemohon'],
            'file_google_drive' => $validated['file_google_drive'],
            'status'            => 'Pending',
        ]);

        return redirect()->route('umum.pelayanan')->with('success', 'Pengajuan pelayanan berhasil dikirim.');
    }

    /** transparansi.php — rekap data terbuka (read-only, tanpa login). */
    public function transparansi(): View
    {
        $pegawaiPerBidang = DB::table('pegawai')
            ->select('bidang', DB::raw('COUNT(*) AS total'))
            ->groupBy('bidang')
            ->orderBy('bidang')
            ->get();

        $strukturJabatan = Jabatan::orderBy('bidang')->orderBy('seksi')->orderBy('nama_jabatan')->get();

        $daftarBidang = $strukturJabatan->pluck('bidang')
            ->filter()->unique()->sort()->values();

        $inventaris = Pengelolaan::orderByDesc('tahun')->orderBy('nama_barang')->get();

        $statPelayanan = ['total' => 0, 'pending' => 0, 'approved' => 0, 'rejected' => 0];
        foreach (DB::table('pelayananumum')->select('status', DB::raw('COUNT(*) AS total'))->groupBy('status')->get() as $r) {
            $key = strtolower((string) $r->status);
            if (isset($statPelayanan[$key])) {
                $statPelayanan[$key] = (int) $r->total;
            }
            $statPelayanan['total'] += (int) $r->total;
        }

        $statPengawasan = ['total' => 0, 'approved' => 0];
        foreach (DB::table('pengawasan')->select('status', DB::raw('COUNT(*) AS total'))->groupBy('status')->get() as $r) {
            $statPengawasan['total'] += (int) $r->total;
            if (strtolower((string) $r->status) === 'approved') {
                $statPengawasan['approved'] += (int) $r->total;
            }
        }

        // Daftar berkas anjab lokal yang benar-benar tersedia di disk.
        $anjabFiles = $this->availableAnjabFiles();

        return view('umum.transparansi', [
            'pegawai_per_bidang'  => $pegawaiPerBidang,
            'struktur_jabatan'    => $strukturJabatan,
            'daftar_bidang'       => $daftarBidang,
            'inventaris'          => $inventaris,
            'stat_pelayanan'      => $statPelayanan,
            'stat_pengawasan'     => $statPengawasan,
            'total_pegawai'       => $pegawaiPerBidang->sum('total'),
            'total_inventaris'    => $inventaris->count(),
            'anjab_files'         => $anjabFiles,
        ]);
    }

    /** CAPTCHA penjumlahan sederhana — jawaban disimpan di session. */
    private function newCaptcha(Request $request): string
    {
        $a = random_int(1, 9);
        $b = random_int(1, 9);
        $request->session()->put('umum_captcha_answer', $a + $b);

        return "{$a} + {$b} = ?";
    }

    /** URL kembali yang aman: hanya path internal, fallback ke /umum/pelayanan. */
    private function safeReturnUrl(?string $return): string
    {
        $return = (string) $return;
        if ($return !== '' && str_starts_with($return, '/') && ! str_starts_with($return, '//')) {
            return $return;
        }

        return '/umum/pelayanan';
    }

    /** @return array<int, string> basename berkas di folder templates/anjab/ */
    private function availableAnjabFiles(): array
    {
        $dirs = [];
        $base = UmumFileController::templatesBase();
        if ($base !== null) {
            $dirs[] = $base . DIRECTORY_SEPARATOR . 'anjab';
        }
        // Upload baru via Umum\Admin\FileController (disk public).
        $dirs[] = storage_path('app/public/uploads/anjab');

        $files = [];
        foreach ($dirs as $dir) {
            foreach (glob($dir . DIRECTORY_SEPARATOR . '*') ?: [] as $path) {
                if (is_file($path)) {
                    $files[] = basename($path);
                }
            }
        }

        return array_values(array_unique($files));
    }
}
