<?php

namespace Pmaxs\Config;

use Symfony\Component\PropertyAccess\PropertyAccess;
use Symfony\Component\PropertyAccess\PropertyAccessor;

class GConfig
{
    /** @var array */
    protected static $data;

    /** @var PropertyAccessor */
    protected static $accessor;

    /**
     * Return data
     */
    public static function get($name)
    {
        return self::$accessor->getValue(self::$data, $name);
    }

    /**
     * Inits GConfig with data data
     */
    public static function init($data)
    {
        self::$data = $data;
        self::$accessor = PropertyAccess::createPropertyAccessor();
    }
}
