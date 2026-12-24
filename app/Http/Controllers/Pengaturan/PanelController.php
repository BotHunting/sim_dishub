<?php

namespace App\Http\Controllers\Pengaturan;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

/**
 * panel.php / edit_admin.php / hapus_admin.php — Manajemen Akun Admin
 * (khusus role Kepala — middleware 'kepala').
 */
class PanelController extends Controller
{
    /** panel.php — statistik + form tambah + daftar akun. */
    public function index()
    {
        $akunList = Admin::orderBy('nama')->get(['id', 'nama', 'nip', 'username', 'rules']);

        $stat = [
            'total'  => $akunList->count(),
            'kepala' => $akunList->where('rules', 'Kepala')->count(),
            'staff'  => $akunList->where('rules', '!=', 'Kepala')->count(),
        ];

        return view('pengaturan.akun.index', [
            'akunList'   => $akunList,
            'stat'       => $stat,
            'currentUser'=> auth()->user()->username,
            'activeMenu' => 'sistem-akun',
        ]);
    }

    /** panel.php POST — tambah akun (password di-hash, username unik). */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'     => ['required', 'string', 'max:100'],
            'nip'      => ['required', 'string', 'max:25'],
            'username' => ['required', 'string', 'max:50', Rule::unique('admin', 'username')],
            'password' => ['required', 'string', 'min:6'],
            'confirm_password' => ['required', 'same:password'],
            'rules'    => ['required', Rule::in(['Staff', 'Kepala'])],
        ], [
            'username.unique'      => 'Username sudah digunakan.',
            'password.min'         => 'Password minimal 6 karakter.',
            'confirm_password.same'=> 'Konfirmasi password tidak cocok.',
            'rules.in'             => 'Pilih role akun.',
        ]);

        $admin = Admin::forceCreate([
            'nip'      => trim($validated['nip']),
            'nama'     => mb_strtoupper(trim($validated['nama']), 'UTF-8'),
            'username' => trim($validated['username']),
            'password' => Hash::make($validated['password']),
            'rules'    => $validated['rules'],
        ]);

        AuditService::log('pengaturan', 'akun_tambah', 'admin', $admin->id,
            "Tambah akun admin {$admin->username} (role {$admin->rules}, NIP {$admin->nip})");

        return redirect()->route('pengaturan.akun')
            ->with('success', "Akun {$admin->username} berhasil ditambahkan.");
    }

    /** edit_admin.php — form edit akun (password baru wajib). */
    public function edit(string $username)
    {
        $admin = Admin::where('username', $username)->firstOrFail();

        return view('pengaturan.akun.edit', [
            'admin'      => $admin,
            'activeMenu' => 'sistem-akun',
        ]);
    }

    /** edit_admin.php POST — update akun. */
    public function update(Request $request, string $username)
    {
        $admin = Admin::where('username', $username)->firstOrFail();

        $validated = $request->validate([
            'nama'     => ['required', 'string', 'max:100'],
            'nip'      => ['required', 'string', 'max:25'],
            'username' => ['required', 'string', 'max:50', Rule::unique('admin', 'username')->ignore($admin->id)],
            'password' => ['required', 'string', 'min:6'],
            'rules'    => ['required', Rule::in(['Staff', 'Kepala'])],
        ], [
            'username.unique' => 'Username sudah digunakan.',
            'password.min'    => 'Password minimal 6 karakter.',
            'rules.in'        => 'Pilih role akun.',
        ]);

        $usernameLama = $admin->username;
        $admin->forceFill([
            'nip'      => trim($validated['nip']),
            'nama'     => mb_strtoupper(trim($validated['nama']), 'UTF-8'),
            'username' => trim($validated['username']),
            'password' => Hash::make($validated['password']),
            'rules'    => $validated['rules'],
        ])->save();

        AuditService::log('pengaturan', 'akun_edit', 'admin', $admin->id,
            "Edit akun {$usernameLama} -> username {$admin->username}, role {$admin->rules}");

        // Session guard Laravel membaca user via id — perubahan username
        // otomatis terbawa; tidak perlu update $_SESSION seperti kode lama.

        return redirect()->route('pengaturan.akun')
            ->with('success', 'Akun berhasil diperbarui.');
    }

    /** hapus_admin.php GET — halaman konfirmasi hapus. */
    public function confirmDelete(string $username)
    {
        $admin = Admin::where('username', $username)->firstOrFail();

        if ($username === auth()->user()->username) {
            return redirect()->route('pengaturan.akun')
                ->with('error', 'Tidak bisa menghapus akun sendiri.');
        }

        return view('pengaturan.akun.hapus', [
            'admin'      => $admin,
            'activeMenu' => 'sistem-akun',
        ]);
    }

    /** hapus_admin.php POST — hapus akun (dilarang hapus diri sendiri). */
    public function destroy(string $username)
    {
        if ($username === auth()->user()->username) {
            return redirect()->route('pengaturan.akun')
                ->with('error', 'Tidak bisa menghapus akun sendiri.');
        }

        $admin = Admin::where('username', $username)->firstOrFail();
        $admin->delete();

        AuditService::log('pengaturan', 'akun_hapus', 'admin', $admin->id,
            "Hapus akun admin {$username}");

        return redirect()->route('pengaturan.akun')
            ->with('success', "Admin {$username} berhasil dihapus.");
    }
}
