<?php

namespace Pmaxs\Config\Loader;

use Symfony\Component\Config\Loader\FileLoader as BaseFileLoader;
use Symfony\Component\Config\Resource\FileResource;
use Pmaxs\Config\Config;

abstract class FileLoader extends BaseFileLoader
{
    /**
     * {@inheritdoc}
     */
    public function load($resource, ?string $type = null)
    {
        $paths = $this->getLocator()->locate($resource, null, false);
        if (empty($paths)) {
            throw new \Exception('Config resource "' . $resource . '" not found');
        }

        $config = new Config();

        foreach ((array)$paths as $path) {
            $config->addResource(new FileResource($path));
            $this->processData($config, $this->read($path), $type);
        }

        return $config;
    }

    /**
     * Parse config
     */
    protected function processData(Config $config, array $data, $type = null): self
    {
        if (array_key_exists('imports', $data)) {
            $import = $data['imports'];
            unset($data['imports']);

            if (is_array($import)) {
                if (isset($import['resource'])) {
                    $config1 = $this->import($import['resource'], $type);
                    $config->merge($config1, $import['prefix'] ?? null);
                } else {
                    foreach ($import as $import1) {
                        $config1 = $this->import($import1['resource'], $type);
                        $config->merge($config1, $import1['prefix'] ?? null);
                    }
                }
            }
        }

        $config->addData($data);

        return $this;
    }
}
