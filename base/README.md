# Plugin Name

A plugin for [Creopse](https://creopse.com).

It starts as an example that runs: a list of notes, with a table, routes behind a permission, a setting, results in the search of the panel and tests. Change it into yours, or remove what you do not need.

## Commands

| Command | What it does |
| --- | --- |
| `composer setup` | Installs a Creopse for the tests, once |
| `composer test` | Runs the plugin in this Creopse |
| `composer package` | Checks `plugin.json`, builds the panel part if there is one, and writes the ZIP in `dist/` |

If the plugin has a `panel` folder, for its pages in the admin panel:

| Command | What it does |
| --- | --- |
| `pnpm install` | Installs what it needs, once |
| `pnpm dev` | Shows the changes at once in the sites the plugin is linked to |
| `pnpm test` | Tests the pages |
| `pnpm check:ts` | Checks the types |

## Trying it on a site

From the folder of the site:

```bash
php artisan plugin:link /path/to/this/folder
php artisan plugin:enable vendor-name/plugin-name
```

The site uses the plugin from this folder. With a new migration, run `php artisan migrate`.

## Folders

```text
plugin.json           what the plugin is: its version, its pages, its settings
src/                  the PHP code; PluginNamePlugin.php is where it starts
routes/               api.php, and web.php for public pages
database/migrations/  its tables
lang/                 its texts for the server, and resources/views its views
config/config.php     its configuration, if it has one
panel/                its pages, its block of the dashboard and its texts
tests/                its tests, with a Creopse of their own
bin/, tools/          what makes the ZIP
```

A PHP library is added with `composer require`. It goes in the ZIP under another name, so that it never meets another version of it on the site.

The [guide](https://creopse.github.io/docs/developers/plugins-development/basics) explains the rest.
