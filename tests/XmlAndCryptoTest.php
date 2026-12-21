<?php
declare(strict_types=1);

namespace Mpf\Tests;

require_once dirname(__DIR__) . '/skeleton/Config/Default/General.php';

use Mpf\Core\App;
use Mpf\Core\Crypt;
use Mpf\Library\Aes;
use Mpf\Library\Xml;
use PHPUnit\Framework\TestCase;

final class XmlAndCryptoTest extends TestCase
{
    private function makeApp(): App
    {
        $_SERVER['REQUEST_METHOD'] = 'GET';
        return new App('web', 'Test', 'Test');
    }

    public function testXmlConvert(): void
    {
        $doc = Xml::createXML('root', [
            'item' => ['@value' => 'abc'],
            'flag' => true,
            'nested' => ['x' => ['@value' => 'y']],
        ]);
        $xml = preg_replace('/\s+/', '', $doc->saveXML());
        $this->assertStringContainsString('<root><item>abc</item><flag>true</flag><nested><x>y</x></nested></root>', $xml);
        $array = Xml::createArray('<root><item>1</item></root>');
        $this->assertSame(['root' => ['item' => '1']], $array);
    }

    public function testCryptGcmRoundtripAndLegacyFallback(): void
    {
        $crypt = new Crypt($this->makeApp());
        $crypt->setKey('unit-test-key');
        $encrypted = $crypt->encrypt('secret message');
        $this->assertStringStartsWith('v2:', $encrypted);
        $this->assertSame('secret message', $crypt->decrypt($encrypted));
        $this->assertSame(['a' => 1], $crypt->decryptData($crypt->encryptData(['a' => 1])));
        $this->assertSame('', $crypt->decrypt('v2:invalid'));

        // Legacy CTR payload must still decrypt
        $iv = '1234567890123456';
        $legacy = base64_encode(openssl_encrypt('legacy message', 'AES-256-CTR', sha1(sha1('unit-test-key')), OPENSSL_RAW_DATA, $iv));
        $legacyCrypt = new Crypt($this->makeApp());
        $legacyCrypt->setKey('unit-test-key', $iv);
        $this->assertSame('legacy message', $legacyCrypt->decrypt($legacy));
    }

    public function testAesLegacyAndGcm(): void
    {
        $aes = new Aes();
        $aes->setSecret('unit-test-key', '1234567890123456');
        $this->assertSame(['a' => 1], $aes->decryptData($aes->encryptData(['a' => 1])));

        $this->assertSame('AES-256-GCM', $aes->cipherMode('AES-256-GCM'));
        $aes->setSecret('unit-test-key');
        $first = $aes->encrypt('hello');
        $second = $aes->encrypt('hello');
        $this->assertNotSame($first, $second);
        $this->assertSame('hello', $aes->decrypt($first));
        $this->assertSame('hello', $aes->decrypt($second));

        $tampered = $first;
        $tampered[5] = $tampered[5] === 'A' ? 'B' : 'A';
        $this->assertSame('', $aes->decrypt($tampered));
    }
}
