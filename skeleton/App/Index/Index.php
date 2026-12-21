<?php
declare(strict_types=1);

namespace App\Index;

use Mpf\Core\App;

/**
 * 默认首页/接口示例
 */
final class Index
{
    private App $app;

    public function __construct(App $app)
    {
        $this->app = &$app;
    }

    public function __invoke(App $app): void
    {
        $app->response->success(['message' => 'Hello MPF']);
    }
}
