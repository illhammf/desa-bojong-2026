#!/usr/bin/env bash
# Server lokal untuk uji Playwright. Memakai SQLite sementara agar data
# pengembangan di src/.env tidak tersentuh.
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$ROOT/src"

if ! command -v php >/dev/null 2>&1; then
    echo "PHP tidak ditemukan di PATH. Pasang PHP 8.3 atau jalankan E2E terhadap Docker dengan E2E_BASE_URL." >&2
    exit 1
fi

if [ ! -f vendor/autoload.php ]; then
    echo "src/vendor belum ada. Jalankan 'composer install' di folder src terlebih dahulu." >&2
    exit 1
fi

if [ ! -f .env ]; then
    cp .env.example .env
fi

if ! grep -q '^APP_KEY=base64:' .env; then
    php artisan key:generate --force >/dev/null
fi

HOST="${E2E_HOST:-127.0.0.1}"
PORT="${E2E_PORT:-8000}"
BASE_URL="${E2E_BASE_URL:-http://${HOST}:${PORT}}"
DB="${E2E_DB_DATABASE:-/tmp/opencode/desa-bojong-e2e.sqlite}"

mkdir -p "$(dirname "$DB")"
rm -f "$DB"
touch "$DB"

export APP_ENV=local
export APP_DEBUG=true
export APP_URL="$BASE_URL"
export ASSET_URL="$BASE_URL"
export DB_CONNECTION=sqlite
export DB_DATABASE="$DB"
export CACHE_STORE=file
export SESSION_DRIVER=file
export QUEUE_CONNECTION=sync
export MAIL_MAILER=array
export BCRYPT_ROUNDS=4
export PHP_CLI_SERVER_WORKERS="${PHP_CLI_SERVER_WORKERS:-4}"
export LOG_CHANNEL=stderr

php artisan optimize:clear >/dev/null
php artisan migrate:fresh --seed --force >/dev/null
php artisan storage:link --relative --force >/dev/null 2>&1 || true

echo "E2E server: ${BASE_URL} (SQLite: ${DB})"
exec php artisan serve --host="$HOST" --port="$PORT" --no-reload
