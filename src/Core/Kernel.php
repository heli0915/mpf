<?php
declare(strict_types=1);

namespace Mpf\Core {

    use ErrorException;
    use Throwable;

    /**
     * Kernel, handling error, exception, critical error.
     * Class Core
     * @package Core
     */
    final class Kernel
    {
        /**
         * @var array App Info
         */
        public static array $appInfo = [];

        /**
         * App Object
         * @var App
         */
        public App $app;

        /**
         * Core constructor.
         */
        final public function __construct()
        {
            //Initial Handling
            ini_set('display_errors', '1');
            ini_set('display_startup_errors', '1');
            register_shutdown_function([$this, 'handleShutdown']);
            set_exception_handler([$this, 'handleException']);
            set_error_handler([$this, 'handleError'], E_ALL);
        }

        /**
         * Create App
         * @return App
         */
        final public function createApp(): App
        {
            if (empty($this->app)) {
                $app = new App(self::$appInfo['role'], self::$appInfo['env'], self::$appInfo['name']);
                $this->app = &$app;
            }
            return $this->app;
        }

        /**
         * Create App
         * @param array $appInfo
         * @return App
         */
        final public function buildApp(array $appInfo): App
        {
            self::$appInfo = array_intersect_key($appInfo, array_fill_keys(['role', 'env', 'name'], true));
            if (empty(self::$appInfo['role']))
                self::$appInfo['roles'] = 'web';
            if (empty(self::$appInfo['env']))
                self::$appInfo['env'] = 'local';
            if (empty(self::$appInfo['name']))
                self::$appInfo['name'] = 'defaultApp';
            return $this->createApp();
        }

        /**
         * Critical Error Handle
         */
        final public function handleShutdown(): void
        {
            $error = error_get_last();
            if ($this->isFatalError($error)) {
                if (!isset($this->app))
                    $this->app = new App(self::$appInfo['role'] ?? 'web', self::$appInfo['env'] ?? 'local', self::$appInfo['name'] ?? 'defaultApp');
                $this->app->emit('shutdown', [&$this->app]);
                $this->app->handleCritical($error);
            } elseif (isset($this->app)) {
                $this->app->emit('shutdown', [&$this->app]);
            }
        }

        /**
         * Handle Critical Error
         */
        final public function handleCritical(): void
        {
            $error = error_get_last();
            if ($this->isFatalError($error)) {
                if (!isset($this->app))
                    $this->app = new App(self::$appInfo['role'] ?? 'web', self::$appInfo['env'] ?? 'local', self::$appInfo['name'] ?? 'defaultApp');
                $this->app->handleCritical($error);
            }
        }

        /**
         * @param mixed $error
         * @return bool
         */
        private function isFatalError(mixed $error): bool
        {
            return !empty($error) && is_array($error) &&
                in_array($error['type'] ?? 0, [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR, E_USER_ERROR], true);
        }

        /**
         * Exception Handle
         * @param Throwable $exception
         */
        final public function handleException(Throwable $exception): void
        {
            $this->createApp();
            $this->app->handleException($exception, true);
        }

        /**
         * Error Handle
         * @param int $severity
         * @param string $message
         * @param string $file
         * @param int $line
         */
        final public function handleError(int $severity, string $message, string $file, int $line)
        {
            // This error code is not included in error_reporting
            if (!(error_reporting() & $severity))
                return;
            $this->app->handleException(new ErrorException($message, 0, $severity, $file, $line), true);
        }

        /**
         * @param array $appInfo
         * @throws Throwable
         */
        final public function __invoke(array $appInfo = []): void
        {
            try {
                $timezone = $this->app->config('General')->get('timezone', 'UTC');
            } catch (Throwable) {
                $timezone = 'UTC';
            }
            Common::initial($timezone);
            $this->app->__invoke();
        }
    }
}