#!/usr/bin/env bash
set -euo pipefail

ROOT_DIR="$(cd "$(dirname "$0")" && pwd)"
THEME_DIR="$ROOT_DIR/f7pb-mvp"
DIST_DIR="$ROOT_DIR/dist"
ZIP_PATH="$DIST_DIR/f7pb-mvp.zip"

if [ ! -f "$THEME_DIR/style.css" ]; then
  echo "Erro: $THEME_DIR/style.css não encontrado."
  exit 1
fi

mkdir -p "$DIST_DIR"
rm -f "$ZIP_PATH"

(
  cd "$ROOT_DIR"
  zip -qr "$ZIP_PATH" f7pb-mvp
)

echo "ZIP gerado com sucesso: $ZIP_PATH"
unzip -l "$ZIP_PATH" | sed -n '1,20p'
