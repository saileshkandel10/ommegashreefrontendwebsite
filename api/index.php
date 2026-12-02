<?php

use Illuminate\Support\Facades\Artisan;

if (!is_dir('/tmp/views')) {
    mkdir('/tmp/views', 0755, true);
}

if (!is_dir('/tmp/storage')) {
    mkdir('/tmp/storage', 0755, true);
}

// Ensure database exists and run migrations
$dbPath = getenv('DB_DATABASE') ?: '/tmp/database.sqlite';
if (!file_exists($dbPath)) {
    touch($dbPath);
    // Run migrations
    require __DIR__ . '/../vendor/autoload.php';
    $app = require __DIR__ . '/../bootstrap/app.php';
    $kernel = $app->make('Illuminate\Contracts\Console\Kernel');
    $kernel->bootstrap();
    Artisan::call('migrate', ['--force' => true, '--path' => 'database/migrations']);
}

require __DIR__ . '/../public/index.php';
