#!/usr/bin/env bash
# Deploy the current checkout on the server. Run from the repository root.
set -euo pipefail
cd "$(dirname "$0")/../.."

(cd api && composer install --no-dev --optimize-autoloader --no-interaction \
  && php artisan down --retry=30 \
  && php artisan migrate --force \
  && php artisan config:cache && php artisan route:cache && php artisan view:cache \
  && php artisan queue:restart \
  && php artisan up)

(cd frontend && npm ci && npm run build)
echo "Deployed."
