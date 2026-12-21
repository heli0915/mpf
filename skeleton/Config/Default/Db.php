<?php
declare(strict_types=1);

namespace Config\Default;

/**
 * 默认数据库配置
 */
class Db
{
    public string $driver = 'DbMysqli';
    public string $host = '127.0.0.1';
    public array $hosts = ['127.0.0.1'];
    public int $port = 3306;
    public string $user = 'root';
    public string $pass = '';
    public string $name = 'mpf';
    public bool $event = false;
    public int $timeOut = 10;
    public string $characterSet = 'UTF8MB4';
    public string $collate = 'UTF8MB4_UNICODE_CI';
    public bool $persistent = false;
    public bool $tran = false;
}
