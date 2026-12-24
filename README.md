# Creopse plugin template

What `creopse plugin create` starts a plugin from. There is nothing to clone or to rename by hand:

```bash
npm install -g @creopse/cli
creopse plugin create acme/shop --panel vue   # or react, or none for PHP code only
```

The [guide](https://creopse.github.io/docs/developers/plugins-development/basics) goes from there to a plugin installed on a site.

## What is here

| Folder | Holds |
| --- | --- |
| `base/` | What every plugin has: the PHP code, its tests, and the script that makes the ZIP |
| `vue/` | Its `plugin.json` and its panel part in Vue |
| `react/` | The same in React |
| `server/` | Its `plugin.json` when it adds nothing to the panel |

The command lays one of the last three over `base/`, then puts the names of the plugin in place of these:

| In the template | For `acme/my-shop` |
| --- | --- |
| `vendor-name`, `plugin-name` | `acme`, `my-shop` |
| `plugin_name` | `my_shop` |
| `VendorName`, `PluginName` | `Acme`, `MyShop` |
| `Vendor Name`, `Plugin Name` | `Acme`, `My shop`, or the title that was given |

## Changing the template

Write a plugin from your copy, and work on it as its author would:

```bash
creopse plugin create acme/shop --panel vue --template /path/to/this/folder --folder /tmp/shop
cd /tmp/shop
composer setup && composer test
pnpm install && pnpm test && pnpm check:ts
composer package
```

The workflow of this repository does the same for the three kinds.

## Licence

[MIT-0](LICENSE): a plugin made from this template is yours. Choose its licence, with no notice of ours to keep. Creopse itself has [its own licence](https://github.com/creopse/laravel-package/blob/master/LICENSE.md).
