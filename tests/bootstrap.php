<?php

/**
 * Loads this package's own test helpers.
 *
 * Summary: adds the package's tests folder to the host application's class loader.
 * Issue: three tests stopped with "FakeSourcePublicationPort not found", because an app
 * that loads the package from its folder never reads this package's autoload-dev entry.
 * Solution: register that same entry here, which every host's package test runner loads,
 * instead of adding test classes to each application's production class map.
 */

$packageRoot = dirname(__DIR__);
$hostAutoload = dirname($packageRoot, 3).'/vendor/autoload.php';
$loader = require is_file($hostAutoload) ? $hostAutoload : $packageRoot.'/vendor/autoload.php';
$loader->addPsr4('hexa_package_publication_onboarding\\Tests\\', __DIR__);
