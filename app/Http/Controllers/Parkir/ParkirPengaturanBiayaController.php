<?php

namespace App\Http\Controllers\Parkir;

use App\Http\Controllers\Controller;
use App\Models\TarifParkir;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Port modules/parkir/pengaturan_biaya.php — pengaturan tarif retribusi
 * parkir per jenis kendaraan + simulator kalkulator.
 */
class ParkirPengaturanBiayaController extends Controller
{
    private const JENIS = ['Motor', 'Mobil', 'Truk/Bus'];

    private const DEFAULT = [
        'Motor'    => [2000, 2000, 10000, 10000],
        'Mobil'    => [3000, 3000, 20000, 20000],
        'Truk/Bus' => [5000, 5000, 40000, 40000],
    ];

    private const KOLOM = ['tarif_jam_pertama', 'tarif_per_jam', 'batas_maksimal_24jam', 'tarif_lebih_24jam'];

    public function index()
    {
        $this->pastikanTabelDanSeed();

        $tarif = TarifParkir::all()->keyBy('jenis_kendaraan');
        // Pastikan semua jenis ada (fallback default)
        foreach (self::JENIS as $j) {
            if (!$tarif->has($j)) {
                $d = self::DEFAULT[$j];
                $tarif->put($j, (object) [
                    'jenis_kendaraan'        => $j,
                    'tarif_jam_pertama'      => $d[0],
                    'tarif_per_jam'          => $d[1],
                    'batas_maksimal_24jam'   => $d[2],
                    'tarif_lebih_24jam'      => $d[3],
                ]);
            }
        }

        // Data untuk simulator JS
        $tarif_js = [];
        foreach (self::JENIS as $j) {
            $t = $tarif->get($j);
            $tarif_js[$j] = [
                'tarif_jam_pertama'    => (int) $t->tarif_jam_pertama,
                'tarif_per_jam'        => (int) $t->tarif_per_jam,
                'batas_maksimal_24jam' => (int) $t->batas_maksimal_24jam,
                'tarif_lebih_24jam'    => (int) $t->tarif_lebih_24jam,
            ];
        }

        return view('parkir.pengaturan-biaya', [
            'jenis_list' => self::JENIS,
            'tarif'      => $tarif,
            'tarif_js'   => $tarif_js,
            'activeMenu' => 'parkir-pengaturan',
        ]);
    }

    public function update(Request $request)
    {
        $rules = [];
        foreach (self::JENIS as $j) {
            foreach (self::KOLOM as $col) {
                $rules["{$col}.{$j}"] = ['required', 'integer', 'min:0'];
            }
        }
        $validated = $request->validate($rules);

        $ok = true;
        foreach (self::JENIS as $j) {
            $data = ['jenis_kendaraan' => $j];
            foreach (self::KOLOM as $col) {
                $data[$col] = (int) ($validated[$col][$j] ?? 0);
            }
            try {
                TarifParkir::updateOrCreate(
                    ['jenis_kendaraan' => $j],
                    collect(self::KOLOM)->mapWithKeys(fn ($c) => [$c => $data[$c]])->all()
                );
            } catch (\Throwable $e) {
                report($e);
                $ok = false;
            }
        }

        if ($ok) {
            AuditService::log('parkir', 'update_tarif_biaya', 'tarif_parkir', null, 'Update tarif retribusi parkir');
            return redirect('/parkir/pengaturan-biaya')->with('flash_success', 'Pengaturan biaya parkir berhasil disimpan.');
        }

        return redirect('/parkir/pengaturan-biaya')->with('flash_error', 'Gagal menyimpan pengaturan biaya parkir.');
    }

    /**
     * Port bagian awal pengaturan_biaya.php: buat tabel bila belum ada
     * dan seed tarif default bila tabel kosong.
     */
    private function pastikanTabelDanSeed(): void
    {
        try {
            if (!Schema::hasTable('tarif_parkir')) {
                DB::statement("CREATE TABLE IF NOT EXISTS tarif_parkir (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    jenis_kendaraan VARCHAR(50) NOT NULL UNIQUE,
                    tarif_jam_pertama INT NOT NULL DEFAULT 0,
                    tarif_per_jam INT NOT NULL DEFAULT 0,
                    batas_maksimal_24jam INT NOT NULL DEFAULT 0,
                    tarif_lebih_24jam INT NOT NULL DEFAULT 0,
                    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
            }

            if (TarifParkir::count() === 0) {
                foreach (self::DEFAULT as $jenis => $t) {
                    TarifParkir::create([
                        'jenis_kendaraan'      => $jenis,
                        'tarif_jam_pertama'    => $t[0],
                        'tarif_per_jam'        => $t[1],
                        'batas_maksimal_24jam' => $t[2],
                        'tarif_lebih_24jam'    => $t[3],
                    ]);
                }
            }
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
