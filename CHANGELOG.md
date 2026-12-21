# Changelog

## 3.0.5 - 2026-12-21

### Changed
- Twig template paths are now configurable instead of hardcoded:
  - `Twig.templateDirectory` (default `Template`) changes the project template directory.
  - `Twig.useDefaultPaths` (default `true`) disables automatic `Template` / `App` / `Root` paths.
  - `Twig.paths` accepts relative paths (resolved against project root) and named namespaces, taking precedence over defaults.
  - App templates can override the framework error template (`Template/error.twig`); package `resources/views` is used as fallback.
- Skeleton default Index now renders `Template/index.twig` using `Template/layout.twig`, with response data as Twig variables.
- Added `App/Api/Index.php` JSON example (`/Api/Index`) showing view types are not bound.
- Skeleton `Config\Default\Twig` supports `TWIG_TEMPLATE_DIRECTORY` and `TWIG_USE_DEFAULT_PATHS` env vars.

## 3.0.4 - 2026-12-21

### Added
- `Mpf\Core\Env` lightweight `.env` loader with `Env::load()`, `Env::get()` and `Env::has()`.
- Skeleton `bootstrap/app.php` unified bootstrap: loads autoload, `.env`, sets `MPF_BASE_PATH`, returns env/app name.
- Skeleton default configs read environment variables for General, Db, Redis and Session.
- Added `EnvTest`.

## 3.0.3 - 2026-12-21

### Added
- Standard application skeleton under `skeleton/` with `App`, `Config/Default`, `Public`, `Template`, `Storage` directories.
- `bin/mpf` CLI (`mpf init [target-dir]`) to create a new MPF application skeleton.
- Default configuration fallback: `Config\{Env}\{App}\{Name}` → `Config\Default\{Name}`.
- `MPF_BASE_PATH` environment variable to override project root discovery.
- `DbData::preparedQuery()` and `DbMysqli::prepared()` for prepared statements with bound parameters.
- `Aes::cipherMode('AES-256-GCM')` opt-in authenticated encryption.
- PHPUnit test suite, `phpunit.xml.dist`, `.editorconfig` and GitHub Actions CI workflow.
- `resources/views/error.twig` and `resources/views/error.html` (moved out of `src/`).

### Security
- `Crypt` now uses AES-256-GCM with random IV and SHA-256 key derivation; legacy AES-256-CTR ciphertext remains decryptable.
- `Aes` supports opt-in AES-256-GCM with random IV; legacy CTR default is preserved for existing RPC compatibility.
- Added prepared statement API to avoid SQL string concatenation.
- `Cookie` default `samesite` changed from `None` to `Lax`.

### Fixed
- `Event::off()` no longer overwrites the event name variable; listener removal works correctly.
- `Event::onTick()` no longer references undefined `$interval`; timer listener cleanup uses the correct key.
- `View::render()` profiler debug handling used undefined `$content`.
- `View` static file headers (`Content-Disposition`, `Accept-Ranges`) and Range streaming length/off-by-one fixed.
- Twig 3 `Lexer` misuse removed; invalid `syntaxStyle` option no longer crashes rendering.
- `Redis::del()` accepts `string|array`.
- `Common::fileSize2Unit()` TB divisor fixed.
- `Common::getRateWeight()` / `getOddsWeightedKey()` handle integers without decimal point.
- `Common::fileContents()` handles empty string writes; `getServerIp()` caches result.
- `App::handleException()` catches `Throwable`; config lookup falls back to `Config\Default`.
- `DbData::getCond()` no longer throws `UnhandledMatchError` for unknown operators.
- `Kernel::handleShutdown()` only handles fatal errors, avoiding duplicate critical output on normal exit after suppressed warnings.

### Performance
- Event listeners use ordered insertion instead of re-sorting the full list on every registration.
- Static file streaming reads bounded chunks and flushes correctly.

### Engineering
- Added 25 PHPUnit tests covering core logic, events, container, requests/responses, SQL builder, XML, crypto, view locking and utilities.
