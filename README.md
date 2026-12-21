# MPF PHP Framework

MPF is a lightweight PHP framework providing routing, request/response handling,
database access (MySQLi), Redis, sessions, caching/locking, views (JSON/XML/Twig),
events, cronjobs, daemons and a set of common libraries.

This package is the successor of NPF, renamed to **MPF** and upgraded for PHP 8.6.

## Requirements

- PHP >= 8.6
- Extensions: `json`, `simplexml`, `zlib`, `mbstring`, `openssl`, `mysqli`,
  `bcmath`, `gd`, `exif`, `curl`, `dom`, `fileinfo`, `libxml`

## Installation

```bash
composer require php-mpf/mpf
```

## Creating a new application

```bash
composer require php-mpf/mpf
vendor/bin/mpf init myapp
cd myapp
composer install
php -S 127.0.0.1:8000 -t Public
```

The generated application layout:

```text
myapp/
├─ App/                 # 控制器与路由（App\Index\Index、App\Router）
├─ Config/
│  ├─ Default/          # 默认配置模板（General/Db/Redis/Session/Route/Twig/Profiler/Misc）
│  ├─ Local/            # 环境/应用覆盖配置（Config\{Env}\{AppName}\*.php）
├─ Model/
├─ Module/
├─ Exception/
├─ Template/            # Twig 模板，Template/error.twig 可覆盖框架默认错误页
├─ Public/              # Web 根目录：index.php / cronjob.php / daemon.php
├─ Storage/             # cache / logs
├─ .env.example
└─ composer.json
```

Configuration lookup order:

1. `Config\{Env}\{AppName}\{Name}` (environment/application override)
2. `Config\Default\{Name}` (framework skeleton defaults)
3. Empty `Container` when `config($name, true)` is used, otherwise `InternalError`

Environment variables:

- `MPF_ENV` — environment name, default `Local`
- `MPF_APP` — application name, default `DefaultApp`
- `MPF_BASE_PATH` — override project root path discovery

Application `composer.json`:

```json
{
    "require": {
        "php-mpf/mpf": "^3.0"
    },
    "autoload": {
        "psr-4": {
            "App\\": "App/",
            "Config\\": "Config/",
            "Model\\": "Model/",
            "Module\\": "Module/",
            "Exception\\": "Exception/",
            "Template\\": "Template/"
        }
    }
}
```

## Usage

```php
<?php

require __DIR__ . '/vendor/autoload.php';

$web = new Mpf\Web('Local', 'DefaultApp', 'web');
$web();
```

Cronjob and daemon entry points are available via `Mpf\Cronjob` and `Mpf\Daemon`.

## Views / Twig templates

Default template directory is `Template/` under the project root. Rendering a
template uses response body data as Twig variables:

```php
$app->response->success(['message' => 'Hello']);
$app->view('index.twig');
```

Twig paths are configurable through `Config\{Env}\{App}\Twig.php` or
`Config\Default\Twig.php`:

```php
public string $templateDirectory = 'Template'; // or 'views'
public bool $useDefaultPaths = true;            // false = only use $paths below
public array $paths = [
    'Theme' => 'themes/dark', // relative paths resolve from project root
];
```

- `Twig.paths` takes precedence over default paths; relative paths are resolved
  against the project root.
- Default named namespaces: `@Template`, `@App`, `@Root`.
- App `Template/error.twig` overrides the framework default error template in
  `resources/views`; if absent the package template is used.
- Also configurable via `.env`: `TWIG_TEMPLATE_DIRECTORY`, `TWIG_USE_DEFAULT_PATHS`.

## Environment (.env)

Use `Mpf\Core\Env` to load a `.env` file from the project root:

```php
Mpf\Core\Env::load(__DIR__ . '/.env');
$timezone = Mpf\Core\Env::get('APP_TIMEZONE', 'UTC');
$debug = Mpf\Core\Env::get('APP_DEBUG', false); // true/false/null/empty are cast automatically
```

Environment variables already set by the system are never overwritten. The
skeleton `bootstrap/app.php` loads `.env` automatically and exposes
`MPF_ENV` / `MPF_APP` to `Public/*.php` entries. Default skeleton configs
(`General`, `Db`, `Redis`, `Session`) read common environment keys such as
`APP_TIMEZONE`, `APP_SECRET`, `DB_HOST`, `DB_NAME`, `REDIS_HOST`,
`SESSION_ENABLE` — see `skeleton/.env.example`.

## Prepared statements

Use `preparedQuery()` to bind parameters instead of concatenating SQL:

```php
$user = $app->db->preparedQuery(
    'SELECT * FROM `users` WHERE `id` = ? AND `status` = ?',
    [$id, 1],
    1
);
// 参数：SQL, 绑定参数数组, resultMode（0=auto, 1=assoc, 2=numeric）
```

## Encryption

- `Mpf\Core\Crypt`: AES-256-GCM with random IV and SHA-256 key derivation. New
  ciphertext is prefixed with `v2:`; legacy AES-256-CTR ciphertext still decrypts.
- `Mpf\Library\Aes`: default remains AES-256-CTR for compatibility. Switch to
  authenticated encryption explicitly:

```php
$app->library->aes->setSecret($key);
$app->library->aes->cipherMode('AES-256-GCM');
```

## Namespace

All framework classes live under the `Mpf\` namespace (`src/` directory, PSR-4).

## Testing

```bash
composer install
composer test
```
