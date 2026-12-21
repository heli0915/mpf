<?php
declare(strict_types=1);

namespace Mpf\Tests;

use Mpf\Core\Common;
use PHPUnit\Framework\TestCase;

final class CommonTest extends TestCase
{
    public function testFileSize2Unit(): void
    {
        $this->assertSame('1.00 TB', Common::fileSize2Unit(1099511627776));
        $this->assertSame('1.00 GB', Common::fileSize2Unit(1073741824));
        $this->assertSame('1.00 MB', Common::fileSize2Unit(1048576));
        $this->assertSame('1.00 KB', Common::fileSize2Unit(1024));
        $this->assertSame('1 byte', Common::fileSize2Unit(1));
        $this->assertSame('0 bytes', Common::fileSize2Unit(0));
    }

    public function testCompressRoundtrip(): void
    {
        $content = str_repeat('MPF framework compression test ', 20);
        $compressed = Common::compressContent($content, 10);
        $this->assertStringStartsWith('base64://', $compressed);
        $this->assertSame($content, Common::unCompressContent($compressed));
        $this->assertSame('short', Common::compressContent('short', 10));
    }

    public function testRateWeightBoundaries(): void
    {
        $this->assertTrue(Common::getRateWeight(1));
        $this->assertTrue(Common::getRateWeight(1.5));
        $this->assertFalse(Common::getRateWeight(0));
        $this->assertIsBool(Common::getRateWeight(0.5));
    }

    public function testOddsWeightedKey(): void
    {
        $probabilities = Common::getOddsWeightedKey([
            'a' => ['odd' => 2],
            'b' => ['odd' => 4],
        ], 0, 1, true);
        $this->assertEquals(['a' => 50.0, 'b' => 25.0], $probabilities);
        $this->assertSame('', Common::getOddsWeightedKey([], 0, 1));
    }

    public function testFileContentsHandlesEmptyString(): void
    {
        $file = tempnam(sys_get_temp_dir(), 'mpf_test_');
        try {
            $this->assertSame(0, Common::fileContents($file, ''));
            $this->assertSame('', Common::fileContents($file));
        } finally {
            if (is_file($file))
                unlink($file);
        }
    }

    public function testArraySearchAllNotFound(): void
    {
        $this->assertSame([], Common::arraySearchAll('missing', ['a' => 1]));
        $this->assertSame('a', Common::arraySearchAll(1, ['a' => 1]));
        $this->assertSame(['a', 'b'], Common::arraySearchAll(1, ['a' => 1, 'b' => 1]));
    }

    public function testUuidAndValidation(): void
    {
        $this->assertMatchesRegularExpression(
            '/^[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/',
            Common::genUuidV4()
        );
        $this->assertSame([], Common::validator(['name' => ['must', 'min:2']], ['name' => 'abc']));
        $this->assertCount(1, Common::validator(['name' => ['must', 'min:5']], ['name' => 'abc']));
        $this->assertTrue(Common::validateValue('abc', 'alphabet'));
        $this->assertFalse(Common::validateValue('123', 'alphabet'));
    }
}
