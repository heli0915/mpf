<?php
declare(strict_types=1);

namespace Mpf\Exception {

    use Mpf\Core\Exception;

    /**
     * Class UnexpectedError
     * @package Exception
     */
    class NextTick extends Exception
    {
        protected string $error = 'daemon_next_tick';
    }
}
