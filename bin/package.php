<?php

/*
|--------------------------------------------------------------------------
| package.php — Build script
|--------------------------------------------------------------------------
| Generates the installable ZIP from the plugin source + scoped vendor.
|
| Usage: php bin/package.php
| Output: dist/vendor-plugin-name-{version}.zip
|
| ZIP structure:
|   plugin.json
|   backend/        ← PHP source + scoped vendor (build/vendor/)
|   frontend/       ← Vite build output (optional)
*/

$root     = __DIR__.'/../';
$manifest = json_decode(file_get_contents($root.'plugin.json'), true);
$id       = str_replace('/', '-', $manifest['id']);
$version  = $manifest['version'];
$distDir  = $root.'dist';
$zipName  = "$distDir/$id-$version.zip";

if (!is_dir($distDir)) mkdir($distDir, 0755, true);
if (file_exists($zipName)) unlink($zipName);

$zip = new ZipArchive();
$zip->open($zipName, ZipArchive::CREATE);

// Root manifest
$zip->addFile($root.'plugin.json', 'plugin.json');

// Backend — PHP source + scoped vendor
$backend = [
    'src/'      => 'backend/src/',
    'routes/'   => 'backend/routes/',
    'database/' => 'backend/database/',
    'config/'   => 'backend/config/',
    'build/vendor/' => 'backend/vendor/', // only present after `composer scope`
];

foreach ($backend as $source => $target) {
    $fullPath = realpath($root.$source);
    if (!$fullPath || !is_dir($fullPath)) continue;
    addDirectory($zip, $fullPath, $target);
}

// Frontend — optional Vite build output
$frontendPath = realpath($root.'frontend');
if ($frontendPath && is_dir($frontendPath)) {
    addDirectory($zip, $frontendPath, 'frontend/');
} else {
    echo "Notice: no frontend/ folder found — skipping.\n";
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
        $zip->addFile($file->getPathname(), ltrim($relative, '/\\'));
    }
}