<?php

namespace Pmaxs\Config\Loader;

class IniLoader extends ExplicitLoader
{
    const READER = [\Zend\Config\Reader\Ini::class, 'fromFile'];
    const RESOURCE_EXTENSIONS = ['ini'];
}
