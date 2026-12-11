<?php

namespace Pmaxs\Config\Processor;

use Pmaxs\Config\Config;

interface ProcessorInterface
{
    public function process(Config $config): Config;
}
