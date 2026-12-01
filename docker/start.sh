#!/bin/sh
set -e

APP_KEY="$(php -r '$k = getenv("APP_KEY"); if ($k !== false && str_starts_with($k, "base64:") && strlen(base64_decode(substr($k, 7), true) ?: "") === 32) { echo $k; } elseif ($k !== false && strlen($k) === 32) { echo $k; } else { echo "base64:" . base64_encode(random_bytes(32)); }')"
export APP_KEY

php artisan migrate --force
php artisan db:seed --force
php artisan storage:link || true
php artisan config:cache

exec apache2-foreground
