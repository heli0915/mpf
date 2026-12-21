<?php
declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

$env = getenv('MPF_ENV') ?: 'Local';
$appName = getenv('MPF_APP') ?: 'DefaultApp';

$daemon = new Mpf\Daemon($env, $appName);
$daemon();
