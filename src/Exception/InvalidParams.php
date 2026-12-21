<?php
declare(strict_types=1);

namespace Mpf\Exception {

    use Mpf\Core\Exception;

    /**
     * Class InvalidParams
     * @package Exception
     */
    class InvalidParams extends Exception
    {
        protected string $error = 'invalid_params';
    }
}