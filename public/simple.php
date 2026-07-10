<?php
echo 'Step 1: before autoload<br>';
require __DIR__ . '/../vendor/autoload.php';
echo 'Step 2: after autoload<br>';
$app = require_once __DIR__ . '/../bootstrap/app.php';
echo 'Step 3: after bootstrap<br>';
