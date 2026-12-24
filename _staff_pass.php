<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$u = App\Models\Admin::where('username', 'user')->first();
if (!$u) { echo "user tidak ada\n"; exit(1); }
file_put_contents(__DIR__ . '/_staff_hash.bak', $u->password);
$u->password = Illuminate\Support\Facades\Hash::make('teststaff123');
$u->save();
echo "password sementara diset untuk user '{$u->username}' (rules={$u->rules})\n";
