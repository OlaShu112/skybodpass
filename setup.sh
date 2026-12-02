#!/usr/bin/env bash
# skybodpass one-command setup. Requires: PHP 8.2+, Composer, Node 20+, MySQL/MariaDB running.
# Usage: DB_USERNAME=root DB_PASSWORD=secret ./setup.sh
set -euo pipefail
ROOT="$(cd "$(dirname "$0")" && pwd)"
DB_NAME="${DB_DATABASE:-skybodpass}"
DB_USER="${DB_USERNAME:-root}"
DB_PASS="${DB_PASSWORD:-}"

for c in php composer node npm mysql; do
  command -v "$c" >/dev/null || { echo "Missing required tool: $c"; exit 1; }
done

echo "==> Creating database $DB_NAME"
MYSQL_PWD="$DB_PASS" mysql -u "$DB_USER" -e "CREATE DATABASE IF NOT EXISTS \`$DB_NAME\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

echo "==> Backend"
cd "$ROOT/api"
composer install --no-interaction
[ -f .env ] || cp .env.example .env
sed -i.bak "s/^DB_DATABASE=.*/DB_DATABASE=$DB_NAME/; s/^DB_USERNAME=.*/DB_USERNAME=$DB_USER/; s/^DB_PASSWORD=.*/DB_PASSWORD=$DB_PASS/" .env && rm -f .env.bak
php artisan key:generate --force
php artisan migrate --seed --force
php artisan storage:link || true

echo "==> Frontend"
cd "$ROOT/frontend"
npm install

cat <<MSG

Done. Start both servers in two terminals:
  (cd api  && php artisan serve)     # http://localhost:8000
  (cd frontend && npm run dev)           # http://localhost:5173

Dev logins (local only, password "password"): admin@skybodpass.test (Super Admin), senior@skybodpass.test, officer@skybodpass.test
MSG
