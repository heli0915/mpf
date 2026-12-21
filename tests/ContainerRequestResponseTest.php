<?php
declare(strict_types=1);

namespace Mpf\Tests;

use Mpf\Core\Container;
use Mpf\Core\Request;
use Mpf\Core\Response;
use PHPUnit\Framework\TestCase;

final class ContainerRequestResponseTest extends TestCase
{
    public function testContainer(): void
    {
        $container = new Container(['a' => 1, 'b' => ['c' => 2]]);
        $this->assertSame(1, $container->get('a'));
        $this->assertInstanceOf(Container::class, $container->get('b'));
        $this->assertSame(2, $container->get('b')->get('c'));
        $this->assertSame(['a' => 1, 'b' => ['c' => 2]], $container());
        $flat = new Container(['a' => 1, 'b' => 2]);
        $this->assertSame(['a' => 1, 'b' => 2], $flat->flattenData());
    }

    public function testRequest(): void
    {
        $_SERVER['REQUEST_METHOD'] = 'GET';
        $_SERVER['CONTENT_TYPE'] = 'application/json';
        $_GET = ['q' => 'mpf'];
        $request = new Request(['x' => 1]);
        $this->assertSame(1, $request->get('x'));
        $this->assertSame('GET', $request->getMethod());
        $this->assertSame('fallback', $request->header('missing-header', 'fallback'));
    }

    public function testResponse(): void
    {
        $response = new Response(['status' => 'ok']);
        $this->assertSame(201, $response->statusCode(201));
        $response->header('X-Test', 'yes');
        $response->add('items', [1]);
        $response->add('items', [2]);
        $data = $response->fetch();
        $this->assertSame(201, $data['statusCode']);
        $this->assertSame('yes', $response->header('X-Test'));
        $this->assertSame([1, 2], $data['body']['items']);
        $response->clear();
        $this->assertSame('ok', $response->get('status'));
    }
}
