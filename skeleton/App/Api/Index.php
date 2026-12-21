<?php
declare(strict_types=1);

namespace App\Api;

use Mpf\Core\App;

/**
 * JSON 接口示例：访问 /Api/Index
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
        $app->view('json');
        $app->response->success(['message' => 'Hello MPF API']);
    }
}
