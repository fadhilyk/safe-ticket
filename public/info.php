PHP Version: <?= phpversion() ?>
<br>Display Errors: <?= ini_get('display_errors') ?>
<br>Error Reporting: <?= error_reporting() ?>
<br>Server: <?= $_SERVER['SERVER_SOFTWARE'] ?? 'N/A' ?>
