<?php

declare(strict_types=1);

use Fsylum\RectorWordPress\Set\WordPressLevelSetList;
use Rector\Config\RectorConfig;

return RectorConfig::configure()
    ->withPaths([
        __DIR__ . '/litesurveys-wordpress-plugin.php',
        __DIR__ . '/includes',
        __DIR__ . '/uninstall.php',
    ])
    ->withSkip([
        __DIR__ . '/node_modules',
        __DIR__ . '/tests',
        __DIR__ . '/vendor',
    ])
    ->withCache(cacheDirectory: '/tmp/rector')
    ->withPhpSets(php83: true)
    ->withDeadCodeLevel(6)
    ->withCodeQualityLevel(6)
    ->withCodingStyleLevel(6)
    ->withTypeCoverageLevel(6)
    ->withTypeCoverageDocblockLevel(6)
    ->withSets([
        WordPressLevelSetList::UP_TO_WP_7_2,
    ]);
