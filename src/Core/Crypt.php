<?php
declare(strict_types=1);

namespace Mpf\Core {

    use Mpf\Exception\InternalError;

    /**
     * Class Crypt
     * AES-256-GCM encryption with legacy AES-256-CTR decryption fallback
     * @package Mpf\Core
     */
    class Crypt
    {
        private const PREFIX = 'v2:';
        private string $cipher = 'AES-256-GCM';
        private string $legacyCipher = 'AES-256-CTR';
        private string $rawKey = '';
        private string $secretKey = '';
        private string $iv = '';

        /**
         * Crypt constructor.
         * @param App $app
         * @throws InternalError
         */
        public function __construct(App $app)
        {
            $this->setKey((string)$app->config('General')->get('secret', ''));
        }

        /**
         * @param string $key
         * @param string $iv
         */
        public function setKey(string $key, string $iv = '')
        {
            $this->rawKey = $key;
            $this->secretKey = sha1(sha1($key));
            $this->setIv($iv);
        }

        /**
         * @param string $iv
         */
        public function setIv(string $iv)
        {
            if (!empty($iv)) {
                if (strlen($iv) !== $this->ivLen())
                    $this->iv = substr(sha1($iv), -1 * $this->ivLen());
                else
                    $this->iv = $iv;
            } else
                $this->iv = $this->genIV();
        }

        /**
         * @return int
         */
        private function ivLen(): int
        {
            return (int)openssl_cipher_iv_length($this->legacyCipher);
        }

        /**
         * @return string
         */
        private function genIV(): string
        {
            return random_bytes(max(1, $this->ivLen()));
        }

        /**
         * @return string
         */
        private function gcmKey(): string
        {
            return hash('sha256', $this->rawKey, true);
        }

        /**
         * @param string|null $iv
         * @return string
         */
        private function gcmIV(?string $iv): string
        {
            if ($iv !== null && $iv !== '')
                return substr(hash('sha256', $iv, true), 0, 12);
            return random_bytes(12);
        }

        /**
         * @param array $data
         * @return string
         */
        public function encryptData(array $data): string
        {
            $raw = json_encode($data);
            return $this->encrypt(is_string($raw) ? $raw : '');
        }

        /**
         * @param string $content
         * @param string|null $iv
         * @return string
         */
        public function encrypt(string $content, string|null $iv = null): string
        {
            $ivBytes = $this->gcmIV($iv);
            $tag = '';
            $cryptText = openssl_encrypt($content, $this->cipher, $this->gcmKey(), OPENSSL_RAW_DATA, $ivBytes, $tag, '', 16);
            if ($cryptText === false)
                return '';
            return self::PREFIX . base64_encode($ivBytes . $tag . $cryptText);
        }

        /**
         * @param string $str
         * @return mixed
         */
        public function decryptData(string $str = ''): mixed
        {
            $raw = $this->decrypt($str);
            $data = json_decode($raw, true);
            return $data ?: $raw;
        }

        /**
         * @param string $cryptText
         * @param string|null $iv
         * @return string
         */
        public function decrypt(string $cryptText, string|null $iv = null): string
        {
            if (str_starts_with($cryptText, self::PREFIX)) {
                $raw = base64_decode(substr($cryptText, strlen(self::PREFIX)), true);
                if ($raw === false || strlen($raw) < 28)
                    return '';
                $ivBytes = ($iv !== null && $iv !== '') ? substr(hash('sha256', $iv, true), 0, 12) : substr($raw, 0, 12);
                $tag = substr($raw, 12, 16);
                $data = substr($raw, 28);
                $plain = openssl_decrypt($data, $this->cipher, $this->gcmKey(), OPENSSL_RAW_DATA, $ivBytes, $tag);
                return $plain === false ? '' : $plain;
            }
            // Legacy AES-256-CTR fallback
            if (empty($iv))
                $iv = !empty($this->iv) ? $this->iv : $this->genIV();
            $raw = base64_decode($cryptText);
            if ($raw === false)
                return '';
            $plain = openssl_decrypt($raw, $this->legacyCipher, $this->secretKey, OPENSSL_RAW_DATA, $iv);
            return $plain === false ? '' : $plain;
        }
    }
}
