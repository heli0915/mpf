<?php
declare(strict_types=1);

namespace App;

use Mpf\Core\App;
use Mpf\Core\Route;

/**
 * 应用级路由（可在此返回额外注入参数）
 */
final class Router
{
    private App $app;

    public function __construct(App $app, Route &$route)
    {
        $this->app = &$app;
    }

    /**
     * @param App $app
     * @return array
     */
    public function __invoke(App $app): array
    {
        return [];
    }
}
