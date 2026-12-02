<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();
$u = App\Models\User::where('email', 'admin@megashree.com')->first();
echo "Password hash: " . $u->password . PHP_EOL;
echo "Check password123: " . (password_verify('password123', $u->password) ? 'YES' : 'NO') . PHP_EOL;