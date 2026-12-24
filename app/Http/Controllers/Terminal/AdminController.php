<?php

namespace App\Http\Controllers\Terminal;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Port dari modules/terminal/hapus_admin.php — hapus akun admin (wajib Kepala).
 * File lama redirect ke tambah_admin.php yang tidak ada; dialihkan ke
 * halaman manajemen akun (/pengaturan/akun).
 */
class AdminController extends Controller
{
    public function hapusAdmin(Request $request)
    {
        if ($request->isMethod('get')
            && !hash_equals((string) csrf_token(), (string) $request->query('csrf_token', ''))) {
            abort(419);
        }

        $id = (int) $request->input('id', $request->query('id', 0));

        if ($id > 0) {
            $admin = Admin::find($id);
            $ok    = $admin ? DB::table('admin')->where('id', $id)->delete() > 0 : false;

            if ($ok) {
                AuditService::log('terminal', 'hapus', 'admin', $id,
                    'Username: ' . ($admin->username ?? '-'));
                session()->flash('flash_success', 'Akun admin berhasil dihapus.');
            } else {
                session()->flash('flash_error', 'Gagal menghapus data.');
            }
        }

        return redirect('/pengaturan/akun');
    }
}
