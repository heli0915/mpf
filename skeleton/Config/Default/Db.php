<?php
declare(strict_types=1);

namespace Config\Default;

use Mpf\Core\Env;

/**
 * 默认数据库配置
 */
class Db
{
    public function __construct(mixed $app = null)
    {
        $this->driver = (string)Env::get('DB_DRIVER', $this->driver);
        $this->host = (string)Env::get('DB_HOST', $this->host);
        $hosts = Env::get('DB_HOSTS');
        if (is_string($hosts) && $hosts !== '')
            $this->hosts = array_values(array_filter(array_map('trim', explode(',', $hosts))));
        else
            $this->hosts = [$this->host];
        $this->port = (int)Env::get('DB_PORT', $this->port);
        $this->name = (string)Env::get('DB_NAME', $this->name);
        $this->user = (string)Env::get('DB_USER', $this->user);
        $this->pass = (string)Env::get('DB_PASS', $this->pass);
        $this->characterSet = (string)Env::get('DB_CHARSET', $this->characterSet);
        $this->collate = (string)Env::get('DB_COLLATE', $this->collate);
        $this->persistent = (bool)Env::get('DB_PERSISTENT', $this->persistent);
        $this->tran = (bool)Env::get('DB_TRAN', $this->tran);
    }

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
