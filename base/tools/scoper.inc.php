<?php

/*
| Renames the libraries that the plugin brings, in them and in its own code: two plugins
| can then have the same one in two versions. What Creopse and Laravel give keeps its name.
| Used by `composer package`.
*/

$installed = json_decode((string) file_get_contents('vendor/composer/installed.json'), true);
$names = [];

foreach ($installed['packages'] ?? [] as $package) {
    foreach (['psr-4', 'psr-0'] as $kind) {
        foreach (array_keys($package['autoload'][$kind] ?? []) as $namespace) {
            $names[] = preg_quote(rtrim($namespace, '\\'), '/');
        }
    }
}

$names = implode('|', array_filter($names));

return [
    'prefix' => 'VendorName\\PluginName\\Libraries',
    'exclude-namespaces' => ['/^(?!(?:'.$names.')(?:\\\\|$))/i'],
    'expose-global-constants' => false,
    'expose-global-classes' => false,
    'expose-global-functions' => false,
];
