<?php

declare(strict_types=1);

use ShipMonk\ComposerDependencyAnalyser\Config\Configuration;
use ShipMonk\ComposerDependencyAnalyser\Config\ErrorType;

return (new Configuration())
    ->addPathToExclude(__DIR__ . '/tests')

    // Virtual packages: they make the application install a PSR-18 client and PSR-17 factories, which php-http/discovery finds at runtime
    ->ignoreErrorsOnPackages(['psr/http-client-implementation', 'psr/http-factory-implementation'], [ErrorType::UNUSED_DEPENDENCY])
;
