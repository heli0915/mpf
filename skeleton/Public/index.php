<?php
declare(strict_types=1);

$bootstrap = require dirname(__DIR__) . '/bootstrap/app.php';

$web = new Mpf\Web($bootstrap['env'], $bootstrap['name'], 'web');
$web();
