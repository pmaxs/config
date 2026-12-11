<?php

namespace Pmaxs\Config;

use Symfony\Component\Config\FileLocatorInterface;
use Symfony\Component\Config\FileLocator;
use Symfony\Component\Config\Loader\DelegatingLoader;
use Symfony\Component\Config\Loader\LoaderInterface;
use Symfony\Component\Config\Loader\LoaderResolver;
use Pmaxs\Config\Processor\ProcessorInterface;

class Loader extends DelegatingLoader
{
    /** @var array */
    protected $processors;

    /** @var array */
    protected $vars = [];

    /**
     * Constructor
     */
    public function __construct($paths = null, array $vars = [])
    {
        parent::__construct(new LoaderResolver());

        if (!empty($paths)) {
            $loaders = $this->getDefaultFileLoaders(new FileLocator((array)$paths));

            foreach ($loaders as $loader) {
                $this->resolver->addLoader($loader);
            }
        }

        $this->processors = $this->getDefaultProcessors();

        $this->addVars($vars);
    }

    /**
     * @inheritdoc
     * @param mixed $resources
     */
    public function load($resources, $type = null)
    {
        $config = new Config();
        $config->setData($this->vars);

        foreach ((array)$resources as $resource) {
            $config->merge(parent::load($resource, $type));
        }

        foreach ($this->processors as $processor) {
            $processor->process($config);
        }

        return $config;
    }

    /**
     * Adds a loader
     */
    public function addLoader(LoaderInterface $loader): self
    {
        $this->resolver->addLoader($loader);
        return $this;
    }

    /**
     * Clears loaders
     */
    public function clearLoaders(): self
    {
        $this->resolver = new LoaderResolver();
        return $this;
    }

    /**
     * Returns the registered loaders.
     * @return LoaderInterface[]
     */
    public function getLoaders(): array
    {
        return $this->resolver->getLoaders();
    }

    /**
     * Returns default loaders
     * @return LoaderInterface[]
     */
    public function getDefaultFileLoaders(FileLocatorInterface $locator): array
    {
        return [
            new \Pmaxs\Config\Loader\YamlLoader($locator),
            new \Pmaxs\Config\Loader\IniLoader($locator),
            new \Pmaxs\Config\Loader\XmlLoader($locator),
        ];
    }

    /**
     * Adds processor
     */
    public function addProcessor(ProcessorInterface $processor): self
    {
        $this->processors[] = $processor;
        return $this;
    }

    /**
     * Clears processors
     */
    public function clearProcessors(): self
    {
        $this->processors = [];
        return $this;
    }

    /**
     * Returns processors
     * @return ProcessorInterface[]
     */
    public function getProcessors(): array
    {
        return $this->processors;
    }

    /**
     * Returns default processors
     * @return ProcessorInterface[]
     */
    public function getDefaultProcessors(): array
    {
        return [
            new \Pmaxs\Config\Processor\Constant(),
            new \Pmaxs\Config\Processor\Parameter(),
        ];
    }

    /**
     * Adds vars
     */
    public function addVars(array $vars = []): self
    {
        $this->vars = array_merge($this->vars, $vars);
        return $this;
    }

    /**
     * Clears vars
     */
    public function clearVars(): self
    {
        $this->vars = [];
        return $this;
    }

    /**
     * Returns vars
     */
    public function getVars(): array
    {
        return $this->vars;
    }
}
