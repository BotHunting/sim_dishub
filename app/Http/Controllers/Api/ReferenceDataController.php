<?php

namespace App\Http\Controllers\Api;

use App\Models\Kendaraan;
use App\Models\KendaraanMasuk;
use App\Models\Pegawai;
use App\Models\Pelayananumum;
use Illuminate\Http\JsonResponse;

/**
 * Endpoint read_* API Flutter — port dari modules/api/read_*.php.
 * Return array JSON polos (atau [] bila kosong) — persis legacy.
 */
class ReferenceDataController extends ApiController
{
    /**
     * GET /api/read-kendaraan — tabel `kendaraan` (armada parkir).
     * Kolom: id, nomor_kendaraan, jenis_kendaraan, waktu_masuk,
     *        lokasi_parkir, status.
     */
    public function kendaraan(): JsonResponse
    {
        $data = Kendaraan::query()
            ->select('id', 'nomor_kendaraan', 'jenis_kendaraan', 'waktu_masuk', 'lokasi_parkir', 'status')
            ->get()
            ->map(fn ($r) => [
                'id' => (int) $r->id,
                'nomor_kendaraan' => $r->nomor_kendaraan,
                'jenis_kendaraan' => $r->jenis_kendaraan,
                'waktu_masuk' => $r->waktu_masuk,
                'lokasi_parkir' => $r->lokasi_parkir,
                'status' => $r->status,
            ])
            ->values();

        return $this->apiJson($data);
    }

    /**
     * GET /api/read-kendaraan-masuk — tabel `kendaraan_masuk`.
     * Kolom: id, nomor_kendaraan, jenis_angkutan, trayek,
     *        waktu_kedatangan, jumlah_penumpang_masuk, asal_terminal.
     */
    public function kendaraanMasuk(): JsonResponse
    {
        $data = KendaraanMasuk::query()
            ->select('id', 'nomor_kendaraan', 'jenis_angkutan', 'trayek',
                'waktu_kedatangan', 'jumlah_penumpang_masuk', 'asal_terminal')
            ->get()
            ->map(fn ($r) => [
                'id' => (int) $r->id,
                'nomor_kendaraan' => $r->nomor_kendaraan,
                'jenis_angkutan' => $r->jenis_angkutan,
                'trayek' => $r->trayek,
                'waktu_kedatangan' => $r->waktu_kedatangan,
                'jumlah_penumpang_masuk' => (int) $r->jumlah_penumpang_masuk,
                'asal_terminal' => $r->asal_terminal,
            ])
            ->values();

        return $this->apiJson($data);
    }

    /**
     * GET /api/read-pegawai — tabel `pegawai`.
     * Kolom: id, nama, pangkat, nip, jabatan, seksi, bidang.
     */
    public function pegawai(): JsonResponse
    {
        $data = Pegawai::query()
            ->select('id', 'nama', 'pangkat', 'nip', 'jabatan', 'seksi', 'bidang')
            ->get()
            ->map(fn ($r) => [
                'id' => (int) $r->id,
                'nama' => $r->nama,
                'pangkat' => $r->pangkat,
                'nip' => $r->nip,
                'jabatan' => $r->jabatan,
                'seksi' => $r->seksi,
                'bidang' => $r->bidang,
            ])
            ->values();

        return $this->apiJson($data);
    }

    /**
     * GET /api/read-pelayanan — tabel `pelayananumum`.
     * Kolom: id, tanggal, nama_layanan, deskripsi,
     *        file_google_drive, pemohon, status.
     */
    public function pelayanan(): JsonResponse
    {
        $data = Pelayananumum::query()
            ->select('id', 'tanggal', 'nama_layanan', 'deskripsi',
                'file_google_drive', 'pemohon', 'status')
            ->get()
            ->map(fn ($r) => [
                'id' => (int) $r->id,
                'tanggal' => $r->tanggal,
                'nama_layanan' => $r->nama_layanan,
                'deskripsi' => $r->deskripsi,
                'file_google_drive' => $r->file_google_drive,
                'pemohon' => $r->pemohon,
                'status' => $r->status,
            ])
            ->values();

        return $this->apiJson($data);
    }
}
