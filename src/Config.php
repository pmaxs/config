<?php

namespace Pmaxs\Config;

use Symfony\Component\Config\Resource\FileResource;

class Config
{
    /** @var array */
    protected $data = array();

    /** @var FileResource[] */
    protected $resources = array();

    /**
     * Returns data
     */
    public function getData(): array
    {
        return $this->data;
    }

    /**
     * Sets data
     */
    public function setData(array $data): self
    {
        $this->data = $data;
        return $this;

    }

    /**
     * Adds data
     */
    public function addData(array $data, ?string $prefix = null): self
    {
        if (isset($prefix) && strlen($prefix)) {
            $data = array($prefix => $data);
        }

        $this->data = array_replace_recursive($this->data, $data);

        return $this;
    }

    /**
     * Returns resources
     * @return FileResource[]
     */
    public function getResources(): array
    {
        return $this->resources;
    }

    /**
     * Adds resource
     */
    public function addResource(FileResource $resource): self
    {
        $this->resources[] = $resource;
        return $this;
    }

    /**
     * Adds resources
     */
    public function addResources(array $resources): self
    {
        $this->resources = array_merge($this->resources, $resources);
        return $this;
    }

    /**
     * Merges config
     */
    public function merge(Config $config, ?string $prefix = null): self
    {
        $this->addResources($config->getResources());

        $this->addData($config->getData(), $prefix);

        return $this;
    }
}
