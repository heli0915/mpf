<?php
declare(strict_types=1);

namespace Mpf\Tests;

use Mpf\Core\Env;
use PHPUnit\Framework\TestCase;

final class EnvTest extends TestCase
{
    public function testLoadAndGet(): void
    {
        $prefix = 'MPF_TEST_ENV_' . getmypid() . '_';
        $file = tempnam(sys_get_temp_dir(), 'mpf_env_');
        file_put_contents($file, implode("\n", [
            '# comment',
            "{$prefix}STRING=hello",
            "{$prefix}QUOTED=\"quoted value\"",
            "{$prefix}SINGLE='single'",
            "{$prefix}TRUE=true",
            "{$prefix}FALSE=false",
            "{$prefix}NULL=null",
            "{$prefix}EMPTY=empty",
            "{$prefix}EMPTY_RAW=",
        ]));
        try {
            Env::load($file);
            $this->assertSame('hello', Env::get("{$prefix}STRING"));
            $this->assertSame('quoted value', Env::get("{$prefix}QUOTED"));
            $this->assertSame('single', Env::get("{$prefix}SINGLE"));
            $this->assertTrue(Env::get("{$prefix}TRUE"));
            $this->assertFalse(Env::get("{$prefix}FALSE"));
            $this->assertNull(Env::get("{$prefix}NULL"));
            $this->assertSame('', Env::get("{$prefix}EMPTY"));
            $this->assertSame('', Env::get("{$prefix}EMPTY_RAW"));
            $this->assertSame('fallback', Env::get("{$prefix}MISSING", 'fallback'));
            $this->assertTrue(Env::has("{$prefix}STRING"));
            $this->assertFalse(Env::has("{$prefix}MISSING"));
            // 已存在的环境变量不会被 .env 覆盖
            putenv("{$prefix}STRING=system");
            Env::load($file);
            $this->assertSame('system', Env::get("{$prefix}STRING"));
        } finally {
            foreach (['STRING', 'QUOTED', 'SINGLE', 'TRUE', 'FALSE', 'NULL', 'EMPTY', 'EMPTY_RAW'] as $key)
                putenv($prefix . $key);
            if (is_file($file))
                unlink($file);
        }
    }
}
