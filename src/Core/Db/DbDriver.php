<?php
declare(strict_types=1);

namespace Mpf\Core\Db {

    /**
     * Class DbDriver
     * @package Core\Db
     */
    abstract class DbDriver
    {
        public string $lastQuery = '';
    }
}
