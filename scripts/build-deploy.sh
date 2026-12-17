#!/usr/bin/env bash
# Builds deploy/htdocs/ — the exact contents to upload to InfinityFree's htdocs.
#
#   deploy/htdocs/              -> Nuxt static card (nuxt generate)
#   deploy/htdocs/backend/      -> Laravel public files (index.php, .htaccess, storage/)
#   deploy/htdocs/backend/laravel/ -> Laravel app code + vendor (blocked from the web)
#   deploy/database.sql         -> import with phpMyAdmin
#
# Usage (Git Bash, from the project root):  bash scripts/build-deploy.sh
set -euo pipefail

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
OUT="$ROOT/deploy"
HT="$OUT/htdocs"
API_BASE="${NUXT_PUBLIC_API_BASE:-/backend}"
MYSQL_BIN="${MYSQL_BIN:-/c/xampp/mysql/bin}"

echo "==> Cleaning $OUT"
# Empty the folder rather than deleting it (Windows can't remove a folder an editor has open).
# The one-off SQL update files (update-*.sql) are kept.
mkdir -p "$OUT"
find "$OUT" -mindepth 1 -maxdepth 1 ! -name 'update-*.sql' -exec rm -rf {} +
mkdir -p "$HT/backend/laravel"

echo "==> Building Nuxt (apiBase=$API_BASE)"
cd "$ROOT"
# MSYS2_ENV_CONV_EXCL stops Git Bash turning "/backend" into a Windows path.
# Each build puts its JS/CSS in a new folder (_nuxt/v<timestamp>/). The host caches "not found"
# answers, so reusing old URLs can keep serving a 404 even after the files are uploaded.
ASSETS_DIR="/_nuxt/v$(date +%Y%m%d%H%M%S)/"
echo "    assets dir: $ASSETS_DIR"
MSYS2_ENV_CONV_EXCL="NUXT_PUBLIC_API_BASE;NUXT_APP_BUILD_ASSETS_DIR" \
  NUXT_APP_BUILD_ASSETS_DIR="$ASSETS_DIR" NUXT_PUBLIC_API_BASE="$API_BASE" npx nuxi generate
cp -r "$ROOT/.output/public/." "$HT/"

echo "==> Copying Laravel app"
cd "$ROOT/backend"
tar -cf - \
  --exclude=./vendor --exclude=./node_modules --exclude=./tests \
  --exclude=./public --exclude=./.env --exclude=./.git \
  --exclude='./storage/logs/*.log' --exclude='./storage/app/public/*' \
  --exclude='./storage/framework/sessions/*' --exclude='./storage/framework/views/*' \
  --exclude='./storage/framework/cache/data/*' --exclude='./bootstrap/cache/*.php' \
  --exclude=./database/database.sqlite --exclude=./phpunit.xml --exclude=./.phpunit.result.cache \
  . | tar -xf - -C "$HT/backend/laravel"

echo "==> Installing production dependencies (no dev)"
cd "$HT/backend/laravel"
composer install --no-dev --optimize-autoloader --no-interaction --no-progress

echo "==> Laravel public files -> backend/"
cp "$ROOT/backend/public/.htaccess" "$ROOT/backend/public/favicon.ico" "$ROOT/backend/public/robots.txt" "$HT/backend/"
mkdir -p "$HT/backend/storage/profile"
if [ -d "$ROOT/backend/storage/app/public/profile" ]; then
  cp -r "$ROOT/backend/storage/app/public/profile/." "$HT/backend/storage/profile/" 2>/dev/null || true
fi

cat > "$HT/backend/index.php" <<'PHP'
<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// The Laravel app lives in ./laravel (blocked from the web by laravel/.htaccess).
if (file_exists($maintenance = __DIR__.'/laravel/storage/framework/maintenance.php')) {
    require $maintenance;
}

require __DIR__.'/laravel/vendor/autoload.php';

/** @var Application $app */
$app = require_once __DIR__.'/laravel/bootstrap/app.php';

// This folder is the public web root.
$app->usePublicPath(__DIR__);

$app->handleRequest(Request::capture());
PHP

cat > "$HT/backend/laravel/.htaccess" <<'HT'
# Never serve app code, .env, vendor, etc.
<IfModule mod_authz_core.c>
    Require all denied
</IfModule>
<IfModule !mod_authz_core.c>
    Order deny,allow
    Deny from all
</IfModule>
HT

# Production .env template (fill it in, save as backend/laravel/.env on the server)
cat > "$HT/backend/laravel/.env.production.example" <<'ENV'
APP_NAME="Card Admin"
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL=https://my-nfc.page.gd/backend

LOG_CHANNEL=single
LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST=
DB_PORT=3306
DB_DATABASE=
DB_USERNAME=
DB_PASSWORD=

SESSION_DRIVER=database
SESSION_LIFETIME=120
SESSION_SECURE_COOKIE=true
CACHE_STORE=database
QUEUE_CONNECTION=sync

# Uploaded photos go to backend/storage (no symlink needed)
PUBLIC_STORAGE_IN_WEBROOT=true

FRONTEND_URLS=https://my-nfc.page.gd
ENV

echo "==> Exporting database (structure + profile, links, admin user)"
DUMP_OPTS="-u root --skip-lock-tables --skip-add-locks --skip-comments --no-tablespaces --default-character-set=utf8mb4"
{
  "$MYSQL_BIN/mysqldump.exe" $DUMP_OPTS --no-data nfc_card
  "$MYSQL_BIN/mysqldump.exe" $DUMP_OPTS --no-create-info nfc_card migrations users profiles social_links
} > "$OUT/database.sql"

echo "==> Zipping"
cd "$HT"
# Windows' bsdtar writes a standard zip with forward-slash paths (Linux-safe).
/c/Windows/System32/tar.exe -a -cf ../htdocs.zip *
# Card-only zip: upload + Unzip in htdocs/ when only the frontend changed.
/c/Windows/System32/tar.exe -a -cf ../frontend.zip index.html 200.html 404.html _payload.json favicon.ico robots.txt images _nuxt

echo
echo "Done:"
echo "  $HT            -> upload contents into InfinityFree htdocs/"
echo "  $OUT/htdocs.zip -> same thing zipped (upload + Unzip in File Manager)"
echo "  $OUT/database.sql -> import in phpMyAdmin"
