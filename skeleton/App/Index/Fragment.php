<?php
declare(strict_types=1);

namespace App\Index;

use Mpf\Core\App;

/**
 * htmx 局部刷新示例：返回 Twig 片段
 */
final class Fragment
{
    private App $app;

    public function __construct(App $app)
    {
        $this->app = &$app;
    }

    public function __invoke(App $app): void
    {
        $name = trim((string)$app->request->get('name', ''));
        $app->response->success([
            'name' => $name !== '' ? $name : '访客',
            'server_time' => date('Y-m-d H:i:s'),
        ]);
        $app->view('partials/fragment.twig');
    }
}
