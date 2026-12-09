#!/usr/bin/env bash
# Prepares the app for CI checks: env file, dependencies, key, migrated test database.
# Expects DB_HOST / DB_DATABASE / DB_USERNAME to point at the CI Postgres service.
set -euo pipefail

cp .env.example .env
sed -i \
    -e "s|^DB_HOST=.*|DB_HOST=${DB_HOST}|" \
    -e "s|^DB_DATABASE=.*|DB_DATABASE=${DB_DATABASE}|" \
    -e "s|^DB_USERNAME=.*|DB_USERNAME=${DB_USERNAME}|" \
    -e "s|^MAIL_MAILER=.*|MAIL_MAILER=log|" \
    .env

composer install --no-interaction --no-progress --prefer-dist
npm ci --no-audit --no-fund
php artisan key:generate --no-interaction
php artisan migrate --force --seed --no-interaction  # synthetic demo data only
