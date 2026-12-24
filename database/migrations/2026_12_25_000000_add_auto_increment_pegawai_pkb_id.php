<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Tabel pegawai_pkb dibuat tanpa AUTO_INCREMENT/PRIMARY KEY sehingga
 * INSERT tanpa id gagal (SQLSTATE 1364). Id existing unik (1..11) —
 * aman dijadikan PRIMARY KEY + AUTO_INCREMENT.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE pegawai_pkb MODIFY id INT NOT NULL AUTO_INCREMENT PRIMARY KEY');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE pegawai_pkb DROP PRIMARY KEY, MODIFY id INT NOT NULL');
    }
};
