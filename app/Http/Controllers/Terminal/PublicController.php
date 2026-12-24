<?php

namespace App\Http\Controllers\Terminal;

use App\Http\Controllers\Controller;
use App\Models\KendaraanKeluar;
use App\Models\KendaraanMasuk;
use App\Models\Petugas;
use App\Models\Terminal;

/**
 * Halaman publik modul Terminal — port dari
 * modules/terminal/index.php, tampil_terminal.php,
 * tampil_kendaraan.php, tampil_petugas.php (tanpa auth guard di file lama).
 */
class PublicController extends Controller
{
    /** index.php — landing page terminal dengan statistik. */
    public function index()
    {
        return view('terminal.index', [
            'total_petugas'   => Petugas::count(),
            'total_terminal'  => Terminal::count(),
            'total_armada'    => KendaraanMasuk::count(),
            'total_berangkat' => KendaraanKeluar::whereDate('waktu_keberangkatan', today())->count(),
        ]);
    }

    /** tampil_terminal.php — daftar terminal (publik). */
    public function tampilTerminal()
    {
        return view('terminal.tampil_terminal', [
            'terminals' => Terminal::orderBy('id')->get(),
        ]);
    }

    /** tampil_kendaraan.php — tabel realtime kendaraan masuk/keluar (publik). */
    public function tampilKendaraan()
    {
        return view('terminal.tampil_kendaraan');
    }

    /** tampil_petugas.php — direktori petugas terminal (publik). */
    public function tampilPetugas()
    {
        return view('terminal.tampil_petugas', [
            'petugas' => Petugas::orderBy('id')->get(),
        ]);
    }
}
