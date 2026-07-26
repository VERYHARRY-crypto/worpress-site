#!/usr/bin/env bash
set -euo pipefail
ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
DIST="$ROOT/dist"
rm -rf "$DIST"
mkdir -p "$DIST"
(
  cd "$ROOT/wp-content/themes"
  zip -qr "$DIST/gaming-marketplace-theme.zip" gaming-marketplace -x '*.DS_Store'
)
(
  cd "$ROOT/wp-content/plugins"
  zip -qr "$DIST/gaming-marketplace-core.zip" gaming-marketplace-core -x '*.DS_Store'
)
printf 'Created:\n  %s\n  %s\n' "$DIST/gaming-marketplace-theme.zip" "$DIST/gaming-marketplace-core.zip"
