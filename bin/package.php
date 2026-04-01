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
$root    = __DIR__ . '/../';
$distDir = $root . 'dist';

// Read backend manifest
$pluginJson = json_decode(file_get_contents($root . 'plugin.json'), true);

// Merge frontend manifest if present
$frontendManifestPath = $root . 'frontend/manifest.jsonc';
if (file_exists($frontendManifestPath)) {
    $raw             = file_get_contents($frontendManifestPath);
    $stripped        = preg_replace('~//[^\n]*|/\*.*?\*/~s', '', $raw);
    $frontendManifest = json_decode($stripped, true);

    if (json_last_error() !== JSON_ERROR_NONE) {
        echo "Error: could not parse frontend/manifest.jsonc — " . json_last_error_msg() . "\n";
        exit(1);
    }

    // Remove frontend dev URL
    if (array_key_exists('frontend_dev_url', $pluginJson)) {
        unset($pluginJson['frontend_dev_url']);
    }

    // Backend fields take precedence for shared keys (id, version, etc.)
    // Frontend-specific fields are merged in
    $frontendOnly = array_diff_key($frontendManifest, $pluginJson);
    $pluginJson   = array_merge($pluginJson, $frontendOnly);

    echo "Merged frontend/manifest.jsonc into plugin.json.\n";
} else {
    echo "Notice: no frontend/manifest.jsonc found — skipping merge.\n";
}

$id      = str_replace('/', '-', $pluginJson['id']);
$version = $pluginJson['version'];
$zipName = "$distDir/$id-$version.zip";

if (!is_dir($distDir)) mkdir($distDir, 0755, true);
if (file_exists($zipName)) unlink($zipName);

$zip = new ZipArchive();
$zip->open($zipName, ZipArchive::CREATE);

// Root manifest — merged version
$zip->addFromString('plugin.json', json_encode($pluginJson, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));

// Backend — PHP source + scoped vendor
$backend = [
    'src/'          => 'backend/src/',
    'routes/'       => 'backend/routes/',
    'database/'     => 'backend/database/',
    'config/'       => 'backend/config/',
    'build/vendor/' => 'backend/vendor/', // only present after `composer scope`
];

foreach ($backend as $source => $target) {
    $fullPath = realpath($root . $source);
    if (!$fullPath || !is_dir($fullPath)) continue;
    addDirectory($zip, $fullPath, $target);
}

// Frontend — optional Vite build output
$frontendPath = realpath($root . 'frontend');
if ($frontendPath && is_dir($frontendPath)) {
    addDirectory($zip, $frontendPath, 'frontend/', ['manifest.jsonc']);
} else {
    echo "Notice: no frontend/ folder found — skipping.\n";
}

$zip->close();
echo "Built: $zipName\n";

// -------------------------------------------------------------------------
function addDirectory(ZipArchive $zip, string $dir, string $base, array $exclude = []): void
{
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS)
    );
    foreach ($iterator as $file) {
        if (in_array($file->getFilename(), $exclude)) continue;
        $relative = $base . str_replace($dir, '', $file->getPathname());
        $zip->addFile($file->getPathname(), ltrim($relative, '/\\'));
    }
}
