<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

try {
    $response = $kernel->handle(
        $request = Illuminate\Http\Request::capture()
    );
    echo 'App OK';
} catch (Throwable $e) {
    echo '<h2>Error: ' . get_class($e) . '</h2>';
    echo '<p>' . $e->getMessage() . '</p>';
    echo '<h3>File: ' . $e->getFile() . ':' . $e->getLine() . '</h3>';
    echo '<pre>' . $e->getTraceAsString() . '</pre>';
}
