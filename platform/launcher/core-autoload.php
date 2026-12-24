<?php

/**
 * Prefer the resolved core path over Composer's vendor classmap for Pinoox\ classes.
 */

function pinoox_register_core_autoload(\Composer\Autoload\ClassLoader $loader, string $basePath, string $corePath): void
{
    $corePath = pinoox_normalize_path(rtrim($corePath, '/')) . '/';
    $vendorCore = pinoox_normalize_path(pinoox_default_core_vendor_path($basePath)) . '/';

    if ($corePath === $vendorCore) {
        return;
    }

    $classMap = $loader->getClassMap();
    if ($classMap !== []) {
        $overrideMap = [];
        foreach ($classMap as $class => $path) {
            if (!str_starts_with($class, 'Pinoox\\')) {
                continue;
            }

            $normalizedPath = str_replace('\\', '/', $path);
            if (!str_starts_with($normalizedPath, $vendorCore)) {
                continue;
            }

            $overrideMap[$class] = $corePath . substr($normalizedPath, strlen($vendorCore));
        }

        if ($overrideMap !== []) {
            $loader->addClassMap($overrideMap);
        }
    }

    $loader->addPsr4('Pinoox\\', $corePath, true);
}
