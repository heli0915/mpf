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
composer require heli0915/mpf
```

Application `composer.json`:

```json
{
    "require": {
        "heli0915/mpf": "^3.0"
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

## Namespace

All framework classes live under the `Mpf\` namespace (`src/` directory, PSR-4).
