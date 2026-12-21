<?php
declare(strict_types=1);

namespace Mpf\Core;

/**
 * 轻量 .env 环境变量加载器
 */
final class Env
{
    /**
     * 加载 .env 文件（已存在的系统环境变量不会被覆盖）
     * @param string $file
     */
    public static function load(string $file): void
    {
        if (!is_file($file) || !is_readable($file))
            return;
        $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines === false)
            return;
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '#'))
                continue;
            $pos = strpos($line, '=');
            if ($pos === false)
                continue;
            $name = trim(substr($line, 0, $pos));
            if ($name === '')
                continue;
            $value = trim(substr($line, $pos + 1));
            $len = strlen($value);
            if ($len >= 2) {
                $first = $value[0];
                $last = $value[$len - 1];
                if (($first === '"' && $last === '"') || ($first === "'" && $last === "'"))
                    $value = substr($value, 1, -1);
            }
            if (getenv($name) === false) {
                putenv("{$name}={$value}");
                $_ENV[$name] = $value;
                $_SERVER[$name] = $value;
            }
        }
    }

    /**
     * 读取环境变量并转换布尔/null/empty 字面量
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        $value = getenv($key);
        if ($value === false)
            return $default;
        return match (strtolower($value)) {
            'true', '(true)' => true,
            'false', '(false)' => false,
            'null', '(null)' => null,
            'empty', '(empty)' => '',
            default => $value,
        };
    }

    /**
     * @param string $key
     * @return bool
     */
    public static function has(string $key): bool
    {
        return getenv($key) !== false;
    }
}
