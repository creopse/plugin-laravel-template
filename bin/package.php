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
|   frontend/       ← build of the Vue or React template (optional)
*/
$root    = __DIR__ . '/../';
$distDir = $root . 'dist';

// Read backend manifest
$pluginJson = json_decode(file_get_contents($root . 'plugin.json'), true);

// Only of use while developing: a site must not look for a server of the author's machine
unset($pluginJson['frontend_dev_url']);

// Merge the manifest written by the build of the frontend, if any
$frontendManifestPath = $root . 'frontend/manifest.json';
if (file_exists($frontendManifestPath)) {
    $frontendManifest = json_decode(file_get_contents($frontendManifestPath), true);

    if (!is_array($frontendManifest)) {
        fail('could not parse frontend/manifest.json — ' . json_last_error_msg());
    }
    if (empty($frontendManifest['modules'])) {
        fail('frontend/manifest.json has no modules — build the frontend with `pnpm build`');
    }
    if ($frontendManifest['id'] !== $pluginJson['id']) {
        fail("the frontend is the one of {$frontendManifest['id']}, not of {$pluginJson['id']}");
    }
    foreach ([...array_values($frontendManifest['modules']), ...$frontendManifest['styles'] ?? []] as $file) {
        if (!is_file($root . 'frontend/' . $file)) {
            fail("frontend/$file is missing — copy the whole build");
        }
    }

    // Backend fields take precedence for shared keys (id, version, etc.)
    unset($frontendManifest['development']);
    $pluginJson += $frontendManifest;

    echo "Merged frontend/manifest.json into plugin.json.\n";
} elseif (is_dir($root . 'frontend')) {
    fail('frontend/ has no manifest.json — copy the whole build');
} else {
    echo "Notice: no frontend/ folder found — backend only.\n";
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
    addDirectory($zip, $frontendPath, 'frontend/', ['manifest.json']);
}

$zip->close();
echo "Built: $zipName\n";

// -------------------------------------------------------------------------
function fail(string $message): never
{
    fwrite(STDERR, "Error: $message.\n");
    exit(1);
}

function addDirectory(ZipArchive $zip, string $dir, string $base, array $exclude = []): void
{
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS)
    );
    foreach ($iterator as $file) {
        if (in_array($file->getFilename(), $exclude)) continue;
        $relative = substr($file->getPathname(), strlen($dir) + 1);
        $zip->addFile($file->getPathname(), $base . str_replace('\\', '/', $relative));
    }
}
