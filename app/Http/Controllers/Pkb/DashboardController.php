<?php

namespace App\Http\Controllers\Pkb;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Pegawai;
use App\Models\PegawaiPkb;
use App\Services\AuditService;
use App\Services\PkbService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Panel admin PKB — port dari modules/pkb/dashboard.php,
 * cetak.php, status.php, hapus.php, edit.php.
 */
class DashboardController extends Controller
{
    /** Redirect aman untuk param 'kembali' — hanya path /pkb/dashboard. */
    private function safeKembali(?string $kembali): string
    {
        $kembali = safe_return_url($kembali, '');
        // Hanya boleh kembali ke halaman dashboard PKB (dengan query filter).
        return str_starts_with($kembali, '/pkb/dashboard') ? $kembali : '/pkb/dashboard';
    }

    /** dashboard.php — rekap PKB dengan filter layanan/mode/CSV. */
    public function dashboard(Request $request)
    {
        $user  = $request->user();
        $rules = strtolower((string) ($user->rules ?? ''));

        // Padanan cek role dashboard.php: hanya admin/Kepala/Staff
        if (!in_array($rules, ['kepala', 'admin', 'staff'], true)) {
            abort(403, 'Akses ditolak: Dashboard PKB hanya untuk petugas (role admin/Kepala/Staff).');
        }
        $isKepala = $rules === 'kepala';

        // --- Filter layanan (?layanan=) & mode (?mode=ttd|selesai) ---
        $filter      = strtolower(trim((string) $request->query('layanan', '')));
        $filterKeys  = PkbService::LAYANAN_GROUP[$filter] ?? null;
        $mode        = (string) $request->query('mode', '');
        if (!in_array($mode, ['ttd', 'selesai'], true)) {
            $mode = '';
        }
        // Kepala default ke mode tanda tangan
        if ($isKepala && $mode === '' && !$request->query->has('mode')) {
            $mode = 'ttd';
        }

        // --- Statistik real-time ---
        $stat = [
            'mutasi_masuk'      => PkbService::count('mutasi_masuk'),
            'mutasi_keluar'     => PkbService::count('mutasi_keluar'),
            'numpanguji_masuk'  => PkbService::count('numpanguji_masuk'),
            'numpanguji_keluar' => PkbService::count('numpanguji_keluar'),
            'rubah_bentuk'      => PkbService::count('rubah_bentuk'),
            'rubah_sifat'       => PkbService::count('rubah_sifat'),
            'pegawai_pkb'       => PkbService::count('pegawai_pkb'),
        ];

        $statTtd = PkbService::statTtd();

        // --- Ekspor CSV antrean (filter & mode sama, tanpa LIMIT 50) ---
        if ($request->query('ekspor') === 'csv') {
            $csvRows = [];
            foreach (PkbService::antrean($filterKeys, $mode, 10000) as $r) {
                $csvRows[] = [
                    $r['layanan'], $r['nomor_uji'], $r['nomor_kendaraan'], $r['nama_pemilik'],
                    $r['nomor_surat'], strtoupper((string) ($r['status_verifikasi'] ?? 'pending')),
                    !empty($r['ditandatangani']) ? 'Ya' : 'Tidak',
                    $r['penandatangan'] ?? '', $r['verified_by'] ?? '', $r['alasan_status'] ?? '',
                    $r['created_at'], $r['updated_status_at'] ?? '',
                ];
            }
            $namaFile = 'pkb_' . ($filter !== '' ? $filter . '_' : '') . ($mode !== '' ? $mode . '_' : '')
                . 'antrean_' . date('Ymd_His') . '.csv';
            ['content' => $content, 'headers' => $headers] = PkbService::csvContent(
                $namaFile,
                ['Layanan', 'Nomor Uji', 'Nomor Kendaraan', 'Nama Pemilik', 'Nomor Surat',
                 'Status Verifikasi', 'Ditandatangani', 'Penandatangan', 'Verifikator',
                 'Alasan/Catatan', 'Tanggal Pengajuan', 'Tanggal Update Status'],
                $csvRows
            );
            return response($content, 200, $headers);
        }

        $antrean = PkbService::antrean($filterKeys, $mode, 50);
        $daftarPenandatangan = PkbService::daftarPenandatangan();

        // URL kembali untuk form status (mempertahankan filter & mode)
        $modeQs = $mode !== '' ? 'mode=' . $mode : '';
        $kembali = '/pkb/dashboard'
            . ($filter !== ''
                ? '?layanan=' . urlencode($filter) . ($modeQs !== '' ? '&' . $modeQs : '')
                : ($modeQs !== '' ? '?' . $modeQs : ''));

        // Pill filter layanan di atas tabel
        $pills = [
            ''             => 'Semua',
            'mutasi'       => 'Mutasi Masuk/Keluar',
            'numpang'      => 'Numpang Uji Masuk/Keluar',
            'rubah_bentuk' => 'Rubah Bentuk',
            'rubah_sifat'  => 'Rubah Sifat',
        ];

        $activeMenu = 'pkb';
        if ($filter !== '') {
            if (str_contains($filter, 'numpang'))      { $activeMenu = 'pkb-numpang'; }
            elseif (str_starts_with($filter, 'rubah')) { $activeMenu = 'pkb-rubah'; }
            elseif ($filter === 'mutasi')              { $activeMenu = 'pkb-mutasi'; }
        }

        $modeLabel = ['ttd' => 'PKB — Siap Ditandatangani', 'selesai' => 'PKB — Sudah Ditandatangani'][$mode]
            ?? 'Dashboard PKB';

        return view('pkb.dashboard', [
            'stat'                 => $stat,
            'stat_ttd'             => $statTtd,
            'antrean'              => $antrean,
            'daftar_penandatangan' => $daftarPenandatangan,
            'filter'               => $filter,
            'mode'                 => $mode,
            'kembali'              => $kembali,
            'pills'                => $pills,
            'username'             => $user->username ?? '',
            'rules'                => $user->rules ?? '',
            'mode_label'           => $modeLabel,
            'activeMenu'           => $activeMenu,
        ]);
    }

    /**
     * cetak.php — surat rekomendasi A4 untuk 6 layanan.
     * GET ?layanan=<key>&id=<id>
     */
    public function cetak(Request $request)
    {
        $layanan = (string) $request->query('layanan', '');
        $id      = (int) $request->query('id', 0);
        if (!isset(PkbService::LAYANAN[$layanan]) || $id <= 0) {
            return redirect('/pkb/dashboard');
        }

        $row = DB::table($layanan)->where('id', $id)->first();
        if (!$row) {
            return redirect('/pkb/dashboard?status=notfound');
        }
        $row = (array) $row;
        $label = PkbService::LAYANAN[$layanan];

        // Data penandatangan: utamakan nama tersimpan saat tanda tangan,
        // fallback ke admin yang sedang login.
        $penandatangan = ['nama' => '', 'nip' => '', 'jabatan' => 'Kepala Dinas Perhubungan'];
        $penSimpan = trim((string) ($row['penandatangan'] ?? ''));
        if ($penSimpan !== '') {
            $penandatangan['nama'] = $penSimpan;
            // Cari jabatan/NIP pegawai yang cocok (pegawai_pkb lalu pegawai)
            $pJabatan = PegawaiPkb::where('nama', $penSimpan)->value('jabatan');
            if ($pJabatan !== null && $pJabatan !== '') {
                $penandatangan['jabatan'] = $pJabatan;
            }
            $p = Pegawai::where('nama', 'like', '%' . $penSimpan . '%')->first(['jabatan', 'nip']);
            if ($p) {
                if (($p->jabatan ?? '') !== '') { $penandatangan['jabatan'] = $p->jabatan; }
                if (($p->nip ?? '') !== '')     { $penandatangan['nip'] = $p->nip; }
            }
        } else {
            $username = (string) ($request->user()->username ?? '');
            if ($username !== '') {
                $a = Admin::where('username', $username)->first(['nama', 'nip', 'rules']);
                if ($a) {
                    $penandatangan['nama']     = $a->nama;
                    $penandatangan['nip']      = $a->nip;
                    $penandatangan['jabatan']  = $a->rules === 'Kepala' ? 'Kepala Dinas Perhubungan' : 'Pejabat yang berwenang';
                }
            }
        }

        // Field khusus per layanan
        $kolomKhusus = '';
        foreach (['tujuan', 'rubah_bentuk_ke', 'rubah_sifat'] as $k) {
            if (isset($row[$k]) && $row[$k] !== null && $row[$k] !== '') {
                $kolomKhusus = $k;
                break;
            }
        }
        $labelKolom = [
            'tujuan'           => 'Daerah Tujuan / Asal',
            'rubah_bentuk_ke'  => 'Rubah Bentuk Ke',
            'rubah_sifat'      => 'Rubah Sifat Ke',
        ][$kolomKhusus] ?? '';
        $noSurat = ($row['nomor_surat'] ?? '') !== '' && $row['nomor_surat'] !== '-' ? $row['nomor_surat'] : 'Belum diterbitkan';
        $tanggal = !empty($row['created_at']) ? date('d F Y', strtotime((string) $row['created_at'])) : '-';

        return view('pkb.cetak', [
            'row'            => $row,
            'label'          => $label,
            'label_kolom'    => $labelKolom,
            'kolom_khusus'   => $kolomKhusus,
            'no_surat'       => $noSurat,
            'tanggal'        => $tanggal,
            'penandatangan'  => $penandatangan,
        ]);
    }

    /**
     * status.php — handler status verifikasi PKB (POST).
     * status=approve|pending|reject, atau aksi=ttd (tanda tangan Kepala).
     */
    public function status(Request $request)
    {
        $layanan = (string) $request->input('layanan', '');
        $id      = (int) $request->input('id', 0);
        $kembali = $this->safeKembali($request->input('kembali'));
        $sep     = str_contains($kembali, '?') ? '&' : '?';

        if (!isset(PkbService::LAYANAN[$layanan]) || $id <= 0) {
            return redirect('/pkb/dashboard?status=invalid');
        }

        $username       = (string) ($request->user()->username ?? '');
        $alasan         = trim((string) $request->input('alasan', ''));
        $aksi           = (string) $request->input('aksi', '');
        $penandatangan  = trim((string) $request->input('penandatangan', ''));
        $label          = PkbService::LAYANAN[$layanan];

        // Mode tanda tangan Kepala: status 'approve' + penandatangan wajib
        if ($aksi === 'ttd') {
            if ($penandatangan === '') {
                return redirect($kembali . $sep . 'status=penandatangan_wajib');
            }
            try {
                DB::table($layanan)->where('id', $id)->update([
                    'status_verifikasi' => 'approve',
                    'ditandatangani'    => 1,
                    'penandatangan'     => $penandatangan,
                    'verified_by'       => $username,
                    'alasan_status'     => $alasan,
                    'updated_status_at' => now(),
                ]);
                $ok = true;
            } catch (\Throwable $e) {
                report($e);
                $ok = false;
            }
            if ($ok) {
                AuditService::log('pkb', 'ttd', $layanan, $id,
                    "Tanda tangan {$label} #{$id} oleh {$penandatangan}" . ($alasan !== '' ? " — {$alasan}" : ''));
            }
            return redirect($kembali . $sep . 'status=' . ($ok ? 'ttd' : 'error'));
        }

        $statusBaru = (string) $request->input('status', '');
        if (!in_array($statusBaru, ['pending', 'approve', 'reject'], true)) {
            return redirect($kembali . $sep . 'status=invalid');
        }
        if ($statusBaru === 'reject' && $alasan === '') {
            return redirect($kembali . $sep . 'status=alasan_wajib');
        }
        $resetTtd = in_array($statusBaru, ['reject', 'pending'], true);

        try {
            DB::table($layanan)->where('id', $id)->update([
                'status_verifikasi' => $statusBaru,
                'alasan_status'     => $alasan,
                'updated_status_at' => now(),
                'verified_by'       => $username,
                'ditandatangani'    => $resetTtd ? 0 : DB::raw('ditandatangani'),
                'penandatangan'     => $resetTtd ? null : DB::raw('penandatangan'),
            ]);
            $ok = true;
        } catch (\Throwable $e) {
            report($e);
            $ok = false;
        }
        if ($ok) {
            AuditService::log('pkb', 'status', $layanan, $id,
                "Status {$label} #{$id} -> {$statusBaru}" . ($alasan !== '' ? " ({$alasan})" : ''));
        }
        return redirect($kembali . $sep . 'status=' . ($ok ? 'ok' : 'error'));
    }

    /**
     * hapus.php — hapus data PKB terpusat.
     * GET/POST/DELETE ?layanan=<key>&id=<id>&kembali=<redirect>
     * (GET memakai ?csrf_token= token sesi, padanan csrf_verify_request).
     */
    public function hapus(Request $request)
    {
        $layanan = (string) $request->input('layanan', '');
        $id      = (int) $request->input('id', 0);
        $kembali = $this->safeKembali($request->input('kembali'));
        $sep     = str_contains($kembali, '?') ? '&' : '?';

        if (!isset(PkbService::LAYANAN[$layanan]) || $id <= 0) {
            return redirect('/pkb/dashboard?status=invalid');
        }

        // CSRF: POST/DELETE divalidasi middleware; GET memerlukan csrf_token query
        if ($request->isMethod('get')) {
            $token = (string) $request->query('csrf_token', '');
            if ($token === '' || !hash_equals((string) csrf_token(), $token)) {
                abort(419, 'Sesi kedaluwarsa atau token tidak valid. Muat ulang halaman.');
            }
        }

        try {
            DB::table($layanan)->where('id', $id)->delete();
            $ok = true;
        } catch (\Throwable $e) {
            report($e);
            $ok = false;
        }
        if ($ok) {
            AuditService::log('pkb', 'hapus', $layanan, $id, 'Hapus data ' . $layanan);
        }
        return redirect($kembali . $sep . 'status=' . ($ok ? 'deleted' : 'error'));
    }

    /**
     * edit.php — edit data PKB terpusat, menangani 6 layanan.
     * GET  ?layanan=<key>&id=<id>  -> form edit
     * POST ?layanan=<key>&id=<id>  -> update
     */
    public function edit(Request $request)
    {
        $layanan = (string) $request->input('layanan', '');
        $id      = (int) $request->input('id', 0);
        if (!isset(PkbService::LAYANAN_DETAIL[$layanan]) || $id <= 0) {
            return redirect('/pkb/dashboard');
        }
        $tabel = $layanan;
        $kolom = PkbService::LAYANAN_DETAIL[$layanan]['kolom'];
        $label = PkbService::LAYANAN_DETAIL[$layanan]['label'];

        $row = DB::table($tabel)->where('id', $id)->first();
        if (!$row) {
            return redirect('/pkb/dashboard');
        }
        $row = (array) $row;

        $error = null;

        if ($request->isMethod('post') && $request->input('submit') !== null) {
            $nomorKendaraan = PkbService::cleanVehicleCode($request->input('nomor_kendaraan'));
            $nomorUji       = PkbService::cleanVehicleCode($request->input('nomor_uji'));

            // Aturan 1 permohonan per nomor uji dalam 3 bulan (kecuali reject)
            $dup = PkbService::cariAntiDuplikat($nomorUji, $tabel, $id);
            if ($dup !== null) {
                $tgl = date('d-m-Y', strtotime((string) $dup['created_at']));
                $error = "Nomor uji {$nomorUji} sudah memiliki permohonan {$dup['layanan']} berstatus "
                    . strtoupper($dup['status_verifikasi']) . " pada {$tgl}. Data tidak dapat diubah ke nomor uji tersebut (kecuali status sebelumnya REJECT).";
            } else {
                $namaPemilik = strtoupper(trim((string) $request->input('nama_pemilik')));
                $kolomVal    = strtoupper(trim((string) $request->input($kolom)));
                $nomorSurat  = strtoupper(trim((string) $request->input('nomor_surat')));
                $linkGdrive  = trim((string) $request->input('link_file_gdrive'));

                try {
                    DB::table($tabel)->where('id', $id)->update([
                        'nomor_kendaraan' => $nomorKendaraan,
                        'nomor_uji'       => $nomorUji,
                        'nama_pemilik'    => $namaPemilik,
                        $kolom            => $kolomVal,
                        'nomor_surat'     => $nomorSurat,
                        'link_file_gdrive' => $linkGdrive,
                    ]);
                    AuditService::log('pkb', 'edit', $tabel, $id,
                        "Edit {$label} — nomor uji {$nomorUji}");
                    return redirect('/pkb/dashboard?status=updated');
                } catch (\Throwable $e) {
                    report($e);
                    $error = 'Gagal menyimpan perubahan. Coba lagi.';
                }
            }
        }

        return view('pkb.edit', [
            'row'    => $row,
            'label'  => $label,
            'kolom'  => $kolom,
            'layanan' => $layanan,
            'id'     => $id,
            'error'  => $error,
            'activeMenu' => 'pkb',
        ]);
    }
}
