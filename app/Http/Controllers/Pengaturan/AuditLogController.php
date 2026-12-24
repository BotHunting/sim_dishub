<?php

namespace App\Http\Controllers\Pengaturan;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;

/**
 * audit_log.php — viewer audit log (khusus Kepala).
 * Filter: modul, aksi, kata kunci; paginasi 50 baris.
 */
class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $filterModul = trim((string) $request->query('modul', ''));
        $filterAksi  = trim((string) $request->query('aksi', ''));
        $filterQ     = trim((string) $request->query('q', ''));

        $query = AuditLog::query();
        if ($filterModul !== '') {
            $query->where('modul', $filterModul);
        }
        if ($filterAksi !== '') {
            $query->where('aksi', $filterAksi);
        }
        if ($filterQ !== '') {
            $like = '%' . $filterQ . '%';
            $query->where(function ($q) use ($like) {
                $q->where('username', 'like', $like)
                  ->orWhere('ringkasan', 'like', $like)
                  ->orWhere('target_tabel', 'like', $like);
            });
        }

        $total      = (clone $query)->count();
        $rows       = $query->orderByDesc('created_at')->orderByDesc('id')
                          ->paginate(50)->withQueryString();
        $totalSemua = AuditLog::count();

        $opsiModul = AuditLog::select('modul')->distinct()->orderBy('modul')->pluck('modul');
        $opsiAksi  = AuditLog::select('aksi')->distinct()->orderBy('aksi')->pluck('aksi');

        return view('pengaturan.audit-log.index', [
            'rows'          => $rows,
            'total'         => $total,
            'totalSemua'    => $totalSemua,
            'filterModul'   => $filterModul,
            'filterAksi'    => $filterAksi,
            'filterQ'       => $filterQ,
            'opsiModul'     => $opsiModul,
            'opsiAksi'      => $opsiAksi,
            'activeMenu'    => 'sistem-audit',
        ]);
    }
}
