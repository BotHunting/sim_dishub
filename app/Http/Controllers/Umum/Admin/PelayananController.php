<?php

namespace App\Http\Controllers\Umum\Admin;

use App\Http\Controllers\Controller;
use App\Services\AuditService;
use App\Services\TataUsahaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * pelayanan.php + edit_layanan.php + riwayat_pelayanan.php
 * — verifikasi pengajuan layanan masyarakat (tabel pelayananumum).
 */
class PelayananController extends Controller
{
    /** Daftar pelayanan berstatus Pending. */
    public function index()
    {
        $rows = DB::table('pelayananumum')
            ->where('status', 'Pending')
            ->orderByDesc('tanggal')
            ->get();

        return view('umum.admin.pelayanan', [
            'rows'      => $rows,
            'isKepala'  => auth()->user()->rules === 'Kepala',
            'isStaff'   => auth()->user()->rules === 'Staff',
            'activeMenu' => 'tu-pelayanan',
        ]);
    }

    /** Riwayat pelayanan Approved/Rejected per bulan. */
    public function riwayat(Request $request)
    {
        $months = TataUsahaService::bulanUnik('pelayananumum', ['Approved', 'Rejected']);
        $bulan  = TataUsahaService::bulanAktif($request->query('month'), $months);

        $query = DB::table('pelayananumum')
            ->whereIn('status', ['Approved', 'Rejected'])
            ->orderByDesc('tanggal');
        TataUsahaService::applyBulan($query, $bulan);
        $rows = $query->get();

        return view('umum.admin.pelayanan_riwayat', [
            'rows'      => $rows,
            'months'    => $months,
            'bulan'     => $bulan,
            'isKepala'  => auth()->user()->rules === 'Kepala',
            'activeMenu' => 'tu-pelayanan',
        ]);
    }

    /** Form edit layanan (edit_layanan.php). */
    public function edit(int $id)
    {
        $row = DB::table('pelayananumum')->where('id', $id)->first();
        if (! $row) {
            return redirect('/umum/admin/pelayanan')->with('error', 'Data layanan tidak ditemukan.');
        }

        return view('umum.admin.pelayanan_form', [
            'row'        => $row,
            'activeMenu' => 'tu-pelayanan',
        ]);
    }

    /** Simpan perubahan layanan. */
    public function update(Request $request, int $id)
    {
        if (auth()->user()->rules !== 'Kepala') {
            abort(403);
        }
        $row = DB::table('pelayananumum')->where('id', $id)->first();
        if (! $row) {
            return redirect('/umum/admin/pelayanan')->with('error', 'Data layanan tidak ditemukan.');
        }

        $data = $request->validate([
            'tanggal'           => ['nullable', 'date'],
            'nama_layanan'      => ['required', 'string', 'max:255'],
            'deskripsi'         => ['nullable', 'string'],
            'pemohon'           => ['required', 'string', 'max:255'],
            'status'            => ['required', 'in:Pending,Approved,Rejected'],
            'file_google_drive' => ['required', 'url', 'max:255'],
        ]);

        DB::table('pelayananumum')->where('id', $id)->update([
            'tanggal'           => $data['tanggal'] ?? null,
            'nama_layanan'      => $data['nama_layanan'],
            'deskripsi'         => $data['deskripsi'] ?? null,
            'pemohon'           => $data['pemohon'],
            'status'            => $data['status'],
            'file_google_drive' => $data['file_google_drive'],
        ]);

        AuditService::log('umum', 'edit', 'pelayananumum', $id, 'Edit layanan: ' . $data['nama_layanan']);

        return redirect('/umum/admin/pelayanan')->with('success', 'Layanan berhasil diperbarui.');
    }

    /** Hapus data pelayanan (port tu_aksi_hapus — khusus Kepala). */
    public function destroy(Request $request, int $id)
    {
        if (auth()->user()->rules !== 'Kepala') {
            abort(403);
        }
        $deleted = DB::table('pelayananumum')->where('id', $id)->delete();
        if ($deleted) {
            AuditService::log('umum', 'hapus', 'pelayananumum', $id, 'Hapus data pelayananumum');
        }

        $returnUrl = safe_return_url($request->input('return', $request->query('return', '')), '/umum/admin/pelayanan');

        return redirect($returnUrl)->with(
            $deleted ? 'success' : 'error',
            $deleted ? 'Data berhasil dihapus.' : 'Gagal menghapus data.'
        );
    }
}
