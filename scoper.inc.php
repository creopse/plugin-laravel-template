<?php

declare(strict_types=1);

use Isolated\Symfony\Component\Finder\Finder;

/*
|--------------------------------------------------------------------------
| PHP-Scoper Configuration
|--------------------------------------------------------------------------
| Prefixes all bundled third-party dependencies to avoid conflicts with
| other plugins or the core that may load the same libraries.
|
| Run: composer scope
| Output: build/vendor/ (included in the final ZIP)
|
| DO NOT prefix:
|   - Your own plugin namespace
|   - Laravel/Illuminate classes (provided by the core)
|   - creopse/creopse classes (provided by the core)
*/

return [
    'prefix' => 'VendorPluginName\\Dependencies',

    'exclude-namespaces' => [
        'Vendor\\PluginName',
        'Illuminate',
        'Creopse\\Creopse',
        'Symfony\\Component\\HttpFoundation', // already in Laravel
    ],

    'exclude-classes' => [],

    'patchers' => [],

    'finders' => [
        Finder::create()
            ->files()
            ->ignoreVCS(true)
            ->notName('/LICENSE|.*\.md|.*\.dist|Makefile|composer\.json|composer\.lock/')
            ->exclude([
                'doc',
                'test',
                'test_old',
                'tests',
                'Tests',
                'vendor-bin',
                'humbug',
                'phpunit',
                'mockery',
                'sebastian',
                'nikic',
            ])
            ->in(__DIR__ . '/vendor'),

        Finder::create()->append([
            'composer.json',
        ]),
    ],
];
