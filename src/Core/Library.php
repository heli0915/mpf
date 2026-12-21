<?php
declare(strict_types=1);

namespace Mpf\Core {

    use Mpf\Exception\InternalError;
    use Mpf\Library\Aes;
    use Mpf\Library\Gd;
    use Mpf\Library\GeoIp;
    use Mpf\Library\Rpc;
    use Mpf\Library\S3;
    use Mpf\Library\TwoFactorAuth;
    use Mpf\Library\UserAgent;
    use Mpf\Library\XPathDom;

    /**
     * Class Library
     * @package Mpf\Core
     * @property Rpc $rpc
     * @property XPathDom $XPathDom
     * @property Gd $gd
     * @property Aes $aes
     * @property UserAgent $UserAgent
     * @property S3 $S3
     * @property GeoIp $GeoIp
     * @property TwoFactorAuth $TwoFactorAuth
     */
    class Library
    {
        /**
         * @var array
         */
        private array $component = [];

        /**
         * Session constructor.
         * @param App $app
         */
        final public function __construct(private App $app)
        {
        }

        /**
         * Session constructor.
         * @param string $name
         * @return mixed
         * @throws InternalError
         */
        final public function create(string $name): mixed
        {
            $className = "Mpf\\Library\\" . ucfirst($name);
            if (!class_exists($className))
                throw new InternalError('Library Not found', $className);
            return new $className($this->app);
        }

        /**
         * Session constructor.
         * @param string $name
         * @return mixed
         * @throws InternalError
         */
        final public function __get(string $name): mixed
        {
            if (!isset($this->component[$name]))
                $this->component[$name] = $this->create($name);
            return $this->component[$name];
        }
    }
}