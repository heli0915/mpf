<?php
declare(strict_types=1);

namespace App\Index;

use Mpf\Core\App;

/**
 * 默认首页：使用 Template/index.twig 渲染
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
        $app->response->success([
            'title' => 'Hello MPF',
            'message' => 'Your MPF application is running.',
            'framework' => 'MPF',
            'view' => 'twig',
            'lang' => 'zh-CN',
            'env' => getenv('MPF_ENV') ?: 'Local',
            'site' => ['name' => 'MPF App'],
        ]);
        $app->view('index.twig');
    }
}
