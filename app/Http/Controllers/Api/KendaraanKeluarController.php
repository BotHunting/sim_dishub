<?php

namespace App\Http\Controllers\Api;

use App\Models\KendaraanKeluar;
use App\Services\AuditService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Endpoint API kendaraan_keluar — port dari modules/api/tambah_kendaraan_keluar.php.
 */
class KendaraanKeluarController extends ApiController
{
    /**
     * POST /api/tambah-kendaraan-keluar — port tambah_kendaraan_keluar.php.
     * Terima JSON body maupun form-data.
     */
    public function store(Request $request): JsonResponse
    {
        $nomorKendaraan = (string) $request->input('nomor_kendaraan', '');
        $trayek = (string) $request->input('trayek', '');
        $waktuKedatangan = (string) $request->input('waktu_kedatangan', '');
        $jumlahPenumpangMasuk = (int) ($request->input('jumlah_penumpang_masuk') ?? 0);
        $asalTerminal = (string) $request->input('asal_terminal', '');
        $waktuKeberangkatan = (string) $request->input('waktu_keberangkatan', '');
        $jumlahPenumpangKeluar = (int) ($request->input('jumlah_penumpang_keluar') ?? 0);
        $tujuanTerminal = (string) $request->input('tujuan_terminal', '');
        $retribusi = (int) ($request->input('retribusi') ?? 0);

        // Validasi data — field wajib sama seperti legacy (cek empty()).
        if (empty($nomorKendaraan) || empty($trayek) || empty($waktuKedatangan)
            || empty($asalTerminal) || empty($waktuKeberangkatan) || empty($tujuanTerminal)) {
            return $this->apiJson(['message' => 'Semua field harus diisi'], 400);
        }

        try {
            $kendaraan = new KendaraanKeluar();
            $kendaraan->forceFill([
                'nomor_kendaraan' => $nomorKendaraan,
                'trayek' => $trayek,
                'waktu_kedatangan' => $waktuKedatangan,
                'jumlah_penumpang_masuk' => $jumlahPenumpangMasuk,
                'asal_terminal' => $asalTerminal,
                'waktu_keberangkatan' => $waktuKeberangkatan,
                'jumlah_penumpang_keluar' => $jumlahPenumpangKeluar,
                'tujuan_terminal' => $tujuanTerminal,
                'retribusi' => $retribusi,
            ])->save();

            AuditService::log('api', 'tambah_kendaraan_keluar', 'kendaraan_keluar', $kendaraan->id,
                "nomor_kendaraan={$nomorKendaraan}");

            return $this->apiJson(['message' => 'Data kendaraan keluar berhasil disimpan.']);
        } catch (\Throwable $e) {
            report($e);

            return $this->apiJson(['message' => 'Terjadi kesalahan saat menyimpan data.'], 500);
        }
    }
}
