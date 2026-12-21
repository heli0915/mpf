<?php
declare(strict_types=1);

namespace Mpf\Exception {

    use Mpf\Core\Exception;

    /**
     * Class ServiceUnavailable
     * @package Exception
     */
    class ServiceUnavailable extends Exception
    {
        protected string $error = 'service_unavailable';
    }
}