<?php
declare(strict_types=1);

$bootstrap = require dirname(__DIR__) . '/bootstrap/app.php';

$cronjob = new Mpf\Cronjob($bootstrap['env'], $bootstrap['name']);
$cronjob();
