<?php
/**
 * Copyright © CreateswowTech. All rights reserved.
 * See LICENSE.txt for license details.
 *
 * Minimal bootstrap for module unit tests when Magento autoload is available.
 * Prefer running via Magento root: vendor/bin/phpunit -c app/code/CreateswowTech/ProductFeed/phpunit.xml.dist
 */

declare(strict_types=1);

$magentoRootCandidates = [
    dirname(__DIR__, 7), // .../magento2 when module lives in src/app/code/Vendor/Module
    dirname(__DIR__, 6), // .../magento when module lives in app/code/Vendor/Module
    dirname(__DIR__, 5),
    getcwd(),
];

$autoloadLoaded = false;
foreach ($magentoRootCandidates as $root) {
    $autoload = $root . '/vendor/autoload.php';
    if (is_file($autoload)) {
        require_once $autoload;
        $autoloadLoaded = true;
        break;
    }
}

if (!$autoloadLoaded) {
    $moduleAutoload = dirname(__DIR__, 2) . '/vendor/autoload.php';
    if (is_file($moduleAutoload)) {
        require_once $moduleAutoload;
        $autoloadLoaded = true;
    }
}

if (!$autoloadLoaded) {
    spl_autoload_register(static function (string $class): void {
        $prefix = 'CreateswowTech\\ProductFeed\\';
        if (!str_starts_with($class, $prefix)) {
            return;
        }
        $relative = str_replace('\\', '/', substr($class, strlen($prefix)));
        $file = dirname(__DIR__, 2) . '/' . $relative . '.php';
        if (is_file($file)) {
            require_once $file;
        }
    });
}
