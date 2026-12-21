<?php
declare(strict_types=1);

namespace Config\Default;

use Mpf\Core\Env;

/**
 * 默认 Redis 配置
 */
class Redis
{
    public function __construct(mixed $app = null)
    {
        $this->enable = (bool)Env::get('REDIS_ENABLE', $this->enable);
        $this->instance = [[
            (string)Env::get('REDIS_HOST', '127.0.0.1'),
            (int)Env::get('REDIS_PORT', 6379),
        ]];
        $this->db = (int)Env::get('REDIS_DB', $this->db);
        $this->authPass = (string)Env::get('REDIS_PASSWORD', $this->authPass);
        $this->timeout = (int)Env::get('REDIS_TIMEOUT', $this->timeout);
        $this->rwTimeout = (int)Env::get('REDIS_RW_TIMEOUT', $this->rwTimeout);
        $this->persistent = (bool)Env::get('REDIS_PERSISTENT', $this->persistent);
    }

    public bool $enable = false;
    public array $instance = [['127.0.0.1', 6379]];
    public int $db = 0;
    public string $authPass = '';
    public int $timeout = 5;
    public int $rwTimeout = 3;
    public bool $persistent = false;
    public string $postHash = '';
}
