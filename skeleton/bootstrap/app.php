<?php
declare(strict_types=1);

/**
 * 应用统一引导：加载 Composer autoload、.env、项目根路径
 * 用户无需修改此文件
 */
$basePath = dirname(__DIR__);

require $basePath . '/vendor/autoload.php';

Mpf\Core\Env::load($basePath . '/.env');

if (getenv('MPF_BASE_PATH') === false)
    putenv('MPF_BASE_PATH=' . $basePath);

return [
    'env' => (string)Mpf\Core\Env::get('MPF_ENV', 'Local'),
    'name' => (string)Mpf\Core\Env::get('MPF_APP', 'DefaultApp'),
];
