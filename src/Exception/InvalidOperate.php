<?php
declare(strict_types=1);

namespace Mpf\Exception {

    use Mpf\Core\Exception;

    /**
     * Class InvalidOperate
     * @package Exception
     */
    class InvalidOperate extends Exception
    {
        protected string $error = 'invalid_operate';
    }
}
