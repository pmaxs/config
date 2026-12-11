<?php

namespace Pmaxs\Config\Loader;

abstract class ExplicitLoader extends FileLoader
{
    const READER = null;
    const RESOURCE_EXTENSIONS = null;

    /**
     * Reads config resource
     */
    public function read($path): array
    {
        if (!file_exists($path)) {
            throw new \Exception('Config "' . $path . '" not found');
        }

        return call_user_func_array($this->getReader(), [$path]);
    }

    /**
     * Returns callable to read config resource
     */
    public function getReader(): ?callable
    {
        $reader = static::READER;

        if (is_array($reader)) {
            if (!((new \ReflectionClass($reader[0]))->getMethod($reader[1])->isStatic())) {
                $reader[0] = new $reader[0]();
            }
        }

        if (!is_callable($reader)) {
            throw new \Exception('Config reader is not callable');
        }

        return $reader;
    }

    /**
     * {@inheritdoc}
     */
    public function supports($resource, ?string $type = null)
    {
        return
            is_string($resource)
            && (
                is_null(static::RESOURCE_EXTENSIONS)
                || in_array(
                    pathinfo($resource, PATHINFO_EXTENSION),
                    static::RESOURCE_EXTENSIONS
                )
            );
    }
}
