<?php

namespace App\Http\Controllers\Parkir;

use App\Http\Controllers\Controller;
use App\Models\Kendaraan;
use App\Models\PengaturanInstansi;
use App\Models\LaporanParkir;
use App\Models\PetugasParkir;
use App\Models\TarifParkir;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Port modules/parkir/pembayaran.php dan proses_pembayaran.php —
 * proses pembayaran retribusi parkir (hitung biaya di server,
 * tidak percaya nilai POST).
 */
class PembayaranController extends Controller
{
    private const TARIF_DEFAULT = [
        'Motor'    => ['tarif_jam_pertama' => 2000, 'tarif_per_jam' => 2000, 'batas_maksimal_24jam' => 10000, 'tarif_lebih_24jam' => 10000],
        'Mobil'    => ['tarif_jam_pertama' => 3000, 'tarif_per_jam' => 3000, 'batas_maksimal_24jam' => 20000, 'tarif_lebih_24jam' => 20000],
        'Truk/Bus' => ['tarif_jam_pertama' => 5000, 'tarif_per_jam' => 5000, 'batas_maksimal_24jam' => 40000, 'tarif_lebih_24jam' => 40000],
    ];

    /** pembayaran.php — form pembayaran + aktivitas kendaraan hari ini. */
    public function create()
    {
        $kendaraan = Kendaraan::where('status', 'Masuk')->orderBy('waktu_masuk')->get();
        $petugas   = PetugasParkir::orderBy('nama')->get();

        // Aktivitas hari ini: kendaraan Masuk + transaksi Keluar hari ini
        $aktivitas = collect();
        foreach (Kendaraan::where('status', 'Masuk')->get() as $k) {
            $aktivitas->push((object) [
                'nomor_kendaraan' => $k->nomor_kendaraan,
                'jenis_kendaraan' => $k->jenis_kendaraan,
                'waktu_masuk'     => $k->waktu_masuk,
                'waktu_keluar'    => null,
                'lokasi_parkir'   => $k->lokasi_parkir,
                'status'          => $k->status,
            ]);
        }
        $today = Carbon::now(self::tz())->toDateString();
        foreach (LaporanParkir::whereRaw('DATE(waktu_keluar) = ?', [$today])
            ->orderByDesc('waktu_keluar')->get() as $l) {
            $aktivitas->push((object) [
                'nomor_kendaraan' => $l->nomor_kendaraan,
                'jenis_kendaraan' => $l->jenis_kendaraan,
                'waktu_masuk'     => $l->waktu_masuk,
                'waktu_keluar'    => $l->waktu_keluar,
                'lokasi_parkir'   => $l->lokasi_parkir,
                'status'          => $l->status ?? 'Keluar',
            ]);
        }
        $aktivitas = $aktivitas
            ->sortByDesc(fn ($r) => strtotime($r->waktu_keluar ?? $r->waktu_masuk))
            ->take(50)
            ->values();

        // Tarif parkir dari tabel tarif_parkir + fallback bawaan
        $tarifJs = TarifParkir::all()->mapWithKeys(fn ($t) => [
            $t->jenis_kendaraan => [
                'tarif_jam_pertama'    => (int) $t->tarif_jam_pertama,
                'tarif_per_jam'        => (int) $t->tarif_per_jam,
                'batas_maksimal_24jam' => (int) $t->batas_maksimal_24jam,
                'tarif_lebih_24jam'    => (int) $t->tarif_lebih_24jam,
            ],
        ])->all();
        $tarifJs += self::TARIF_DEFAULT;

        return view('parkir.crud-pembayaran', [
            'kendaraan' => $kendaraan,
            'petugas'   => $petugas,
            'aktivitas' => $aktivitas,
            'tarif_js'  => $tarifJs,
        ]);
    }

    /** proses_pembayaran.php — hitung ulang biaya di server, simpan laporan, update status. */
    public function store(Request $request)
    {
        $idKendaraan = (int) $request->input('kendaraan');
        $petugasId   = (int) $request->input('petugas');

        $kendaraan = Kendaraan::find($idKendaraan);
        if (!$kendaraan) {
            return redirect('/parkir/pembayaran')->with('flash_error', 'Kendaraan tidak ditemukan.');
        }

        // Waktu keluar: hanya Kepala boleh input manual; selain itu paksa now() (WIT)
        $waktuKeluar = Carbon::now(self::tz());
        $manualKeluar = trim((string) $request->input('waktu_keluar', ''));
        if ($manualKeluar !== '' && auth()->user()?->rules === 'Kepala') {
            $parsedKeluar = self::parseWaktuKeluar($manualKeluar);
            if ($parsedKeluar !== null) {
                if (abs($parsedKeluar->getTimestamp() - $waktuKeluar->getTimestamp()) > 60) {
                    AuditService::log('parkir', 'ubah-waktu-keluar', 'laporan_parkir', null,
                        'waktu_keluar manual: ' . $parsedKeluar->format('Y-m-d H:i:s')
                        . ' (server now: ' . $waktuKeluar->format('Y-m-d H:i:s') . ')');
                }
                $waktuKeluar = $parsedKeluar;
            }
        }
        $waktuKeluarStr = $waktuKeluar->format('Y-m-d H:i:s');
        $waktuMasuk  = (string) $kendaraan->waktu_masuk;

        // Tarif untuk jenis kendaraan (fallback ke default bawaan)
        $tarif = TarifParkir::where('jenis_kendaraan', $kendaraan->jenis_kendaraan)->first();
        if (!$tarif && isset(self::TARIF_DEFAULT[$kendaraan->jenis_kendaraan])) {
            [$jp, $pj, $bm, $t24] = self::TARIF_DEFAULT[$kendaraan->jenis_kendaraan];
            $tarif = (object) [
                'tarif_jam_pertama'    => $jp,
                'tarif_per_jam'        => $pj,
                'batas_maksimal_24jam' => $bm,
                'tarif_lebih_24jam'    => $t24,
            ];
        }

        // Durasi & hitung biaya — port persis logika lama
        $durasiMenit = max(1, (int) ceil(
            ($waktuKeluar->getTimestamp()
                - Carbon::parse($waktuMasuk, self::tz())->getTimestamp()) / 60
        ));
        $durasiJam = $durasiMenit / 60;

        $biaya = 0;
        if ($tarif) {
            $jp  = (int) $tarif->tarif_jam_pertama;
            $pj  = (int) $tarif->tarif_per_jam;
            $bm  = (int) $tarif->batas_maksimal_24jam;
            $t24 = (int) $tarif->tarif_lebih_24jam;
            $jamBulat = max(1, (int) ceil($durasiJam));
            if ($jamBulat <= 24) {
                $biaya = $jp + ($jamBulat - 1) * $pj;
                if ($bm > 0 && $biaya > $bm) {
                    $biaya = $bm;
                }
            } else {
                $hari   = intdiv($jamBulat, 24);
                $sisa   = $jamBulat % 24;
                $perHari = $t24 > 0 ? $t24 : ($bm > 0 ? $bm : 0);
                $biaya = $hari * $perHari;
                if ($sisa > 0) {
                    $biayaSisa = $jp + ($sisa - 1) * $pj;
                    if ($bm > 0 && $biayaSisa > $bm) {
                        $biayaSisa = $bm;
                    }
                    $biaya += $biayaSisa;
                }
            }
        }

        $petugas = PetugasParkir::find($petugasId);
        $namaPetugas = $petugas->nama ?? '';

        $now = Carbon::now(self::tz());

        try {
            DB::table('laporan_parkir')->insert([
                'id_kendaraan'   => $idKendaraan,
                'nomor_kendaraan' => $kendaraan->nomor_kendaraan,
                'jenis_kendaraan' => $kendaraan->jenis_kendaraan,
                'waktu_masuk'    => $waktuMasuk,
                'waktu_keluar'   => $waktuKeluarStr,
                'biaya_parkir'   => $biaya,
                'status'         => 'Keluar',
                'bulan_laporan'  => (int) $now->format('m'),
                'tahun_laporan'  => (int) $now->format('Y'),
                'nama'           => $namaPetugas,
                'lokasi_parkir'  => $kendaraan->lokasi_parkir,
            ]);

            DB::table('kendaraan')
                ->where('id', $idKendaraan)
                ->where('status', 'Masuk')
                ->update(['status' => 'Keluar']);

            AuditService::log('parkir', 'pembayaran', 'laporan_parkir', null,
                'Nopol: ' . $kendaraan->nomor_kendaraan . ', Biaya: ' . $biaya);

            return redirect('/parkir/pembayaran')
                ->with('flash_success', 'Pembayaran retribusi ' . $kendaraan->nomor_kendaraan . ' berhasil dicatat.');
        } catch (\Throwable $e) {
            report($e);
            return redirect('/parkir/pembayaran')->with('flash_error', 'Gagal menyimpan pembayaran.');
        }
    }

    /** Zona waktu instansi (pengaturan white-label), fallback WIT. */
    private static function tz(): string
    {
        return PengaturanInstansi::current()->zona_waktu ?: 'Asia/Jayapura';
    }

    /**
     * Parse input waktu_keluar manual (Kepala): menerima "YYYY-MM-DD HH:mm:ss",
     * "YYYY-MM-DDTHH:mm[:ss]", atau "HH:mm[:ss]" (diartikan hari ini, WIT).
     */
    private static function parseWaktuKeluar(string $val): ?Carbon
    {
        $val = trim($val);
        foreach (['Y-m-d H:i:s', 'Y-m-d\TH:i:s', 'Y-m-d\TH:i'] as $fmt) {
            $c = Carbon::createFromFormat($fmt, $val, self::tz());
            if ($c !== false) {
                return $c;
            }
        }
        if (preg_match('/^(\d{1,2}):(\d{2})(?::(\d{2}))?$/', $val, $m)) {
            return Carbon::now(self::tz())->setTime((int) $m[1], (int) $m[2], (int) ($m[3] ?? 0));
        }

        return null;
    }
}
