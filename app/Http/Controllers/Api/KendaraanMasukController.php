<?php

namespace App\Http\Controllers\Api;

use App\Models\KendaraanMasuk;
use App\Services\AuditService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Endpoint API kendaraan_masuk — port dari modules/api/:
 * get_asal_terminal.php, get_penumpang_masuk.php, get_trayek.php,
 * get_vehicle_details.php, tambah_kendaraan_masuk.php.
 */
class KendaraanMasukController extends ApiController
{
    /**
     * GET /api/get-asal-terminal?nomor_kendaraan=...
     * Return JSON scalar (string) atau {"error": ...} — persis legacy.
     */
    public function asalTerminal(Request $request): JsonResponse
    {
        $nomor = (string) $request->query('nomor_kendaraan', '');

        if ($nomor === '') {
            return $this->apiJson(['error' => 'Nomor kendaraan tidak diberikan']);
        }

        $row = KendaraanMasuk::where('nomor_kendaraan', $nomor)->first(['asal_terminal']);

        if (! $row) {
            return $this->apiJson(['error' => 'Data tidak ditemukan']);
        }

        return $this->apiJson($row->asal_terminal);
    }

    /**
     * GET /api/get-penumpang-masuk?nomor_kendaraan=...
     * Return JSON number (int) atau {"error": ...} — persis legacy.
     */
    public function penumpangMasuk(Request $request): JsonResponse
    {
        $nomor = (string) $request->query('nomor_kendaraan', '');

        if ($nomor === '') {
            return $this->apiJson(['error' => 'Nomor kendaraan tidak diberikan']);
        }

        $row = KendaraanMasuk::where('nomor_kendaraan', $nomor)->first(['jumlah_penumpang_masuk']);

        if (! $row) {
            return $this->apiJson(['error' => 'Data tidak ditemukan']);
        }

        return $this->apiJson((int) $row->jumlah_penumpang_masuk);
    }

    /**
     * GET /api/get-trayek?nomor_kendaraan=...
     * Return JSON scalar (string) atau {"error": ...} — persis legacy.
     */
    public function trayek(Request $request): JsonResponse
    {
        $nomor = (string) $request->query('nomor_kendaraan', '');

        if ($nomor === '') {
            return $this->apiJson(['error' => 'Nomor kendaraan tidak diberikan']);
        }

        $row = KendaraanMasuk::where('nomor_kendaraan', $nomor)->first(['trayek']);

        if (! $row) {
            return $this->apiJson(['error' => 'Data tidak ditemukan']);
        }

        return $this->apiJson($row->trayek);
    }

    /**
     * GET /api/get-waktu-kedatangan?nomor_kendaraan=...
     * Return JSON scalar (string datetime) atau {"error": ...} — persis legacy.
     */
    public function waktuKedatangan(Request $request): JsonResponse
    {
        $nomor = (string) $request->query('nomor_kendaraan', '');

        if ($nomor === '') {
            return $this->apiJson(['error' => 'Nomor kendaraan tidak diberikan']);
        }

        $row = KendaraanMasuk::where('nomor_kendaraan', $nomor)->first(['waktu_kedatangan']);

        if (! $row) {
            return $this->apiJson(['error' => 'Data tidak ditemukan']);
        }

        return $this->apiJson($row->waktu_kedatangan);
    }

    /**
     * GET /api/get-vehicle-details?nomor_kendaraan=...
     * Port get_vehicle_details.php — object {trayek, waktu_kedatangan,
     * jumlah_penumpang_masuk, asal_terminal} atau {"error": ...}.
     * Catatan: file legacy ini mengirim CORS '*' (tidak whitelist) —
     * dipertahankan apa adanya.
     */
    public function vehicleDetails(Request $request): JsonResponse
    {
        $nomor = $request->query('nomor_kendaraan');

        // isset($_GET['nomor_kendaraan']) — null (absen) → error;
        // string kosong lolos ke query (akan "tidak ditemukan").
        if ($nomor === null) {
            return $this->vehicleJson(['error' => 'Nomor kendaraan tidak diberikan']);
        }

        $row = KendaraanMasuk::where('nomor_kendaraan', (string) $nomor)
            ->first(['trayek', 'waktu_kedatangan', 'jumlah_penumpang_masuk', 'asal_terminal']);

        if (! $row) {
            return $this->vehicleJson(['error' => 'Data kendaraan tidak ditemukan']);
        }

        return $this->vehicleJson([
            'trayek' => $row->trayek,
            'waktu_kedatangan' => $row->waktu_kedatangan,
            'jumlah_penumpang_masuk' => (int) $row->jumlah_penumpang_masuk,
            'asal_terminal' => $row->asal_terminal,
        ]);
    }

    /**
     * POST /api/tambah-kendaraan-masuk — port tambah_kendaraan_masuk.php.
     * Terima JSON body maupun form-data (request->input() mencakup keduanya).
     */
    public function storeMasuk(Request $request): JsonResponse
    {
        $nomorKendaraan = (string) $request->input('nomor_kendaraan', '');
        $trayek = (string) $request->input('trayek', '');
        $waktuKedatangan = (string) $request->input('waktu_kedatangan', '');
        $jumlahPenumpangMasuk = (int) ($request->input('jumlah_penumpang_masuk') ?? 0);
        $asalTerminal = (string) $request->input('asal_terminal', '');

        if (empty($nomorKendaraan) || empty($trayek) || empty($waktuKedatangan) || empty($asalTerminal)) {
            return $this->apiJson(
                ['message' => 'Field wajib: nomor_kendaraan, trayek, waktu_kedatangan, asal_terminal'],
                400
            );
        }

        try {
            $kendaraan = new KendaraanMasuk();
            $kendaraan->forceFill([
                'nomor_kendaraan' => $nomorKendaraan,
                'trayek' => $trayek,
                'waktu_kedatangan' => $waktuKedatangan,
                'jumlah_penumpang_masuk' => $jumlahPenumpangMasuk,
                'asal_terminal' => $asalTerminal,
            ])->save();

            AuditService::log('api', 'tambah_kendaraan_masuk', 'kendaraan_masuk', $kendaraan->id,
                "nomor_kendaraan={$nomorKendaraan}");

            return $this->apiJson(['message' => 'Data berhasil disimpan!']);
        } catch (\Throwable $e) {
            report($e);

            return $this->apiJson(['message' => 'Gagal menyimpan data!'], 500);
        }
    }

    /**
     * Response JSON dengan header CORS '*' seperti get_vehicle_details.php legacy.
     */
    private function vehicleJson(mixed $data, int $status = 200): JsonResponse
    {
        return response()->json($data, $status)
            ->header('Access-Control-Allow-Origin', '*')
            ->header('Access-Control-Allow-Methods', 'GET, POST, OPTIONS')
            ->header('Access-Control-Allow-Headers', 'Content-Type');
    }
}
