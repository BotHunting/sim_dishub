<?php

namespace App\Http\Controllers\Umum\Admin;

use App\Http\Controllers\Controller;
use App\Services\AuditService;
use App\Services\TataUsahaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * disposisi.php + tambah_disposisi.php + edit_disposisi.php + riwayat_disposisi.php
 * — disposisi & surat internal (tabel disposisi).
 */
class DisposisiController extends Controller
{
    /** Opsi pengirim/penerima = daftar nama seksi. */
    private function seksiOptions(): array
    {
        return DB::table('seksi')->orderBy('nama_seksi')->pluck('nama_seksi')->all();
    }

    /** Daftar disposisi Pending/Rejected. */
    public function index()
    {
        $rows = DB::table('disposisi')
            ->whereIn('status', ['Pending', 'Rejected'])
            ->orderByDesc('tanggal')
            ->get();

        return view('umum.admin.disposisi', [
            'rows'       => $rows,
            'isStaff'    => auth()->user()->rules === 'Staff',
            'activeMenu' => 'tu-surat',
        ]);
    }

    /** Riwayat disposisi Approved per bulan. */
    public function riwayat(Request $request)
    {
        $months = TataUsahaService::bulanUnik('disposisi', ['Approved']);
        $bulan  = TataUsahaService::bulanAktif($request->query('month'), $months);

        $query = DB::table('disposisi')->where('status', 'Approved')->orderByDesc('tanggal');
        TataUsahaService::applyBulan($query, $bulan);
        $rows = $query->get();

        return view('umum.admin.disposisi_riwayat', [
            'rows'       => $rows,
            'months'     => $months,
            'bulan'      => $bulan,
            'isStaff'    => auth()->user()->rules === 'Staff',
            'activeMenu' => 'tu-surat',
        ]);
    }

    /** Form tambah disposisi (tambah_disposisi.php). */
    public function create()
    {
        return view('umum.admin.disposisi_form', [
            'item'       => null,
            'seksiOptions' => $this->seksiOptions(),
            'activeMenu' => 'tu-surat',
        ]);
    }

    /** Simpan disposisi baru. */
    public function store(Request $request)
    {
        $data = $request->validate([
            'tanggal'           => ['required', 'date'],
            'pengirim'          => ['required', 'string', 'max:255'],
            'penerima'          => ['required', 'string', 'max:255'],
            'judul'             => ['required', 'string', 'max:255'],
            'isi'               => ['required', 'string'],
            'file_google_drive' => ['required', 'url', 'max:255'],
        ]);

        $id = DB::table('disposisi')->insertGetId($data + ['status' => 'Pending']);

        AuditService::log('umum', 'tambah', 'disposisi', $id, "Tambah disposisi: {$data['judul']}");

        return redirect('/umum/admin/disposisi')->with('success', 'Disposisi berhasil ditambahkan.');
    }

    /** Form edit disposisi (edit_disposisi.php). */
    public function edit(int $id)
    {
        $item = DB::table('disposisi')->where('id', $id)->first();
        if (! $item) {
            return redirect('/umum/admin/disposisi')->with('error', 'Data disposisi tidak ditemukan.');
        }

        return view('umum.admin.disposisi_form', [
            'item'         => $item,
            'seksiOptions' => $this->seksiOptions(),
            'activeMenu'   => 'tu-surat',
        ]);
    }

    /** Simpan perubahan disposisi. */
    public function update(Request $request, int $id)
    {
        $item = DB::table('disposisi')->where('id', $id)->first();
        if (! $item) {
            return redirect('/umum/admin/disposisi')->with('error', 'Data disposisi tidak ditemukan.');
        }

        $data = $request->validate([
            'tanggal'           => ['required', 'date'],
            'pengirim'          => ['nullable', 'string', 'max:255'],
            'penerima'          => ['nullable', 'string', 'max:255'],
            'judul'             => ['required', 'string', 'max:255'],
            'isi'               => ['nullable', 'string'],
            'status'            => ['required', 'in:Pending,Approved,Rejected'],
            'file_google_drive' => ['nullable', 'url', 'max:255'],
        ]);

        // Pertahankan link lama bila field dikosongkan (perilaku lama)
        if (($data['file_google_drive'] ?? '') === '') {
            unset($data['file_google_drive']);
        }

        DB::table('disposisi')->where('id', $id)->update($data);

        AuditService::log('umum', 'edit', 'disposisi', $id, "Edit disposisi: {$data['judul']}");

        return redirect('/umum/admin/disposisi')->with('success', 'Disposisi berhasil diperbarui.');
    }

    /** Hapus disposisi. */
    public function destroy(Request $request, int $id)
    {
        if (auth()->user()->rules === 'Staff') {
            abort(403);
        }
        $deleted = DB::table('disposisi')->where('id', $id)->delete();
        if ($deleted) {
            AuditService::log('umum', 'hapus', 'disposisi', $id, 'Hapus data disposisi');
        }

        $returnUrl = safe_return_url($request->input('return', $request->query('return', '')), '/umum/admin/disposisi');

        return redirect($returnUrl)->with(
            $deleted ? 'success' : 'error',
            $deleted ? 'Data berhasil dihapus.' : 'Gagal menghapus data.'
        );
    }
}
