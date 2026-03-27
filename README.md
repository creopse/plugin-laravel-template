# Plugin Template

Template de référence pour créer un plugin compatible avec **creopse/creopse**.

---

## Structure

```sh
plugin-name/
  plugin.json                  ← manifest (obligatoire)
  composer.json                ← deps de dev + scripts de build
  scoper.inc.php               ← config PHP-Scoper
  bin/
    package.php                ← génère le ZIP installable
  src/
    PluginNamePlugin.php       ← point d\'entrée, implémente PluginInterface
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
  resources/                   ← assets si nécessaire
  tests/
  dist/                        ← ZIP généré (gitignored)
  build/                       ← vendor scopé (gitignored)
```

---

## Démarrage rapide

### 1. Renommer le template

Remplacer toutes les occurrences de :

| Placeholder        | Remplacer par                     |
|--------------------|-----------------------------------|
| `vendor`           | Ton namespace vendor              |
| `plugin-name`      | Le nom de ton plugin (kebab).     |
| `PluginName`       | Le nom de ton plugin (PascalCase) |
| `VendorPluginName` | Préfixe PHP-Scoper unique         |

### 2. Implémenter le plugin

Éditer `src/PluginNamePlugin.php` — c'est le seul fichier obligatoire.
Les autres fichiers (routes, migrations, config, events) sont optionnels.

### 3. Déclarer les routes

Préfixer tes routes avec `vendor/plugin-name` pour éviter les collisions :

```php
// routes/api.php
Route::prefix('vendor/plugin-name')->group(function () {
    // tes endpoints
});
```

### 4. S'abonner aux événements du core

```php
// Dans PluginNamePlugin::registerHooks()
$manager->addHook('core.some.event', [SomeListener::class, 'handle']);
```

### 5. Déclarer des dépendances inter-plugins

```php
public function getDependencies(): array
{
    return ['vendor/other-plugin' => '^1.0'];
}
```

Le PluginManager vérifie que les dépendances sont chargées **avant** de booter ton plugin.

---

## Gestion des dépendances tierces

> **Règle d'or** : ne pas bundler ce que le core fournit déjà (Laravel, Illuminate, creopse/creopse).

Si ton plugin a des dépendances Composer propres :

1. Les ajouter dans `composer.json` sous `require`
2. Configurer `scoper.inc.php` avec un préfixe unique
3. Lancer `composer scope` — génère `build/vendor/` avec les namespaces préfixés
4. Le `build/vendor/autoload.php` est automatiquement chargé par le PluginManager

Sans PHP-Scoper, deux plugins bundlant la même lib en versions différentes produiront des conflits silencieux.

---

## Build & distribution

```bash
# Tests
composer test

# Scope les dépendances + génère le ZIP installable
composer build

# ZIP final dans dist/
dist/vendor-plugin-name-1.0.0.zip
```

Le ZIP est directement uploadable via l'interface d'administration.

---

## Contrat PluginInterface

```php
interface PluginInterface
{
    public function getId(): string;        // "vendor/plugin-name"
    public function getVersion(): string;   // semver "1.0.0"
    public function getDependencies(): array;
    public function boot(PluginManager $manager): void;
}
```

### API disponible sur `PluginManager`

| Méthode                                     | Description                                           |
|---------------------------------------------|-------------------------------------------------------|
| `registerRoutes(string $path)`              | Enregistre un fichier de routes sous le prefix `/api` |
| `registerMigrations(string $path)`          | Déclare un dossier de migrations                      |
| `registerConfig(string $key, string $path)` | Injecte une config accessible via `config($key)`      |
| `addHook(string $event, callable $cb)`      | S'abonne à un événement du core                       |
| `hasPlugin(string $id): bool`               | Vérifie qu'un autre plugin est chargé                 |

---

## Checklist avant distribution

- [ ] `plugin.json` complet et valide
- [ ] ID unique au format `vendor/plugin-name`
- [ ] Préfixe PHP-Scoper unique dans `scoper.inc.php`
- [ ] Routes préfixées avec `vendor/plugin-name`
- [ ] Tests passants (`composer test`)
- [ ] ZIP généré avec `composer build`
- [ ] Testé en installation fraîche via l'UI
