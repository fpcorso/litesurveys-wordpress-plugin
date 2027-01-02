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
    ->withPhpSets(php74: true)
    ->withDeadCodeLevel(0)
    ->withCodeQualityLevel(0)
    ->withCodingStyleLevel(0)
    ->withTypeCoverageLevel(0)
    ->withTypeCoverageDocblockLevel(0)
    ->withSets([
        WordPressLevelSetList::UP_TO_WP_7_2,
    ]);
