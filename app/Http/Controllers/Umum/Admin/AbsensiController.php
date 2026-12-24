<?php

namespace App\Http\Controllers\Umum\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pegawai;
use App\Models\RiwayatAbsensi;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AbsensiController extends Controller
{
    /** Port perilaku lama: waktu acak untuk status 'hadir'. */
    private function acakWaktuPagi(string $status): string
    {
        if ($status !== 'hadir') {
            return '00:00';
        }
        return sprintf('%02d:%02d', 7, random_int(0, 30));
    }

    private function acakWaktuSore(string $status): string
    {
        if ($status !== 'hadir') {
            return '00:00';
        }
        return sprintf('%02d:%02d', 16, random_int(30, 59));
    }

    // ── Input absensi (absensi.php) ──────────────────────────────────────
    public function absensi(Request $request)
    {
        if ($request->isMethod('post') && $request->has('simpan')) {
            $tanggal = trim((string) $request->input('tanggal', ''));
            if ($tanggal === '') {
                session()->flash('flash_error', 'Tanggal tidak boleh kosong.');

                return redirect('/umum/admin/absensi');
            }

            $jumlah = RiwayatAbsensi::where('tanggal_absensi', $tanggal)->count();
            if ($jumlah > 0) {
                session()->flash('flash_error', 'Data absensi untuk tanggal tersebut sudah ada. Hapus data terlebih dahulu.');

                return redirect('/umum/admin/absensi');
            }

            $ok = true;
            foreach ((array) $request->input('pegawai', []) as $pegawaiId) {
                $pegawaiId = (int) $pegawaiId;
                $status    = (string) $request->input('status_' . $pegawaiId, 'Tanpa Keterangan');

                $info = Pegawai::find($pegawaiId, ['nama', 'pangkat', 'nip', 'jabatan', 'bidang']);
                if (! $info) {
                    continue;
                }

                $row = new RiwayatAbsensi;
                $row->forceFill([
                    'nama'             => $info->nama,
                    'pangkat'          => $info->pangkat,
                    'nip'              => $info->nip,
                    'jabatan'          => $info->jabatan,
                    'bidang'           => $info->bidang,
                    'waktu_pagi'       => $this->acakWaktuPagi($status),
                    'waktu_sore'       => $this->acakWaktuSore($status),
                    'keterangan'       => $status,
                    'tanggal_absensi'  => $tanggal,
                ]);
                if (! $row->save()) {
                    $ok = false;
                }
            }

            AuditService::log('umum', 'simpan', 'riwayat_absensi', null,
                "Simpan absensi tanggal {$tanggal} (" . count((array) $request->input('pegawai', [])) . ' pegawai)');
            session()->flash($ok ? 'flash_success' : 'flash_error', $ok
                ? 'Data absensi berhasil disimpan.'
                : 'Sebagian data absensi gagal disimpan.');

            return redirect('/umum/admin/absensi');
        }

        if ($request->isMethod('post') && $request->has('hapus')) {
            $tanggalHapus = trim((string) $request->input('tanggal_hapus', ''));
            if ($tanggalHapus !== '') {
                RiwayatAbsensi::where('tanggal_absensi', $tanggalHapus)->delete();
                AuditService::log('umum', 'hapus', 'riwayat_absensi', null,
                    "Hapus absensi tanggal {$tanggalHapus}");
                session()->flash('flash_success', 'Data absensi tanggal tersebut berhasil dihapus.');
            } else {
                session()->flash('flash_error', 'Pilih tanggal untuk menghapus data absensi.');
            }

            return redirect('/umum/admin/absensi');
        }

        return view('umum.admin.absensi', [
            'pegawaiList' => Pegawai::orderBy('nama')->get(['id', 'nama']),
            'activeMenu'  => 'tu-kepegawaian',
            'pageTitle'   => 'Absensi Pegawai',
        ]);
    }

    // ── Form cetak absensi (absensi_form.php) ────────────────────────────
    public function absensiForm(Request $request)
    {
        return view('umum.admin.absensi_form', [
            'pegawaiList' => Pegawai::orderBy('nama')->get(['id', 'nama']),
            'activeMenu'  => 'tu-kepegawaian',
            'pageTitle'   => 'Form Cetak Absensi Harian',
        ]);
    }

    // ── Cetak daftar hadir (cetak_absensi.php) ───────────────────────────
    public function cetakAbsensi(Request $request)
    {
        $tanggal    = trim((string) $request->input('tanggal', ''));
        $pegawaiIds = collect((array) $request->input('pegawai', []))
            ->map(fn ($v) => (int) $v)
            ->filter(fn ($v) => $v > 0)
            ->values()
            ->all();

        $pegawai = collect();
        if (! empty($pegawaiIds)) {
            // Urutan seksi sesuai cetak_absensi.php lama
            $urutanSeksi = [
                'Kepala Dinas', 'Sekertaris', 'Sub Bagian Umum',
                'Sub Bagian Perencanaan dan Pelaporan', 'Bidang Lalu Lintas dan Angkutan',
                'Seksi Lalu Lintas', 'Seksi Angkutan', 'Seksi Pengujian Sarana',
                'Bidang Prasarana', 'Seksi Perencanaan Prasarana', 'Seksi Pembangunan Prasarana',
                'Seksi Pengoperasian Prasarana', 'Seksi Pengelolan Perparkiran',
                'Bidang Pengembangan dan Keselamatan', 'Seksi Pemanduan Moda dan Teknologi Perhubungan',
                'Seksi Lingkungan Perhubungan', 'Seksi Keselamatan',
                'UPTD Pengujian Kendaraan Bermotor',
                'Sub Bagian Tata Usaha UPTD Pengujian Kendaraan Bermotor',
                'Penguji Kendaraan Bermotor',
            ];
            $field = "FIELD(seksi, '" . implode("','", array_map(fn ($s) => str_replace("'", "''", $s), $urutanSeksi)) . "')";
            $pegawai = Pegawai::whereIn('id', $pegawaiIds)
                ->orderByRaw("{$field} DESC")
                ->orderBy('jabatan')
                ->get();
        }

        return view('umum.admin.cetak_absensi', [
            'tanggal' => $tanggal,
            'pegawai' => $pegawai,
            'inputs'  => $request->input(),
        ]);
    }

    // ── Laporan absensi harian (laporan_absensi.php) ─────────────────────
    public function laporanAbsensi(Request $request)
    {
        $riwayat = null;
        $tanggal = '';

        if ($request->isMethod('post') && $request->has('tampilkan_harian')) {
            $tanggal = trim((string) $request->input('tanggal', ''));
            $riwayat = RiwayatAbsensi::where('tanggal_absensi', $tanggal)
                ->orderBy('nama')
                ->get();
        }

        return view('umum.admin.laporan_absensi', [
            'riwayat'    => $riwayat,
            'tanggal'    => $tanggal,
            'activeMenu' => 'tu-laporan',
            'pageTitle'  => 'Laporan Absensi',
        ]);
    }

    // ── Cetak laporan absensi (cetak_laporan_absensi.php) ────────────────
    public function cetakLaporanAbsensi(Request $request)
    {
        $tanggal = '';
        $riwayat = collect();

        if ($request->isMethod('post') && $request->has('tanggal')) {
            $tanggal = trim((string) $request->input('tanggal'));
            $riwayat = RiwayatAbsensi::where('tanggal_absensi', $tanggal)->get();
        }

        return view('umum.admin.cetak_laporan_absensi', [
            'riwayat' => $riwayat,
            'tanggal' => $tanggal,
        ]);
    }
}
