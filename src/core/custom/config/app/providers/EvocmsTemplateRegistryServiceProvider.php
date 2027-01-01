<?php

// The package is intentionally kept outside the Git commit as a downloaded
// vendor dependency. Register its PSR-4 loader before returning the provider.
$packagePath = dirname(__DIR__, 4) . '/vendor/wrkandreev/evocms-template-registry/src';
if (is_dir($packagePath)) {
    spl_autoload_register(static function (string $class) use ($packagePath): void {
        $prefix = 'WrkAndreev\\EvocmsTemplateRegistry\\';
        if (!str_starts_with($class, $prefix)) {
            return;
        }

        $relative = substr($class, strlen($prefix));
        $file = $packagePath . '/' . str_replace('\\', '/', $relative) . '.php';
        if (is_file($file)) {
            require_once $file;
        }
    });
}

return WrkAndreev\EvocmsTemplateRegistry\EvocmsTemplateRegistryServiceProvider::class;
