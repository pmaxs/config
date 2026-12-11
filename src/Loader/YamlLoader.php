<?php

namespace Pmaxs\Config\Loader;

class YamlLoader extends ExplicitLoader
{
    const READER = [\Zend\Config\Reader\Yaml::class, 'fromFile'];
    const RESOURCE_EXTENSIONS = ['yml', 'yaml'];

    /**
     * {@inheritdoc}
     */
    public function getReader(): callable
    {
        if (function_exists('yaml_parse')) {
            $parser = 'yaml_parse';
        } elseif (class_exists(\Symfony\Component\Yaml\Yaml::class)) {
            $parser = [\Symfony\Component\Yaml\Yaml::class, 'parse'];
        }

        if (!isset($parser)) {
            throw new \Exception('Yaml parser not supported');
        }

        $reader = self::READER;
        $reader[0] = new $reader[0]($parser);

        return $reader;
    }
}
