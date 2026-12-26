<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;

return RectorConfig::configure()
    ->withPreparedSets(deadCode: true, codeQuality: true, typeDeclarations: true, earlyReturn: true)
    ->withPaths([__DIR__ . '/app', __DIR__ . '/routes', __DIR__ . '/tests', __DIR__ . '/config/library.php'])
    ->withImportNames()
    ->withPhpSets();
