<?php
declare(strict_types=1);

namespace Config\Default;

/**
 * 默认路由配置
 */
class Route
{
    public string $rootDirectory = 'App';
    public string $homeDirectory = 'Index';
    public string $indexFile = 'Index';
    public string $defaultWebRoute = '';
    public bool $routeStaticFile = false;
    public array $staticFileContentType = [];
    public string $defaultStaticFileContentType = 'auto';
    public int $staticFileCacheTime = 0;
    public bool $downloadResume = false;
    public bool $forceSecure = false;
}
