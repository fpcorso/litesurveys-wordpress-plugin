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
    ->withPhpSets(php81: true)
    ->withDeadCodeLevel(2)
    ->withCodeQualityLevel(2)
    ->withCodingStyleLevel(2)
    ->withTypeCoverageLevel(2)
    ->withTypeCoverageDocblockLevel(2)
    ->withSets([
        WordPressLevelSetList::UP_TO_WP_7_2,
    ]);
