<?php
declare(strict_types=1);

namespace Config\Default;

/**
 * 默认 Redis 配置
 */
class Redis
{
    public bool $enable = false;
    public array $instance = [['127.0.0.1', 6379]];
    public int $db = 0;
    public string $authPass = '';
    public int $timeout = 5;
    public int $rwTimeout = 3;
    public bool $persistent = false;
    public string $postHash = '';
}
