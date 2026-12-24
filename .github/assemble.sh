#!/usr/bin/env bash
# Writes the plugin acme/shop as `creopse plugin create` does.
# Usage: assemble.sh <vue|react|server> <folder>
set -euo pipefail

cd "$(dirname "$0")/.."
mkdir -p "$2"
cp -R base/. "$1"/. "$2"
cd "$2"

find . -type f -exec sed -i.bak \
  -e 's/Vendor Name/Acme/g; s/VendorName/Acme/g; s/vendor-name/acme/g' \
  -e 's/Plugin Name/Shop/g; s/PluginName/Shop/g; s/plugin-name/shop/g; s/plugin_name/shop/g' {} +
find . -name '*.bak' -delete
find . -depth \( -name '*PluginName*' -o -name '*plugin_name*' \) | while read -r file; do
  mv "$file" "$(dirname "$file")/$(basename "$file" | sed 's/PluginName/Shop/; s/plugin_name/shop/')"
done
