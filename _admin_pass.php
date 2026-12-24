<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$u = App\Models\Admin::where('rules', 'Kepala')->first();
file_put_contents(__DIR__ . '/_admin_hash.bak', $u->password);
$u->password = Illuminate\Support\Facades\Hash::make('testadmin123');
$u->save();
echo "password sementara diset untuk '{$u->username}' ({$u->rules})\n";
