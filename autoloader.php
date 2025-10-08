<?php
declare(strict_types=1);

/**
 * Egyszerű PSR-4-szerű autoloader:
 * - App\... namespace → project-root/classes/
 * - Globális névtér (namespace nélkül) → project-root/classes/
 * - Biztonság: csak [A-Za-z0-9_\\] engedélyezett a class névben
 */

spl_autoload_register(function (string $class): bool {
    // Biztonsági ellenőrzés (ne lehessen ../../ trükk)
    if (!preg_match('/^[A-Za-z0-9_\\\\]+$/', $class)) {
        return false;
    }

    // Namespace prefix → base dir párok
    $prefixes = [
        'App\\' => __DIR__ . '/classes/', // pl. App\Utils\Str → classes/Utils/Str.php
        ''      => __DIR__ . '/classes/', // névtelen namespace esetén is a classes/ alól
    ];

    foreach ($prefixes as $prefix => $baseDir) {
        if ($prefix !== '' && strncmp($class, $prefix, strlen($prefix)) !== 0) {
            continue; // nem ezzel a prefixszel kezdődik
        }

        $relative = ($prefix === '') ? $class : substr($class, strlen($prefix));
        $relativePath = str_replace('\\', '/', $relative) . '.php';
        $file = $baseDir . $relativePath;

        if (is_file($file)) {
            require_once $file;
            return true;
        }
    }

    return false;
}, /*prepend*/ true); // true: ez fusson a Composer előtt (ha szeretnéd)

