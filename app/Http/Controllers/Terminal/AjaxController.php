<?php

namespace App\Http\Controllers\Terminal;

use App\Http\Controllers\Controller;
use App\Models\KendaraanKeluar;
use App\Models\KendaraanMasuk;
use App\Models\Pegawai;
use Illuminate\Http\Request;

/**
 * Endpoint AJAX modul Terminal — port dari modules/terminal/get_*.php.
 * Fragment HTML dikembalikan apa adanya (bukan JSON) sesuai perilaku lama.
 */
class AjaxController extends Controller
{
    /** get_asal_terminal.php — plain text asal terminal (auth). */
    public function asalTerminal(Request $request)
    {
        $nomor = (string) $request->query('nomor_kendaraan', '');
        if ($nomor === '') {
            return response('');
        }

        // Data terakhir sesuai nomor kendaraan
        $asal = KendaraanMasuk::where('nomor_kendaraan', $nomor)
            ->orderByDesc('waktu_kedatangan')
            ->value('asal_terminal');

        return response((string) $asal);
    }

    /** get_trayek.php — plain text trayek (auth). */
    public function trayek(Request $request)
    {
        $nomor = (string) $request->query('nomor_kendaraan', '');
        if ($nomor === '') {
            return response('');
        }

        $trayek = KendaraanMasuk::where('nomor_kendaraan', $nomor)
            ->orderByDesc('waktu_kedatangan')
            ->value('trayek');

        return response($trayek !== null ? (string) $trayek : '');
    }

    /** get_waktu_kedatangan.php — plain text waktu kedatangan (auth). */
    public function waktuKedatangan(Request $request)
    {
        $nomor = (string) $request->query('nomor_kendaraan', '');
        if ($nomor === '') {
            return response('Nomor kendaraan tidak ditemukan');
        }

        $waktu = KendaraanMasuk::where('nomor_kendaraan', $nomor)
            ->orderByDesc('waktu_kedatangan')
            ->value('waktu_kedatangan');

        return response($waktu ? (string) $waktu : 'Data waktu kedatangan tidak ditemukan');
    }

    /** get_penumpang_masuk.php — plain text jumlah penumpang masuk (auth). */
    public function penumpangMasuk(Request $request)
    {
        $nomor = (string) $request->query('nomor_kendaraan', '');
        if ($nomor === '') {
            return response('Nomor kendaraan tidak ditemukan');
        }

        $jumlah = KendaraanMasuk::where('nomor_kendaraan', $nomor)
            ->orderByDesc('waktu_kedatangan')
            ->value('jumlah_penumpang_masuk');

        return response($jumlah !== null ? (string) $jumlah : 'Data jumlah penumpang masuk tidak ditemukan');
    }

    /** get_pegawai.php — JSON {nip, jabatan} (auth, POST). */
    public function pegawai(Request $request)
    {
        $id = (int) $request->input('id', 0);
        if ($id <= 0) {
            return response()->json(['error' => 'Data pegawai tidak ditemukan.']);
        }

        $row = Pegawai::where('id', $id)->first(['nip', 'jabatan']);
        if (!$row) {
            return response()->json(['error' => 'Data pegawai tidak ditemukan.']);
        }

        return response()->json(['nip' => $row->nip, 'jabatan' => $row->jabatan]);
    }

    /** get_kendaraan_masuk.php — fragment <tr> 5 data terakhir (publik). */
    public function kendaraanMasuk()
    {
        $rows = KendaraanMasuk::orderByDesc('waktu_kedatangan')->limit(5)->get();

        return response()->view('terminal.partials.rows_masuk', ['rows' => $rows]);
    }

    /** get_kendaraan_keluar.php — fragment <tr> 5 data terakhir (publik). */
    public function kendaraanKeluar()
    {
        $rows = KendaraanKeluar::orderByDesc('waktu_keberangkatan')->limit(5)->get();

        return response()->view('terminal.partials.rows_keluar', ['rows' => $rows]);
    }
}
