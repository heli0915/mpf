<?php
declare(strict_types=1);

namespace App\Twig;

use Mpf\Core\App;
use Twig\Environment;
use Twig\Extension\AbstractExtension;
use Twig\Extension\GlobalsInterface;

/**
 * 向所有 Twig 模板暴露前端配置（frontend / site / lang）
 */
final class FrontendExtension extends AbstractExtension implements GlobalsInterface
{
    private array $globals = [];

    public function __construct(App $app, Environment $twig)
    {
        $config = $app->config('Frontend', true);
        $lang = (string)$config->get('lang', 'zh-CN');
        $this->globals = [
            'lang' => $lang,
            'site' => [
                'name' => (string)$config->get('siteName', 'MPF App'),
                'lang' => $lang,
            ],
            'frontend' => [
                'css' => (string)$config->get('css', '/assets/app.css'),
                'htmx' => (string)$config->get('htmx', '/assets/vendor/htmx.min.js'),
                'alpine' => (string)$config->get('alpine', '/assets/vendor/alpine.min.js'),
            ],
        ];
    }

    public function getGlobals(): array
    {
        return $this->globals;
    }
}
