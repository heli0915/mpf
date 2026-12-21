<?php
declare(strict_types=1);

namespace Mpf\Exception {

    use Mpf\Core\Exception;

    /**
     * Class UnexpectedError
     * @package Exception
     */
    class InternalError extends Exception
    {
        /**
         * @var bool Want to system log or not
         */
        protected bool $sysLog = true;

        protected string $error = 'unexpected_error';
    }
}
