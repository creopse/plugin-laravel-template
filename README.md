# Plugin Template

Reference template for creating a plugin compatible with **creopse/creopse**.

---

## Structure

```sh
plugin-name/
  plugin.json                  ← manifest (required)
  composer.json                ← dev deps + build scripts
  scoper.inc.php               ← PHP-Scoper config
  bin/
    package.php                ← generates the installable ZIP
  src/
    PluginNamePlugin.php       ← entry point, implements PluginInterface
    Http/Controllers/
    Models/
    Events/
    Listeners/
  routes/
    api.php
  database/
    migrations/
  config/
    plugin-name.php
  frontend/                    ← paste your Vite build output here before packaging
  tests/                       ← has its own composer.json, never shipped in the ZIP
  dist/                        ← generated ZIP (gitignored)
  build/                       ← scoped vendor (gitignored)
```

---

## Quick Start

### 1. Rename the template

Replace all occurrences of:

| Placeholder        | Replace with                      |
|--------------------|-----------------------------------|
| `vendor`           | Your vendor namespace             |
| `plugin-name`      | Your plugin name (kebab-case)     |
| `PluginName`       | Your plugin name (PascalCase)     |
| `VendorPluginName` | Unique PHP-Scoper prefix          |

### 2. Implement the plugin

Edit `src/PluginNamePlugin.php` — this is the only required file.
All other files (routes, migrations, config, events) are optional.

### 3. Declare routes

Prefix your routes with `vendor/plugin-name` to avoid collisions:

```php
// routes/api.php
Route::prefix('vendor/plugin-name')->group(function () {
    // your endpoints
});
```

### 4. Subscribe to core events

```php
// Inside PluginNamePlugin::registerHooks()
$manager->addHook('core.some.event', [SomeListener::class, 'handle']);
```

### 5. Declare inter-plugin dependencies

```php
public function getDependencies(): array
{
    return ['vendor/other-plugin' => '^1.0'];
}
```

The PluginManager verifies that all dependencies are loaded **before** booting your plugin.

---

## Managing third-party dependencies

> **Golden rule**: do not bundle what the core already provides (Laravel, Illuminate, creopse/creopse).

If your plugin has its own Composer dependencies:

1. Add them under `require` in `composer.json`
2. Configure `scoper.inc.php` with a unique prefix
3. Run `composer scope` — generates `build/vendor/` with prefixed namespaces
4. The `build/vendor/autoload.php` is automatically loaded by the PluginManager

Without PHP-Scoper, two plugins bundling the same library at different versions will produce silent conflicts.

---

## Frontend

The frontend is Vue or React app built with Vite and is based on the [Creopse](https://github.com/creopse) plugin templates.

Build your frontend separately, then copy the **entire contents** of your build into the `frontend/` folder before running `composer build`.

```sh
your-frontend-project/
  frontend/                        ← output of `vite build`
    remoteEntry.js
    assets/

→ copy frontend/* into your-backend-project/frontend/
```

At install time, the core extracts `frontend/` into `public/creopse/plugins/vendor-plugin-name/`, making the remote available in the admin panel.

The `frontend/` folder is optional — a backend-only plugin can omit it entirely.

---

## Build & distribution

```bash
# Tests, in a real Creopse installed under tests/vendor (the first command once)
composer test:install
composer test

# Scope dependencies + generate installable ZIP
composer build

# Final ZIP in dist/
dist/vendor-plugin-name-1.0.0.zip
```

The ZIP can be uploaded directly via the administration interface.

### ZIP contents

```sh
vendor-plugin-name-1.0.0.zip
  plugin.json
  backend/                     ← PHP source + scoped vendor
  frontend/                    ← Vite build output (optional)
```

---

## PluginInterface contract

```php
interface PluginInterface
{
    public function getId(): string;        // "vendor/plugin-name"
    public function getVersion(): string;   // semver "1.0.0"
    public function getDependencies(): array;
    public function boot(PluginManager $manager): void;
}
```

### Available API on `PluginManager`

| Method                                      | Description                                              |
|---------------------------------------------|----------------------------------------------------------|
| `registerRoutes(string $path)`              | Registers a routes file under the `/api` prefix          |
| `registerMigrations(string $path)`          | Declares a migrations directory                          |
| `registerConfig(string $key, string $path)` | Injects a config accessible via `config($key)`           |
| `addHook(string $event, callable $cb)`      | Subscribes to a core event                               |
| `hasPlugin(string $id): bool`               | Checks whether another plugin is loaded                  |

---

## Development setup

### Intelephense

This template uses php-scoper which prefixes dependencies with `Isolated\` at build time.
A stub file is provided at `stubs/isolated.php` to help Intelephense resolve these types.

Add the following to your VS Code settings, adjusting the paths to match your local setup:

```json
{
    "intelephense.environment.includePaths": [
        "/absolute/path/to/creopse/vendor",
        "/absolute/path/to/creopse/src",
        "/absolute/path/to/your-plugin/stubs"
    ]
}
```

Run `composer scope` at least once before expecting full autocompletion on scoped dependencies.

---

## Pre-distribution checklist

- [ ] `plugin.json` complete and valid
- [ ] Unique ID in `vendor/plugin-name` format
- [ ] Unique PHP-Scoper prefix in `scoper.inc.php`
- [ ] Routes prefixed with `vendor/plugin-name`
- [ ] Frontend build copied into `frontend/` (if applicable)
- [ ] Passing tests (`composer test`)
- [ ] ZIP generated with `composer build`
- [ ] Tested on a fresh install via the UI
