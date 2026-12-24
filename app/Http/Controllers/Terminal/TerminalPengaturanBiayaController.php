<?php

namespace App\Http\Controllers\Terminal;

use App\Http\Controllers\Controller;
use App\Models\TarifTerminal;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class TerminalPengaturanBiayaController extends Controller
{
    private const JENIS_DEFAULT = [
        'Angkutan Kota / Trayek (Mikrolet)' => [2000, 2000, 5000, 'Angkutan umum dalam kota'],
        'Bus Sedang'                        => [5000, 5000, 15000, 'Bus pariwisata / antar kabupaten'],
        'Bus Besar / AKAP'                  => [10000, 10000, 30000, 'Bus antar kota antar provinsi'],
        'Pick Up / Angkutan Barang'         => [3000, 3000, 10000, 'Angkutan barang & pick up'],
        'Kendaraan Umum Lainnya'            => [2000, 2000, 5000, 'Lainnya'],
    ];

    /**
     * Halaman Pengaturan Biaya Retribusi.
     * Port dari modules/terminal/pengaturan_biaya.php
     */
    public function index()
    {
        $this->ensureTableAndSeed();

        $tarif_rows = TarifTerminal::orderBy('jenis_kendaraan')->get();

        return view('terminal.pengaturan_biaya', [
            'activeMenu'  => 'terminal-pengaturan',
            'breadcrumb'  => 'Pengaturan Biaya Retribusi',
            'tarif_rows'  => $tarif_rows,
            'tarif_json'  => $tarif_rows->keyBy('id'),
        ]);
    }

    /**
     * Simpan tarif — mode 'tambah' (upsert satu jenis) atau 'simpan_semua'.
     */
    public function store(Request $request)
    {
        $this->ensureTableAndSeed();

        $mode = (string) $request->input('mode', '');

        if ($mode === 'tambah') {
            $validated = $request->validate([
                'jenis_kendaraan' => 'required|string|max:100',
                'tarif_masuk'     => 'required|string',
                'tarif_keluar'    => 'required|string',
                'tarif_inap'      => 'required|string',
                'keterangan'      => 'nullable|string|max:255',
            ]);

            $jenis = mb_strtoupper(trim($validated['jenis_kendaraan']), 'UTF-8');
            $tm = (int) preg_replace('/\D/', '', (string) $validated['tarif_masuk']);
            $tk = (int) preg_replace('/\D/', '', (string) $validated['tarif_keluar']);
            $ti = (int) preg_replace('/\D/', '', (string) $validated['tarif_inap']);
            $ket = trim((string) ($validated['keterangan'] ?? ''));

            TarifTerminal::updateOrCreate(
                ['jenis_kendaraan' => $jenis],
                ['tarif_masuk' => $tm, 'tarif_keluar' => $tk, 'tarif_inap' => $ti, 'keterangan' => $ket]
            );

            AuditService::log('terminal', 'tambah_tarif', 'tarif_terminal', null, "Tarif {$jenis} disimpan");

            return redirect()->route('terminal.pengaturan-biaya')->with('flash_success', "Tarif untuk {$jenis} berhasil disimpan.");
        }

        if ($mode === 'simpan_semua') {
            $request->validate([
                'jenis'         => 'required|array',
                'tarif_masuk'   => 'required|array',
                'tarif_keluar'  => 'required|array',
                'tarif_inap'    => 'required|array',
                'keterangan'    => 'nullable|array',
            ]);

            $ok = true;
            foreach ($request->input('jenis', []) as $id => $jenis) {
                $jenis = mb_strtoupper(trim((string) $jenis), 'UTF-8');
                if ($jenis === '') {
                    continue;
                }
                $tm  = (int) preg_replace('/\D/', '', (string) ($request->input("tarif_masuk.{$id}") ?? '0'));
                $tk  = (int) preg_replace('/\D/', '', (string) ($request->input("tarif_keluar.{$id}") ?? '0'));
                $ti  = (int) preg_replace('/\D/', '', (string) ($request->input("tarif_inap.{$id}") ?? '0'));
                $ket = trim((string) ($request->input("keterangan.{$id}") ?? ''));

                TarifTerminal::updateOrCreate(
                    ['jenis_kendaraan' => $jenis],
                    ['tarif_masuk' => $tm, 'tarif_keluar' => $tk, 'tarif_inap' => $ti, 'keterangan' => $ket]
                );
            }

            AuditService::log('terminal', 'simpan_semua_tarif', 'tarif_terminal', null, 'Seluruh tarif disimpan');

            return redirect()->route('terminal.pengaturan-biaya')
                ->with($ok ? 'flash_success' : 'flash_error', $ok ? 'Seluruh tarif berhasil disimpan.' : 'Sebagian tarif gagal disimpan.');
        }

        return redirect()->route('terminal.pengaturan-biaya');
    }

    /**
     * Hapus satu tarif (GET + token CSRF — pola lama pengaturan_biaya.php).
     */
    public function hapus(Request $request, int $id)
    {
        if (! hash_equals((string) csrf_token(), (string) $request->query('token', ''))) {
            abort(403);
        }

        $this->ensureTableAndSeed();

        $tarif = TarifTerminal::find($id);
        if ($tarif) {
            AuditService::log('terminal', 'hapus_tarif', 'tarif_terminal', $id, "Tarif {$tarif->jenis_kendaraan} dihapus");
            $tarif->delete();
            return redirect()->route('terminal.pengaturan-biaya')->with('flash_success', 'Tarif berhasil dihapus.');
        }

        return redirect()->route('terminal.pengaturan-biaya')->with('flash_error', 'Gagal menghapus tarif.');
    }

    /**
     * Pastikan tabel tarif_terminal ada dan terisi default (port perilaku
     * CREATE TABLE IF NOT EXISTS + seed dari file lama).
     */
    private function ensureTableAndSeed(): void
    {
        if (! Schema::hasTable('tarif_terminal')) {
            Schema::create('tarif_terminal', function ($table) {
                $table->increments('id');
                $table->string('jenis_kendaraan', 100)->unique();
                $table->integer('tarif_masuk')->default(0);
                $table->integer('tarif_keluar')->default(0);
                $table->integer('tarif_inap')->default(0);
                $table->string('keterangan', 255)->nullable();
                $table->timestamp('updated_at')->nullable()->useCurrent()->useCurrentOnUpdate();
            });
        }

        if (TarifTerminal::count() === 0) {
            foreach (self::JENIS_DEFAULT as $jenis => $t) {
                TarifTerminal::create([
                    'jenis_kendaraan' => $jenis,
                    'tarif_masuk'     => $t[0],
                    'tarif_keluar'    => $t[1],
                    'tarif_inap'      => $t[2],
                    'keterangan'      => $t[3],
                ]);
            }
        }
    }
}
