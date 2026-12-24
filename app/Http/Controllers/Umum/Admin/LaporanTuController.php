<?php

namespace App\Http\Controllers\Umum\Admin;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use App\Models\Pegawai;
use App\Models\Pengelolaan;
use App\Services\AuditService;
use App\Services\TataUsahaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanTuController extends Controller
{
    /** URL kembali yang aman — hanya path lokal, fallback ke default. */
    private function safeReturn(Request $request, string $default): string
    {
        $ret = (string) ($request->query('return') ?? $request->input('return') ?? '');
        if ($ret !== '' && str_starts_with($ret, '/') && ! str_starts_with($ret, '//') && ! str_contains($ret, '..')) {
            return $ret;
        }
        return $default;
    }

    // ── Daftar laporan (laporan.php) + ekspor CSV (?ekspor=csv) ──────────
    public function laporan(Request $request)
    {
        if ($request->query('aksi') === 'hapus') {
            abort_unless(hash_equals(csrf_token(), (string) $request->query('csrf_token')), 419);
            $id = (int) $request->query('id');
            $row = Laporan::find($id);
            $ok = false;
            if ($row) {
                $ok = (bool) $row->delete();
                if ($ok) {
                    AuditService::log('umum', 'hapus', 'laporan', $id, 'Hapus data laporan');
                }
            }
            session()->flash($ok ? 'flash_success' : 'flash_error', $ok
                ? 'Data berhasil dihapus.'
                : 'Gagal menghapus data.');

            return redirect('/umum/admin/laporan');
        }

        $query = Laporan::where('status', '!=', 'Approved')->orderByDesc('tanggal');

        if ($request->query('ekspor') === 'csv') {
            return $this->eksporCsv($query->get());
        }

        $rows = $query->paginate(15)->appends($request->query());

        return view('umum.admin.laporan', [
            'rows'       => $rows,
            'isStaff'    => auth()->user()->rules === 'Staff',
            'activeMenu' => 'tu-laporan',
            'pageTitle'  => 'Laporan Tata Usaha',
        ]);
    }

    /** Ekspor CSV — anti formula-injection + UTF-8 BOM + text/csv. */
    private function eksporCsv($rows): StreamedResponse
    {
        $namaFile = 'laporan_tu_' . date('Ymd_His') . '.csv';
        $header   = ['Nomor Surat', 'Tanggal', 'Jenis Laporan', 'Isi', 'Status', 'Link Lampiran'];

        return response()->streamDownload(function () use ($rows, $header) {
            $out = fopen('php://output', 'w');
            // UTF-8 BOM agar Excel membaca UTF-8 dengan benar
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, $header);
            foreach ($rows as $r) {
                fputcsv($out, array_map([$this, 'csvCell'], [
                    $r->nomor_surat ?? '',
                    $r->tanggal ?? '',
                    $r->jenis_laporan ?? '',
                    $r->isi ?? '',
                    $r->status ?? '',
                    $r->file_google_drive ?? '',
                ]));
            }
            fclose($out);
        }, $namaFile, [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $namaFile . '"',
        ]);
    }

    /** Anti formula-injection: awali sel yang diawali =,+,-,@ dengan '. */
    private function csvCell($value): string
    {
        $v = (string) $value;
        if ($v !== '' && in_array($v[0], ['=', '+', '-', '@'], true)) {
            return "'" . $v;
        }
        return $v;
    }

    // ── Tambah laporan (tambah_laporan.php) ──────────────────────────────
    public function tambahLaporan(Request $request)
    {
        $old   = $request->only(['nomor_surat', 'tanggal', 'jenis_laporan', 'isi', 'status', 'file_google_drive']);
        $error = '';

        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'nomor_surat'       => 'required|string|max:255',
                'tanggal'           => 'required|date',
                'jenis_laporan'     => 'required|in:Harian,Mingguan,Bulanan,Tahunan',
                'isi'               => 'required|string',
                'status'            => 'required|in:Pending,Approved,Rejected',
                'file_google_drive' => 'required|url|max:255',
            ]);

            if ($validator->fails()) {
                $error = $validator->errors()->first();
            } else {
                $laporan = new Laporan;
                $laporan->forceFill([
                    'nomor_surat'       => trim((string) $request->input('nomor_surat')),
                    'tanggal'           => $request->input('tanggal'),
                    'jenis_laporan'     => $request->input('jenis_laporan'),
                    'isi'               => trim((string) $request->input('isi')),
                    'status'            => $request->input('status'),
                    'file_google_drive' => trim((string) $request->input('file_google_drive')),
                ])->save();

                AuditService::log('umum', 'tambah', 'laporan', $laporan->id, 'Tambah laporan TU');
                session()->flash('flash_success', 'Laporan berhasil ditambahkan.');

                return redirect('/umum/admin/laporan');
            }
            $old = $request->only(array_keys($old));
        }

        return view('umum.admin.tambah_laporan', [
            'error'      => $error,
            'old'        => $old,
            'activeMenu' => 'tu-laporan',
            'pageTitle'  => 'Tambah Laporan',
        ]);
    }

    // ── Edit laporan (edit_laporan.php) ──────────────────────────────────
    public function editLaporan(Request $request)
    {
        $id   = (int) ($request->query('id') ?? $request->input('id') ?? 0);
        $row  = Laporan::find($id);
        if (! $row) {
            return redirect('/umum/admin/laporan');
        }

        $error = '';
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'tanggal'           => 'required|date',
                'nomor_surat'       => 'required|string|max:255',
                'jenis_laporan'     => 'required|in:Harian,Mingguan,Bulanan,Tahunan',
                'isi'               => 'required|string',
                'status'            => 'required|in:Pending,Approved,Rejected',
                'file_google_drive' => 'nullable|url|max:255',
            ]);

            if ($validator->fails()) {
                $error = $validator->errors()->first();
            } else {
                $fileDrive = trim((string) $request->input('file_google_drive'));
                if ($fileDrive === '') {
                    $fileDrive = $row->file_google_drive; // pertahankan link lama
                }

                $row->forceFill([
                    'tanggal'           => $request->input('tanggal'),
                    'nomor_surat'       => trim((string) $request->input('nomor_surat')),
                    'jenis_laporan'     => $request->input('jenis_laporan'),
                    'isi'               => trim((string) $request->input('isi')),
                    'status'            => $request->input('status'),
                    'file_google_drive' => $fileDrive,
                ])->save();

                AuditService::log('umum', 'edit', 'laporan', $id, 'Edit laporan TU');
                session()->flash('flash_success', 'Laporan berhasil diperbarui.');

                return redirect('/umum/admin/laporan');
            }
        }

        return view('umum.admin.edit_laporan', [
            'row'        => $row,
            'error'      => $error,
            'activeMenu' => 'tu-laporan',
            'pageTitle'  => 'Edit Laporan',
        ]);
    }

    // ── Laporan inventaris per rentang tahun (laporan_inventaris.php) ────
    public function laporanInventaris(Request $request)
    {
        $returnUrl = $this->safeReturn($request, '/umum/admin/pengelolaan');
        $tahun     = Pengelolaan::select('tahun')->distinct()->orderByDesc('tahun')->pluck('tahun');
        $pegawai   = Pegawai::orderBy('nama')->get(['id', 'nama', 'pangkat', 'nip', 'jabatan']);

        $laporan = null;
        $pembuat = null;
        $start   = null;
        $end     = null;

        if ($request->isMethod('post') && $request->has('tampilkan_periode')) {
            $start = (int) $request->input('start_date', 0);
            $end   = (int) $request->input('end_date', 0);
            $pid   = (int) $request->input('pembuat_laporan', 0);

            $laporan = Pengelolaan::whereBetween('tahun', [$start, $end])
                ->orderByDesc('tahun')
                ->orderBy('nama_barang')
                ->get();

            $pembuat = $pegawai->firstWhere('id', $pid);
        }

        return view('umum.admin.laporan_inventaris', [
            'tahun'      => $tahun,
            'pegawai'    => $pegawai,
            'laporan'    => $laporan,
            'pembuat'    => $pembuat,
            'start'      => $start,
            'end'        => $end,
            'returnUrl'  => $returnUrl,
            'activeMenu' => 'tu-laporan',
            'pageTitle'  => 'Laporan Inventaris',
        ]);
    }

    // ── Cetak laporan inventaris (cetak_inventaris.php) ──────────────────
    public function cetakInventaris(Request $request)
    {
        $start    = trim((string) $request->input('start_date', ''));
        $end      = trim((string) $request->input('end_date', ''));
        $jabatan  = trim((string) $request->input('jabatan', ''));
        $nama     = trim((string) $request->input('nama', ''));
        $pangkat  = trim((string) $request->input('pangkat', ''));
        $nip      = trim((string) $request->input('nip', ''));
        $laporan  = [];

        if ($request->isMethod('post') && $start !== '' && $end !== '') {
            $laporan = Pengelolaan::whereBetween('tahun', [(int) $start, (int) $end])->get();
        }

        return view('umum.admin.cetak_inventaris', [
            'laporan' => $laporan,
            'periode' => $start . ' - ' . $end,
            'jabatan' => $jabatan,
            'nama'    => $nama,
            'pangkat' => $pangkat,
            'nip'     => $nip,
        ]);
    }

    /** Riwayat laporan berstatus Approved per bulan (riwayat_laporan.php). */
    public function riwayatLaporan(Request $request)
    {
        $months = TataUsahaService::bulanUnik('laporan', ['Approved']);
        $bulan  = TataUsahaService::bulanAktif($request->query('month'), $months);

        $query = DB::table('laporan')->where('status', 'Approved')->orderByDesc('tanggal');
        TataUsahaService::applyBulan($query, $bulan);
        $rows = $query->get();

        return view('umum.admin.laporan_riwayat', [
            'rows'       => $rows,
            'months'     => $months,
            'bulan'      => $bulan,
            'isStaff'    => auth()->user()->rules === 'Staff',
            'activeMenu' => 'tu-laporan',
        ]);
    }
}
