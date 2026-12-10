#!/usr/bin/env bash
# Arma el zip para Donweb: código + vendor (sin dependencias de desarrollo),
# .env de producción con APP_KEY nueva y la carpeta public_html lista.
set -euo pipefail
RAIZ="$(cd "$(dirname "$0")/.." && pwd)"
SALIDA="${1:-$RAIZ/../estudio-valenzuela-sitio.zip}"
TMP="$(mktemp -d)"
mkdir -p "$TMP/estudio-valenzuela"
cd "$RAIZ"
tar cf - --exclude=./vendor --exclude=./.env --exclude=./tests --exclude=./phpunit.xml \
  --exclude=./deploy --exclude=./.git --exclude='./storage/logs/*.log' \
  --exclude='./storage/framework/sessions/*' --exclude='./storage/framework/views/*.php' \
  --exclude='./bootstrap/cache/*.php' . | (cd "$TMP/estudio-valenzuela" && tar xf -)
cd "$TMP/estudio-valenzuela"
composer install --no-dev --prefer-dist --optimize-autoloader --classmap-authoritative --no-interaction
cp .env.example .env
sed -i "s|^APP_KEY=.*|APP_KEY=base64:$(head -c 32 /dev/urandom | base64)|" .env
cp -a public "$TMP/public_html"
cp "$RAIZ/deploy/index-public_html.php" "$TMP/public_html/index.php"
cp "$RAIZ/deploy/LEEME.md" "$TMP/LEEME.md"
cd "$TMP" && rm -f "$SALIDA" && zip -qr -X "$SALIDA" LEEME.md estudio-valenzuela public_html
rm -rf "$TMP"
echo "Zip generado: $SALIDA"
