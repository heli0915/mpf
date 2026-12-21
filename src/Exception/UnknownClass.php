<?php
declare(strict_types=1);

namespace Mpf\Exception {

    use Mpf\Core\Exception;

    /**
     * Class UnknownClass
     * @package Exception
     */
    class UnknownClass extends Exception
    {
        protected string $error = 'unknown_action';
    }
}