<?php
declare(strict_types=1);

namespace Config\Default;

use Mpf\Core\Env;

/**
 * 默认 Session 配置
 */
class Session
{
    public function __construct(mixed $app = null)
    {
        $this->enable = (bool)Env::get('SESSION_ENABLE', $this->enable);
        $this->driver = (string)Env::get('SESSION_DRIVER', $this->driver);
        $this->name = (string)Env::get('SESSION_NAME', $this->name);
        $this->cookieLifetime = (int)Env::get('SESSION_LIFETIME', $this->cookieLifetime);
        $this->cookieHttpOnly = (bool)Env::get('SESSION_HTTP_ONLY', $this->cookieHttpOnly);
        $this->cookieSecurity = (bool)Env::get('SESSION_SECURE', $this->cookieSecurity);
        $this->cookiePath = (string)Env::get('SESSION_PATH', $this->cookiePath);
        $this->cookieDomain = (string)Env::get('SESSION_DOMAIN', $this->cookieDomain);
    }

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
