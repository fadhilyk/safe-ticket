<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

try {
    $code = 'base64:' . base64_encode(random_bytes(32));
    
    $envPath = __DIR__ . '/../.env';
    $env = file_get_contents($envPath);
    $env = preg_replace('/^APP_KEY=.*/m', "APP_KEY=$code", $env);
    file_put_contents($envPath, $env);
    
    echo "APP_KEY generated and saved!<br>";
    echo "Key: $code<br>";
    echo '<a href="/deploy/run">Lanjut ke deploy</a>';
} catch (Throwable $e) {
    echo 'Error: ' . $e->getMessage();
}
