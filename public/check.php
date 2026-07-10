<?php
echo 'check.php running from: ' . __DIR__ . '<br><br>';

$paths = [
    '../.env' => '.env',
    '../vendor/autoload.php' => 'vendor/autoload.php',
    '../public/index.php' => 'public/index.php',
    '../public/.htaccess' => 'public/.htaccess',
    '../vendor/composer/platform_check.php' => 'platform_check.php',
    '../.htaccess' => 'root .htaccess',
    '../artisan' => 'artisan',
];

foreach ($paths as $path => $label) {
    $full = __DIR__ . '/' . $path;
    $real = realpath($full);
    echo "$label: ";
    if ($real && file_exists($real)) {
        echo 'OK - ' . $real . '<br>';
    } else {
        echo 'MISSING - checked: ' . $full . '<br>';
    }
}
