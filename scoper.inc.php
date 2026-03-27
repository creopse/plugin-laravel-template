<?php

declare(strict_types=1);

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
];
