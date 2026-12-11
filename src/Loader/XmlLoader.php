<?php

namespace Pmaxs\Config\Loader;

class XmlLoader extends ExplicitLoader
{
    const READER = [\Zend\Config\Reader\Xml::class, 'fromFile'];
    const RESOURCE_EXTENSIONS = ['xml'];
}
