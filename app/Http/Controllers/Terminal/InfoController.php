<?php

namespace App\Http\Controllers\Terminal;

use App\Http\Controllers\Controller;
use App\Models\KendaraanKeluar;
use App\Models\KendaraanMasuk;
use App\Models\Petugas;
use App\Models\Terminal;
use Illuminate\Http\Request;

/**
 * Port dari modules/terminal/info_terminal.php — dashboard Data Terminal &
 * Armada dengan 3 tab (terminal, armada masuk, armada keluar).
 */
class InfoController extends Controller
{
    public function index(Request $request)
    {
        $stat = [
            'terminal' => Terminal::count(),
            'masuk'    => KendaraanMasuk::count(),
            'keluar'   => KendaraanKeluar::count(),
            'petugas'  => Petugas::count(),
        ];

        $daftarTerminal = Terminal::orderBy('lokasi')->get();
        $armadaMasuk    = KendaraanMasuk::orderByDesc('waktu_kedatangan')->limit(200)->get();
        $armadaKeluar   = KendaraanKeluar::orderByDesc('waktu_keberangkatan')->limit(200)->get();

        $lokasiTerminal = $daftarTerminal->pluck('lokasi')
            ->filter()->unique()->sort()->values()->all();

        return view('terminal.info', [
            'stat'           => $stat,
            'daftar_terminal' => $daftarTerminal,
            'armada_masuk'   => $armadaMasuk,
            'armada_keluar'  => $armadaKeluar,
            'lokasi_terminal' => $lokasiTerminal,
            'return_url'     => \App\Services\TerminalService::safeReturnUrl(
                $request->query('return'), '/terminal/info-terminal'
            ),
        ]);
    }
}
