<?php

namespace Pmaxs\Config\Processor;

use Pmaxs\Config\Config;

class Constant implements ProcessorInterface
{
    /**
     * {@inheritdoc}
     */
    public function process(Config $config): Config
    {
        $map = $this->getMap();
        $data = $config->getData();

        array_walk_recursive($data, function(&$v, $k) use ($map) {
            $v = strtr($v, $map);
        });

        $config->setData($data);

        return $config;
    }

    /**
     * Returns constants map for replace
     */
    private function getMap(): array
    {
        static $map;

        if (!isset($map)) {
            $map = get_defined_constants();
        }

        return $map;
    }
}
