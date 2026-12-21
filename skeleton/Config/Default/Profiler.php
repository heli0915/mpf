<?php
declare(strict_types=1);

namespace Config\Default;

/**
 * 默认 Profiler 配置
 */
class Profiler
{
    public bool $enable = true;
    public int $maxLog = 100;
    public bool $logCritical = false;
    public bool $logError = false;
    public bool $logInfo = false;
    public bool $logDebug = false;
    public string $errorOutput = 'auto';
    public string $errorTwig = 'error.twig';
    public bool $queryLogDb = true;
    public bool $queryLogRedis = true;
}
