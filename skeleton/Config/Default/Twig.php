<?php
declare(strict_types=1);

namespace Config\Default;

use Mpf\Core\Env;

/**
 * 默认 Twig 模板配置
 */
class Twig
{
    public function __construct(mixed $app = null)
    {
        $this->templateDirectory = (string)Env::get('TWIG_TEMPLATE_DIRECTORY', $this->templateDirectory);
        $this->useDefaultPaths = (bool)Env::get('TWIG_USE_DEFAULT_PATHS', $this->useDefaultPaths);
    }

    /** 项目模板目录（相对项目根目录，可改为 views 等） */
    public string $templateDirectory = 'Template';
    /** 是否自动加载 templateDirectory / App / Root 路径 */
    public bool $useDefaultPaths = true;
    /** 额外模板路径，支持相对项目根目录或绝对路径，也可命名：['Theme' => 'themes/dark'] */
    public array $paths = [];
    public array $environmentOption = [
        'auto_reload' => true,
        'debug' => false,
        'autoescape' => 'html',
    ];
    public array $extension = [
        \App\Twig\FrontendExtension::class,
    ];
    public array $appendHeader = [];
}
