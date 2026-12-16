<?php
// Autoloader sederhana PHP 8 agar semua class di folder src/ dan config/ termuat otomatis

spl_autoload_register(function (string $className): void {
    $prefixes = [
        'KasKu\\Config\\' => __DIR__ . '/../config/',
        'KasKu\\'         => __DIR__ . '/',
    ];

    foreach ($prefixes as $prefix => $baseDir) {
        if (str_starts_with($className, $prefix)) {
            $relativeClass = substr($className, strlen($prefix));
            $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';
            if (file_exists($file)) {
                require_once $file;
                return;
            }
        }
    }
});
