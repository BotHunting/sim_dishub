<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    protected $table = 'audit_log';

    public $timestamps = false;

    protected $fillable = [
        'user_id', 'username', 'role', 'modul', 'aksi',
        'target_tabel', 'target_id', 'ringkasan', 'ip_address', 'created_at',
    ];
}
