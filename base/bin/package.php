<?php

/*
| Writes the ZIP of the plugin in dist/, ready for the Plugins page of any site:
|
|   plugin.json   the manifest, with what the build of the panel says
|   backend/      the PHP code, with the libraries it needs
|   frontend/     what it adds to the admin panel
*/

use Creopse\Creopse\Support\PluginManifest;

chdir(dirname(__DIR__));

const SERVER_FOLDERS = ['src', 'routes', 'config', 'database', 'resources', 'lang'];

function fail(string $message): never
{
    fwrite(STDERR, "\n✖ $message\n");
    exit(1);
}

function run(string $command): void
{
    echo "\n> $command\n";
    passthru($command, $code);

    if ($code !== 0) {
        fail("This command failed: $command");
    }
}

/** @return array<string, mixed> */
function readJson(string $file): array
{
    $content = json_decode((string) file_get_contents($file), true);

    return is_array($content) ? $content : fail("$file cannot be read: ".json_last_error_msg());
}

/** @return array<string, string> the path of each file, by its name in the ZIP */
function filesIn(string $folder, string $as): array
{
    $files = [];
    $all = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($folder, FilesystemIterator::SKIP_DOTS));

    foreach ($all as $file) {
        $name = str_replace('\\', '/', substr($file->getPathname(), strlen($folder) + 1));

        if ($file->isFile() && $file->getFilename() !== '.DS_Store') {
            $files["$as/$name"] = $file->getPathname();
        }
    }

    ksort($files);

    return $files;
}

function deleteFolder(string $folder): void
{
    foreach (is_dir($folder) ? array_diff(scandir($folder), ['.', '..']) : [] as $name) {
        $path = "$folder/$name";
        is_dir($path) && ! is_link($path) ? deleteFolder($path) : unlink($path);
    }

    is_dir($folder) && rmdir($folder);
}

// -----------------------------------------------------------------------------
// The manifest
// -----------------------------------------------------------------------------

if (! is_file('tests/vendor/autoload.php')) {
    fail('Run `composer setup` first.');
}

require 'tests/vendor/autoload.php';

$manifest = readJson('plugin.json');

if ($errors = PluginManifest::errors($manifest)) {
    fail("plugin.json:\n  - ".implode("\n  - ", $errors));
}

if (! class_exists($manifest['plugin'])) {
    fail("plugin.json: the class {$manifest['plugin']} was not found in src/.");
}

// -----------------------------------------------------------------------------
// The panel
// -----------------------------------------------------------------------------

$files = [];

if (is_file('package.json')) {
    $manager = match (true) {
        is_file('package-lock.json') => 'npm',
        is_file('yarn.lock') => 'yarn',
        default => 'pnpm',
    };

    is_dir('node_modules') || run("$manager install");
    run("$manager run build");

    $built = readJson('frontend/manifest.json');
    // The plugin.json has the last word
    $manifest += $built;
    $files += filesIn('frontend', 'frontend');
    unset($files['frontend/manifest.json']);
}

// -----------------------------------------------------------------------------
// The server
// -----------------------------------------------------------------------------

$source = '.';
$libraries = array_filter(
    array_keys(readJson('composer.json')['require'] ?? []),
    fn (string $name) => str_contains($name, '/'),
);

if ($libraries) {
    // Without what is only of use to develop
    run('composer install --no-dev --no-interaction --no-progress');
    is_file('tools/vendor/bin/php-scoper') || run('composer update -d tools --no-interaction --no-progress');

    $source = 'build';
    deleteFolder($source);

    $paths = array_filter([...SERVER_FOLDERS, 'vendor', 'composer.json'], file_exists(...));
    run('php tools/vendor/bin/php-scoper add-prefix --config=tools/scoper.inc.php --output-dir=build --force --no-interaction '.implode(' ', $paths));
    run('composer dump-autoload -d build --no-dev --classmap-authoritative --no-interaction');
}

foreach (SERVER_FOLDERS as $folder) {
    if (is_dir("$source/$folder")) {
        $files += filesIn("$source/$folder", "backend/$folder");
    }
}

if ($libraries) {
    $files += filesIn("$source/vendor", 'backend/vendor');
}

// -----------------------------------------------------------------------------
// The ZIP
// -----------------------------------------------------------------------------

$name = str_replace('/', '-', $manifest['id'])."-{$manifest['version']}.zip";
is_dir('dist') || mkdir('dist');

$zip = new ZipArchive;

if ($zip->open("dist/$name", ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
    fail("dist/$name cannot be written.");
}

$zip->addFromString('plugin.json', json_encode($manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));

foreach ($files as $as => $file) {
    $zip->addFile($file, $as);
}

$zip->close() || fail("dist/$name cannot be written.");

printf("\n✔ dist/%s (%d files, %d KB)\n", $name, count($files) + 1, ceil(filesize("dist/$name") / 1024));
