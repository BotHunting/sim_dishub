<?php

namespace App\Http\Controllers\Pengaturan;

use App\Http\Controllers\Controller;
use App\Models\PengaturanInstansi;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Manajemen Identitas Website & Instansi (white-label multi-daerah).
 * Single row pengaturan_instansi id=1 — khusus Kepala.
 */
class IdentitasController extends Controller
{
    private const ZONA_WAKTU = ['Asia/Jakarta', 'Asia/Makassar', 'Asia/Jayapura'];

    public function edit()
    {
        return view('pengaturan.identitas', [
            'instansi'   => PengaturanInstansi::current(),
            'zonaList'   => self::ZONA_WAKTU,
            'activeMenu' => 'sistem-identitas',
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'nama_singkat' => 'required|string|max:100',
            'nama_dinas'   => 'required|string|max:150',
            'nama_pemda'   => 'nullable|string|max:150',
            'nama_daerah'  => 'required|string|max:100',
            'tagline_hero' => 'nullable|string|max:500',
            'visi_singkat' => 'nullable|string|max:500',
            'alamat'       => 'nullable|string|max:255',
            'kode_pos'     => 'nullable|string|max:10',
            'telepon'      => 'nullable|string|max:30',
            'email'        => 'nullable|email|max:100',
            'website'      => 'nullable|url|max:150',
            'zona_waktu'   => 'required|in:' . implode(',', self::ZONA_WAKTU),
            'nama_kepala'  => 'nullable|string|max:150',
            'nip_kepala'   => 'nullable|string|max:50',
            'logo'         => 'nullable|file|mimes:png,jpg,jpeg,webp,ico|max:2048',
            'favicon'      => 'nullable|file|mimes:png,jpg,jpeg,webp,ico|max:2048',
        ]);

        $instansi = PengaturanInstansi::current();

        foreach (['logo' => 'logo_path', 'favicon' => 'favicon_path'] as $field => $kolom) {
            if ($request->hasFile($field)) {
                $baru = $this->simpanUpload($request->file($field));
                $this->hapusFileLama($instansi->{$kolom});
                $data[$kolom] = $baru;
            }
            unset($data[$field]);
        }

        $data['updated_by'] = $request->user()->username ?? '-';
        $data['updated_at'] = now();

        PengaturanInstansi::updateOrCreate(['id' => 1], $data);
        PengaturanInstansi::clearCache();

        AuditService::log('pengaturan', 'update-identitas', 'pengaturan_instansi', 1,
            'Identitas instansi diperbarui: ' . ($data['nama_singkat'] ?? '-') . ', zona: ' . ($data['zona_waktu'] ?? '-'));

        return redirect('/pengaturan/identitas')->with('flash_success', 'Identitas website berhasil disimpan.');
    }

    /** Kembalikan seluruh pengaturan ke nilai default & hapus logo/favicon kustom. */
    public function reset(Request $request)
    {
        $instansi = PengaturanInstansi::current();
        $this->hapusFileLama($instansi->logo_path);
        $this->hapusFileLama($instansi->favicon_path);

        PengaturanInstansi::updateOrCreate(['id' => 1], array_merge(
            PengaturanInstansi::DEFAULTS,
            ['updated_by' => $request->user()->username ?? '-', 'updated_at' => now()]
        ));
        PengaturanInstansi::clearCache();

        AuditService::log('pengaturan', 'reset-identitas', 'pengaturan_instansi', 1,
            'Identitas instansi dikembalikan ke default');

        return redirect('/pengaturan/identitas')->with('flash_success', 'Identitas website dikembalikan ke pengaturan default.');
    }

    private function simpanUpload($file): string
    {
        $dir = public_path('uploads/instansi');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $nama = Str::random(24) . '.' . strtolower($file->getClientOriginalExtension());
        $file->move($dir, $nama);

        return 'uploads/instansi/' . $nama;
    }

    private function hapusFileLama(?string $path): void
    {
        if ($path && str_starts_with($path, 'uploads/instansi/')) {
            $full = public_path($path);
            if (is_file($full)) {
                @unlink($full);
            }
        }
    }
}
