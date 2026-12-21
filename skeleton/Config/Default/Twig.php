<?php
declare(strict_types=1);

namespace Config\Default;

/**
 * 默认 Twig 模板配置
 */
class Twig
{
    public array $paths = [];
    public array $environmentOption = [
        'auto_reload' => true,
        'debug' => false,
    ];
    public array $extension = [];
    public array $appendHeader = [];
}
