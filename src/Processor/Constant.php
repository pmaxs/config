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

        array_walk_recursive($data, function (&$value) use ($map) {
            if (is_string($value)) {
                $value = strtr($value, $map);
            }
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
