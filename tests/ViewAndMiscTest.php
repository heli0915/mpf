<?php
declare(strict_types=1);

namespace Mpf\Tests;

use Mpf\Core\App;
use Mpf\Core\Redis;
use Mpf\Library\TwoFactorAuth;
use Mpf\Library\UserAgent;
use PHPUnit\Framework\TestCase;
use ReflectionMethod;
use ReflectionUnionType;

final class ViewAndMiscTest extends TestCase
{
    public function testViewLocks(): void
    {
        $_SERVER['REQUEST_METHOD'] = 'GET';
        $app = new App('web', 'Test', 'Test');
        $view = $app->view;
        $view->setPlain('hello');
        $this->assertSame('plain', $view->getType());
        $view->lock();
        $view->setJson();
        $this->assertSame('plain', $view->getType());
        $view->unlock();
        $view->setJson();
        $this->assertSame('json', $view->getType());
    }

    public function testRedisDelAcceptsStringAndArray(): void
    {
        $method = new ReflectionMethod(Redis::class, 'del');
        $type = $method->getParameters()[0]->getType();
        $this->assertInstanceOf(ReflectionUnionType::class, $type);
        $names = array_map(fn($t) => $t->getName(), $type->getTypes());
        sort($names);
        $this->assertSame(['array', 'string'], $names);
    }

    public function testTwoFactorAuth(): void
    {
        $tfa = new TwoFactorAuth();
        $secret = $tfa->createSecret();
        $code = $tfa->getCode($secret, 1234567890);
        $this->assertSame(6, strlen($code));
        $this->assertTrue($tfa->verifyCode($secret, $code, 1, 1234567890));
    }

    public function testUserAgent(): void
    {
        $_SERVER['HTTP_USER_AGENT'] = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36';
        $ua = new UserAgent();
        $this->assertSame('Chrome', $ua->getBrowserName());
        $this->assertSame('Windows', $ua->getPlatformName());
        $this->assertSame($ua, $ua->setUserAgent('Mozilla/5.0 (iPhone; CPU iPhone OS 17_0 like Mac OS X) AppleWebKit/605.1.15 Mobile/15E148 Safari/604.1'));
        $this->assertTrue($ua->isMobile());
    }
}
