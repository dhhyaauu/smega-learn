<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$admin = \App\Models\User::where('role', 'admin')->first();
$guruBK = \App\Models\User::where('role', 'guru_bk')->count();

echo 'Total Users: ' . \App\Models\User::count() . PHP_EOL;
echo 'Admin: ' . ($admin ? $admin->email : 'none') . PHP_EOL;
echo 'Guru BK: ' . $guruBK . PHP_EOL;
