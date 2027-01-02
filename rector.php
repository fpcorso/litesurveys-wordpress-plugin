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
    ->withPhpSets(php80: true)
    ->withDeadCodeLevel(1)
    ->withCodeQualityLevel(1)
    ->withCodingStyleLevel(1)
    ->withTypeCoverageLevel(1)
    ->withTypeCoverageDocblockLevel(1)
    ->withSets([
        WordPressLevelSetList::UP_TO_WP_7_2,
    ]);
