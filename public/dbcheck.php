<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require __DIR__ . '/../vendor/autoload.php';

try {
    $app = require_once __DIR__ . '/../bootstrap/app.php';
    $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
    
    echo 'APP_KEY: ' . (env('APP_KEY') ? substr(env('APP_KEY'), 0, 10) . '...' : 'EMPTY') . '<br>';
    echo 'DB_HOST: ' . env('DB_HOST') . '<br>';
    echo 'DB_DATABASE: ' . env('DB_DATABASE') . '<br>';
    echo 'DB_USERNAME: ' . env('DB_USERNAME') . '<br>';
    
    try {
        DB::connection()->getPdo();
        echo 'DB_CONNECTION: OK';
    } catch (Throwable $e) {
        echo 'DB_ERROR: ' . $e->getMessage();
    }
} catch (Throwable $e) {
    echo 'BOOT_ERROR: ' . get_class($e) . ': ' . $e->getMessage() . '<br>';
    echo 'In: ' . $e->getFile() . ':' . $e->getLine();
}
