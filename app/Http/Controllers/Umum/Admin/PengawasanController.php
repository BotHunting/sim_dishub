<?php

namespace App\Http\Controllers\Umum\Admin;

use App\Http\Controllers\Controller;
use App\Services\AuditService;
use App\Services\TataUsahaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * pengawasan.php + tambah_pengawasan.php + edit_pengawasan.php + riwayat_spt.php
 * — Surat Perintah Tugas & pengawasan (tabel pengawasan).
 */
class PengawasanController extends Controller
{
    /** Daftar SPT Pending/Rejected. */
    public function index()
    {
        $rows = DB::table('pengawasan')
            ->whereIn('status', ['Pending', 'Rejected'])
            ->orderByDesc('tanggal')
            ->get();

        return view('umum.admin.pengawasan', [
            'rows'       => $rows,
            'isStaff'    => auth()->user()->rules === 'Staff',
            'activeMenu' => 'tu-spt',
        ]);
    }

    /** Riwayat SPT Approved per bulan. */
    public function riwayat(Request $request)
    {
        $months = TataUsahaService::bulanUnik('pengawasan', ['Approved']);
        $bulan  = TataUsahaService::bulanAktif($request->query('month'), $months);

        $query = DB::table('pengawasan')->where('status', 'Approved')->orderByDesc('tanggal');
        TataUsahaService::applyBulan($query, $bulan);
        $rows = $query->get();

        return view('umum.admin.pengawasan_riwayat', [
            'rows'       => $rows,
            'months'     => $months,
            'bulan'      => $bulan,
            'isStaff'    => auth()->user()->rules === 'Staff',
            'activeMenu' => 'tu-spt',
        ]);
    }

    /** Form tambah SPT (tambah_pengawasan.php). */
    public function create()
    {
        return view('umum.admin.pengawasan_form', [
            'item'       => null,
            'activeMenu' => 'tu-spt',
        ]);
    }

    /** Simpan SPT baru. */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nomor_surat'       => ['required', 'string', 'max:255'],
            'jenis_pengawasan'  => ['required', 'string', 'max:255'],
            'tanggal'           => ['required', 'date'],
            'deskripsi'         => ['required', 'string'],
            'status'            => ['required', 'in:Pending,Approved,Rejected'],
            'file_google_drive' => ['required', 'url', 'max:255'],
        ]);

        $id = DB::table('pengawasan')->insertGetId($data);

        AuditService::log('umum', 'tambah', 'pengawasan', $id, 'Tambah SPT/pengawasan');

        return redirect('/umum/admin/pengawasan')->with('success', 'SPT berhasil ditambahkan.');
    }

    /** Form edit SPT (edit_pengawasan.php). */
    public function edit(int $id)
    {
        $item = DB::table('pengawasan')->where('id', $id)->first();
        if (! $item) {
            return redirect('/umum/admin/pengawasan')->with('error', 'Data pengawasan tidak ditemukan.');
        }

        return view('umum.admin.pengawasan_form', [
            'item'       => $item,
            'activeMenu' => 'tu-spt',
        ]);
    }

    /** Simpan perubahan SPT. */
    public function update(Request $request, int $id)
    {
        $item = DB::table('pengawasan')->where('id', $id)->first();
        if (! $item) {
            return redirect('/umum/admin/pengawasan')->with('error', 'Data pengawasan tidak ditemukan.');
        }

        $data = $request->validate([
            'nomor_surat'       => ['required', 'string', 'max:255'],
            'jenis_pengawasan'  => ['required', 'string', 'max:255'],
            'tanggal'           => ['required', 'date'],
            'deskripsi'         => ['required', 'string'],
            'status'            => ['required', 'in:Pending,Approved,Rejected'],
            'file_google_drive' => ['nullable', 'url', 'max:255'],
        ]);

        // Pertahankan link lama bila dikosongkan (perilaku lama)
        if (($data['file_google_drive'] ?? '') === '') {
            unset($data['file_google_drive']);
        }

        DB::table('pengawasan')->where('id', $id)->update($data);

        AuditService::log('umum', 'edit', 'pengawasan', $id, 'Edit SPT/pengawasan');

        return redirect('/umum/admin/pengawasan')->with('success', 'Data pengawasan berhasil diperbarui.');
    }

    /** Hapus SPT. */
    public function destroy(Request $request, int $id)
    {
        if (auth()->user()->rules === 'Staff') {
            abort(403);
        }
        $deleted = DB::table('pengawasan')->where('id', $id)->delete();
        if ($deleted) {
            AuditService::log('umum', 'hapus', 'pengawasan', $id, 'Hapus data pengawasan');
        }

        $returnUrl = safe_return_url($request->input('return', $request->query('return', '')), '/umum/admin/pengawasan');

        return redirect($returnUrl)->with(
            $deleted ? 'success' : 'error',
            $deleted ? 'Data berhasil dihapus.' : 'Gagal menghapus data.'
        );
    }
}
