<?php
declare(strict_types=1);

namespace Mpf\Tests;

require_once __DIR__ . '/Fixtures/Config/Default/TestConfig.php';

use Mpf\Core\App;
use Mpf\Core\Container;
use Mpf\Core\Db\DbData;
use PHPUnit\Framework\TestCase;

final class DbDataTest extends TestCase
{
    private function makeDbData(): DbData
    {
        $_SERVER['REQUEST_METHOD'] = 'GET';
        $app = new App('web', 'Test', 'Test');
        return new DbData($app, new Container(['driver' => 'DbMysqli']));
    }

    public function testSelectSql(): void
    {
        $db = $this->makeDbData();
        $sql = $db->getSelectSQL('users', '*', ['status' => 1, 'name' => '{DB_LIKE}%a%'], ['id' => 'DESC'], [10, 20]);
        $this->assertStringContainsString('SELECT * FROM `users`', $sql);
        $this->assertStringContainsString("`status` = 1", $sql);
        $this->assertStringContainsString("`name` LIKE '%a%'", $sql);
        $this->assertStringContainsString('ORDER BY `id` DESC', $sql);
        $this->assertStringContainsString('LIMIT 10, 20', $sql);
    }

    public function testSelectSqlWithInAndBetween(): void
    {
        $db = $this->makeDbData();
        $sql = $db->getSelectSQL('users', ['total' => '{DB_COUNT}id'], ['id' => ['IN' => [1, 2, 3]]]);
        $this->assertStringContainsString("COUNT(`id`) AS 'total'", $sql);
        $this->assertStringContainsString("`id` IN ('1','2','3')", $sql);
        $sql = $db->getSelectSQL('users', '*', ['age' => ['BETWEEN' => [18, 30]]]);
        $this->assertStringContainsString("`age` BETWEEN '18' AND '30'", $sql);
        $sql = $db->getSelectSQL('users', '*', ['status' => ['{DB_NE}' => '']]);
        $this->assertStringNotContainsString('UnhandledMatchError', $sql);
    }

    public function testEmptyConditionAndPreparedApi(): void
    {
        $db = $this->makeDbData();
        $sql = $db->getSelectSQL('users', '*', [], ['id' => 'ASC'], 5);
        $this->assertStringNotContainsString('WHERE', $sql);
        $this->assertStringContainsString('LIMIT 5', $sql);
        $this->assertTrue(method_exists($db, 'preparedQuery'));
    }

    public function testConfigDefaultFallback(): void
    {
        $app = new App('web', 'Test', 'Test');
        $this->assertSame('bar', $app->config('TestConfig')->get('foo'));
    }
}
