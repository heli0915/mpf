<?php
declare(strict_types=1);

namespace Mpf\Exception {

    use Mpf\Core\Exception;

    /**
     * Class VersionIncompatible
     * @package Exception
     */
    class VersionIncompatible extends Exception
    {
        protected string $error = 'version_incompatible';
    }
}
