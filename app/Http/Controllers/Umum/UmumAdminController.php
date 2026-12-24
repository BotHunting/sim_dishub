<?php

namespace App\Http\Controllers\Umum;

use App\Http\Controllers\Controller;
use App\Models\Bidang;
use App\Models\Disposisi;
use App\Models\Jabatan;
use App\Models\Laporan;
use App\Models\Pengawasan;
use App\Models\Pengelolaan;
use App\Models\Seksi;
use App\Models\Suratmenyurat;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Halaman admin Tata Usaha (umum) — padanan file lama modules/umum/
 * yang memakai sim_require_login(). Read-only listing.
 */
class UmumAdminController extends Controller
{
    /** disposisi.php — daftar disposisi berstatus Approved. */
    public function disposisi(): View
    {
        $disposisi = Disposisi::where('status', 'Approved')->orderByDesc('tanggal')->get();

        return view('umum.disposisi', compact('disposisi'));
    }

    /** jabatan.php — struktur jabatan dikelompokkan per bidang → seksi. */
    public function jabatan(): View
    {
        $bidangList = Bidang::all();
        $seksiList = Seksi::all();

        // Jumlah pegawai dihitung live dari tabel pegawai (bukan kolom
        // jumlah_pegawai), sesuai query lama.
        $jabatanRows = Jabatan::query()
            ->select('jabatan.*')
            ->selectRaw('(SELECT COUNT(*) FROM pegawai WHERE pegawai.jabatan = jabatan.nama_jabatan) AS jumlah_pegawai')
            ->get();

        $jabatanPerBidang = [];
        foreach ($bidangList as $bidang) {
            $perSeksi = [];
            foreach ($seksiList->where('bidang', $bidang->nama_bidang) as $seksi) {
                $perSeksi[$seksi->nama_seksi] = $jabatanRows
                    ->where('bidang', $bidang->nama_bidang)
                    ->where('seksi', $seksi->nama_seksi)
                    ->values();
            }
            $jabatanPerBidang[$bidang->nama_bidang] = $perSeksi;
        }

        return view('umum.jabatan', compact('jabatanPerBidang'));
    }

    /** laporan.php — daftar laporan berstatus Approved. */
    public function laporan(): View
    {
        $laporan = Laporan::where('status', 'Approved')->get();

        return view('umum.laporan', compact('laporan'));
    }

    /** pengawasan.php — daftar SPT/pengawasan berstatus Approved. */
    public function pengawasan(): View
    {
        $pengawasan = Pengawasan::where('status', 'Approved')->orderByDesc('tanggal')->get();

        return view('umum.pengawasan', compact('pengawasan'));
    }

    /** pengelolaan.php — daftar inventaris kantor. */
    public function pengelolaan(): View
    {
        $pengelolaan = Pengelolaan::all();

        return view('umum.pengelolaan', compact('pengelolaan'));
    }

    /** sdm.php — rekap jumlah pegawai per jabatan/seksi/bidang + grafik. */
    public function sdm(): View
    {
        $data = [];
        $sortBy = null;

        $allowedSort = ['nama_jabatan', 'seksi', 'bidang'];
        $requestSort = request('sort');
        if (is_string($requestSort) && in_array($requestSort, $allowedSort, true)) {
            $sortBy = $requestSort;
            $data = DB::table('jabatan')
                ->select($sortBy)
                ->selectRaw('SUM(jumlah_pegawai) AS total')
                ->groupBy($sortBy)
                ->pluck('total', $sortBy)
                ->all();
        }

        return view('umum.sdm', compact('data', 'sortBy'));
    }

    /** surat_menyurat.php — daftar surat berstatus Sent. */
    public function suratMenyurat(): View
    {
        $suratMenyurat = Suratmenyurat::where('status', 'Sent')->orderByDesc('tanggal')->get();

        return view('umum.surat_menyurat', compact('suratMenyurat'));
    }
}
