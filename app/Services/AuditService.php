<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;

/**
 * Pencatat audit aktivitas — port dari core/Audit.php (sim_audit_log).
 */
class AuditService
{
    public static function log(string $modul, string $aksi, ?string $targetTabel = null, ?int $targetId = null, ?string $ringkasan = null): void
    {
        try {
            $user = Auth::user();
            AuditLog::create([
                'user_id'      => $user?->id,
                'username'     => $user?->username ?? 'sistem',
                'role'         => $user?->rules ?? '-',
                'modul'        => $modul,
                'aksi'         => $aksi,
                'target_tabel' => $targetTabel,
                'target_id'    => $targetId,
                'ringkasan'    => $ringkasan,
                'ip_address'   => request()->ip(),
                'created_at'   => now(),
            ]);
        } catch (\Throwable $e) {
            // Audit tidak boleh menggagalkan proses utama
            report($e);
        }
    }
}
