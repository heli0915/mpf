<?php
declare(strict_types=1);

namespace Mpf\Library {

    /**
     * Class Aes
     * Legacy AES-256-CTR retained by default; set cipherMode('AES-256-GCM') for authenticated encryption.
     * @package Mpf\Library
     */
    class Aes
    {
        private array $supportMode = [
            'AES-256-ECB',
            'AES-256-CBC',
            'AES-256-CFB',
            'AES-256-OFB',
            'AES-256-CTR',
            'AES-256-GCM',
        ];
        private string $cipherMode = 'AES-256-CTR';
        private string $rawKey = '';
        private string $secret_key = '';
        private string $iv = '';

        /**
         * @param string $key
         * @param string $iv
         * @return self
         */
        public function setSecret(string $key, string $iv = ''): self
        {
            $this->rawKey = $key;
            $this->secret_key = sha1(sha1($key));
            $this->setIV($iv);
            return $this;
        }

        /**
         * @param string $iv
         * @return self
         */
        public function setIV(string $iv): self
        {
            if (!empty($iv)) {
                if (strlen($iv) !== $this->ivLen())
                    $this->iv = substr(sha1($iv), -1 * $this->ivLen());
                else
                    $this->iv = $iv;
            } else
                $this->iv = $this->genIV();
            return $this;
        }

        /**
         * @return int
         */
        private function ivLen(): int
        {
            return (int)openssl_cipher_iv_length($this->cipherMode);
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
         * @param array $data
         * @return string
         */
        public function encryptData(array $data): string
        {
            $raw = json_encode($data);
            return $this->encrypt(is_string($raw) ? $raw : '');
        }

        /**
         * @param $content
         * @return string
         */
        public function encrypt($content): string
        {
            if ($this->cipherMode === 'AES-256-GCM') {
                $iv = random_bytes(12);
                $tag = '';
                $cryptTxt = openssl_encrypt((string)$content, 'AES-256-GCM', $this->gcmKey(), OPENSSL_RAW_DATA, $iv, $tag, '', 16);
                if ($cryptTxt === false)
                    return '';
                return base64_encode($iv . $tag . $cryptTxt);
            }
            $iv = !empty($this->iv) ? $this->iv : $this->genIV();
            $cryptTxt = openssl_encrypt((string)$content, $this->cipherMode, $this->secret_key, OPENSSL_RAW_DATA, $iv);
            return base64_encode((string)$cryptTxt);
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
         * @param $cryptTxt
         * @return string
         */
        public function decrypt($cryptTxt): string
        {
            if ($this->cipherMode === 'AES-256-GCM') {
                $raw = base64_decode((string)$cryptTxt, true);
                if ($raw === false || strlen($raw) < 28)
                    return '';
                $iv = substr($raw, 0, 12);
                $tag = substr($raw, 12, 16);
                $data = substr($raw, 28);
                $plain = openssl_decrypt($data, 'AES-256-GCM', $this->gcmKey(), OPENSSL_RAW_DATA, $iv, $tag);
                return $plain === false ? '' : $plain;
            }
            $iv = !empty($this->iv) ? $this->iv : $this->genIV();
            $raw = base64_decode((string)$cryptTxt);
            if ($raw === false)
                return '';
            $plain = openssl_decrypt($raw, $this->cipherMode, $this->secret_key, OPENSSL_RAW_DATA, $iv);
            return $plain === false ? '' : $plain;
        }

        /**
         * @param string|array|null $cipherMode
         * @return array|string
         */
        public function cipherMode(string|array|null $cipherMode = null): array|string
        {
            if (!empty($cipherMode) && in_array($cipherMode, $this->supportMode, true))
                $this->cipherMode = $cipherMode;
            return $this->cipherMode;
        }
    }
}
