<?php
declare(strict_types=1);

namespace Config\Default;

/**
 * 默认 Session 配置
 */
class Session
{
    public bool $enable = false;
    public string $driver = 'Php';
    public string $name = 'MPFSESSID';
    public int $cookieLifetime = 0;
    public string $cookiePath = '/';
    public string $cookieDomain = '';
    public bool $cookieSecurity = false;
    public bool $cookieHttpOnly = true;
    public string $prefix = 'mpf:sess';
    public int $maxWait = 30;
    public int $lockTtl = 60;
    public int $sessionTtl = 10800;
}
