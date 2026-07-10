<?php
echo 'test.php OK<br>';
echo 'Storage writable: ' . (is_writable(__DIR__ . '/storage') ? 'YES' : 'NO') . '<br>';
echo 'Cache writable: ' . (is_writable(__DIR__ . '/bootstrap/cache') ? 'YES' : 'NO') . '<br>';
echo 'env exists: ' . (file_exists(__DIR__ . '/.env') ? 'YES' : 'NO') . '<br>';
echo 'env readable: ' . (is_readable(__DIR__ . '/.env') ? 'YES' : 'NO') . '<br>';
echo 'vendor exists: ' . (file_exists(__DIR__ . '/vendor/autoload.php') ? 'YES' : 'NO') . '<br>';
echo 'public/index.php: ' . (file_exists(__DIR__ . '/public/index.php') ? 'YES' : 'NO') . '<br>';
echo 'public/.htaccess: ' . (file_exists(__DIR__ . '/public/.htaccess') ? 'YES' : 'NO');
