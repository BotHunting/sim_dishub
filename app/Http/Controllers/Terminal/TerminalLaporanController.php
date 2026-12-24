<?php

namespace App\Http\Controllers\Terminal;

use App\Http\Controllers\Controller;
use App\Models\KendaraanKeluar;
use App\Models\Petugas;
use Illuminate\Http\Request;

class TerminalLaporanController extends Controller
{
    private const NAMA_BULAN = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
    ];

    /**
     * Halaman Petugas & Laporan Retribusi Terminal.
     * Port dari modules/terminal/laporan.php
     */
    public function laporan(Request $request)
    {
        $bulan = $request->filled('bulan') && ctype_digit((string) $request->input('bulan'))
            ? (int) $request->input('bulan') : (int) date('m');
        $tahun = $request->filled('tahun') && ctype_digit((string) $request->input('tahun'))
            ? (int) $request->input('tahun') : (int) date('Y');
        $asal_terminal = trim((string) $request->input('asal_terminal', ''));
        $petugas_id = $request->filled('petugas_id') && ctype_digit((string) $request->input('petugas_id'))
            ? (int) $request->input('petugas_id') : 0;

        $petugas = Petugas::orderBy('nama')->get();

        $laporan_rows = KendaraanKeluar::query()
            ->whereMonth('waktu_keberangkatan', $bulan)
            ->whereYear('waktu_keberangkatan', $tahun)
            ->when($asal_terminal !== '', fn ($q) => $q->where('asal_terminal', $asal_terminal))
            ->orderByDesc('waktu_keberangkatan')
            ->get();

        $total_retribusi = $laporan_rows->sum(fn ($r) => (float) $r->retribusi);
        $total_penumpang = $laporan_rows->sum(fn ($r) => (int) $r->jumlah_penumpang_keluar);

        $lokasi_terminal = KendaraanKeluar::where('asal_terminal', '<>', '')
            ->distinct()->orderBy('asal_terminal')->pluck('asal_terminal');

        return view('terminal.laporan', [
            'page_title'     => 'Petugas & Laporan Terminal',
            'activeMenu'     => 'terminal-laporan',
            'breadcrumb'     => 'Petugas & Laporan Terminal',
            'petugas'        => $petugas,
            'bulan'          => $bulan,
            'tahun'          => $tahun,
            'asal_terminal'  => $asal_terminal,
            'petugas_id'     => $petugas_id,
            'laporan_rows'   => $laporan_rows,
            'total_retribusi' => $total_retribusi,
            'total_penumpang' => $total_penumpang,
            'lokasi_terminal' => $lokasi_terminal,
            'nama_bulan'     => self::NAMA_BULAN,
        ]);
    }

    /**
     * Halaman cetak laporan (A4 landscape).
     * Port dari modules/terminal/cetak_laporan.php
     */
    public function cetak(Request $request)
    {
        $validated = $request->validate([
            'bulan'         => 'nullable|integer|min:1|max:12',
            'tahun'         => 'nullable|integer|min:2000|max:2100',
            'asal_terminal' => 'nullable|string|max:255',
            'petugas_id'    => 'nullable|integer|min:0',
        ]);

        $bulan = (int) ($validated['bulan'] ?? date('m'));
        $tahun = (int) ($validated['tahun'] ?? date('Y'));
        $asal_terminal = trim((string) ($validated['asal_terminal'] ?? ''));
        $petugas_id = (int) ($validated['petugas_id'] ?? 0);

        $petugas_data = $petugas_id > 0
            ? Petugas::where('id', $petugas_id)->first(['nama', 'nip', 'jabatan', 'jadwal_kerja'])
            : null;

        $rows = KendaraanKeluar::query()
            ->whereMonth('waktu_keberangkatan', $bulan)
            ->whereYear('waktu_keberangkatan', $tahun)
            ->when($asal_terminal !== '', fn ($q) => $q->where('asal_terminal', $asal_terminal))
            ->orderBy('waktu_keberangkatan')
            ->get();

        return view('terminal.cetak_laporan', [
            'periode'        => self::NAMA_BULAN[$bulan] . ' ' . $tahun,
            'asal_terminal'  => $asal_terminal,
            'petugas_data'   => $petugas_data,
            'rows'           => $rows,
            'total_retribusi' => $rows->sum(fn ($r) => (float) $r->retribusi),
            'total_penumpang' => $rows->sum(fn ($r) => (int) $r->jumlah_penumpang_keluar),
        ]);
    }

    /**
     * Endpoint JSON rekap pendapatan per bulan (tahun berjalan).
     * Port dari modules/terminal/data_pendapatan.php
     */
    public function dataPendapatan()
    {
        $data = KendaraanKeluar::query()
            ->selectRaw("DATE_FORMAT(waktu_keberangkatan, '%m') AS bulan, SUM(retribusi) AS total_retribusi")
            ->whereRaw('DATE_FORMAT(waktu_keberangkatan, \'%Y\') = ?', [date('Y')])
            ->groupByRaw("DATE_FORMAT(waktu_keberangkatan, '%m')")
            ->get()
            ->map(fn ($r) => ['bulan' => $r->bulan, 'total_retribusi' => $r->total_retribusi])
            ->values();

        return response()->json($data);
    }
}
