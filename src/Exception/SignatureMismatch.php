<?php
declare(strict_types=1);

namespace Mpf\Exception {

    use Mpf\Core\Exception;

    /**
     * Class SignatureMismatch
     * @package Exception
     */
    class SignatureMismatch extends Exception
    {
        protected string $error = 'signature_mismatch';
    }
}

