<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
echo '<pre>';

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$cmds = [
    'key:generate' => ['--force' => true],
    'migrate' => ['--force' => true],
    'db:seed' => ['--force' => true],
];

foreach ($cmds as $cmd => $params) {
    echo "--- $cmd ---\n";
    try {
        Artisan::call($cmd, $params);
        echo Artisan::output();
    } catch (Throwable $e) {
        echo 'ERROR: ' . $e->getMessage() . "\n";
    }
}

echo "\nAPP_KEY: " . (env('APP_KEY') ? 'SET' : 'EMPTY');
echo "\nDone! Hapus file setup.php dan deploy route setelah ini.";
