<?php
$dirs = [
    __DIR__ . '/../storage',
    __DIR__ . '/../storage/logs',
    __DIR__ . '/../storage/framework',
    __DIR__ . '/../storage/framework/cache',
    __DIR__ . '/../storage/framework/sessions',
    __DIR__ . '/../storage/framework/views',
    __DIR__ . '/../bootstrap/cache',
];

foreach ($dirs as $dir) {
    $real = realpath($dir);
    if ($real) {
        $old = fileperms($real) & 0777;
        chmod($real, 0777);
        $new = fileperms($real) & 0777;
        echo basename(dirname($real)) . '/' . basename($real) . ": $old → $new<br>";
    } else {
        echo "NOT FOUND: $dir<br>";
    }
}
