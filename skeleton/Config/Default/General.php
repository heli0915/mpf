<?php
declare(strict_types=1);

namespace Config\Default;

use Mpf\Core\Env;

/**
 * 默认通用配置
 */
class General
{
    public function __construct(mixed $app = null)
    {
        $this->timezone = (string)Env::get('APP_TIMEZONE', $this->timezone);
        $this->secret = (string)Env::get('APP_SECRET', $this->secret);
        $this->defaultOutput = (string)Env::get('APP_DEFAULT_OUTPUT', $this->defaultOutput);
    }

    public string $defaultOutput = 'json';
    public string $lockPrefix = 'mpf:lock';
    public string $timezone = 'UTC';
    public string|array|false $corsSupport = false;
    public string $corsAllowCredentials = 'true';
    public string $corsAllowMethod = 'POST,GET,OPTIONS';
    public int $corsAge = 3600;
    public string $secret = '';
    public bool $cronLock = false;
    public int $cronMaxWait = 60;
    public bool $daemonLock = false;
    public int $daemonMaxWait = 120;
    public int $daemonTtl = 300;
    public int $daemonInterval = 1000;
    public int $cronjobTtl = 300;
}
