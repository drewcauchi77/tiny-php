<?php

declare(strict_types=1);

use Rector\Caching\ValueObject\Storage\FileCacheStorage;
use Rector\Config\RectorConfig;
use Rector\Exception\Configuration\InvalidConfigurationException;
use Rector\TypeDeclaration\Rector\StmtsAwareInterface\DeclareStrictTypesRector;

try {
    return RectorConfig::configure()
        ->withPhpSets(php84: true)
        ->withImportNames(
            removeUnusedImports: true,
        )
        ->withCache(
            cacheDirectory: __DIR__ . '/tmp/rector',
            cacheClass: FileCacheStorage::class,
        )
        ->withPaths([
            __DIR__.'/public',
            __DIR__.'/src',
            __DIR__.'/tests',
            __DIR__.'/views',
        ])
        ->withPreparedSets(
            deadCode: true,
            codeQuality: true,
            codingStyle: true,
            typeDeclarations: true,
            privatization: true,
            earlyReturn: true,
        )
        ->withRules([
            DeclareStrictTypesRector::class,
        ])
    ;
} catch (InvalidConfigurationException $e) {
    throw new InvalidConfigurationException($e->getMessage());
}
