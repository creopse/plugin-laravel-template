<?php

/*
|--------------------------------------------------------------------------
| package.php — Build script
|--------------------------------------------------------------------------
| Generates the installable ZIP from the plugin source + scoped vendor.
|
| Usage: php bin/package.php
| Output: dist/vendor-plugin-name-{version}.zip
*/

$manifest = json_decode(file_get_contents(__DIR__.'/../plugin.json'), true);
$id       = str_replace('/', '-', $manifest['id']);
$version  = $manifest['version'];
$distDir  = __DIR__.'/../dist';
$zipName  = "$distDir/$id-$version.zip";

if (!is_dir($distDir)) mkdir($distDir, 0755, true);
if (file_exists($zipName)) unlink($zipName);

$zip = new ZipArchive();
$zip->open($zipName, ZipArchive::CREATE);

$include = [
    'plugin.json',
    'src/',
    'routes/',
    'database/',
    'config/',
    'resources/',
    'build/vendor/', // scoped deps — only present after `composer scope`
];

foreach ($include as $entry) {
    $fullPath = realpath(__DIR__.'/../'.$entry);
    if (!$fullPath || !file_exists($fullPath)) continue;

    if (is_dir($fullPath)) {
        addDirectory($zip, $fullPath, $entry);
    } else {
        $zip->addFile($fullPath, $entry);
    }
}

$zip->close();

echo "Built: $zipName\n";

// -------------------------------------------------------------------------

function addDirectory(ZipArchive $zip, string $dir, string $base): void
{
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS)
    );

    foreach ($iterator as $file) {
        $relative = $base.str_replace($dir, '', $file->getPathname());
        $zip->addFile($file->getPathname(), ltrim($relative, '/'));
    }
}
