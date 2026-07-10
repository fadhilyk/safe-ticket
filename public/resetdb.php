<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

try {
    // Drop all tables
    $tables = DB::select('SHOW TABLES');
    DB::statement('SET FOREIGN_KEY_CHECKS = 0');
    foreach ($tables as $table) {
        $tableName = reset($table);
        DB::statement("DROP TABLE IF EXISTS `$tableName`");
        echo "Dropped: $tableName<br>";
    }
    DB::statement('SET FOREIGN_KEY_CHECKS = 1');
    echo '<br>All tables dropped. <a href="/deploy/run">Lanjut deploy</a>';
} catch (Throwable $e) {
    echo 'Error: ' . $e->getMessage();
}
