#!/usr/bin/env bash
# Installs the CI toolchain on top of php:8.4.22-cli-bookworm.
# Used by .gitlab-ci.yml and runnable locally in the same image for verification.
set -euo pipefail

NODE_VERSION="${NODE_VERSION:-26.14.0}"

apt-get update -qq
apt-get install -y -qq --no-install-recommends \
    git unzip xz-utils curl ca-certificates \
    libpq-dev libicu-dev libzip-dev libpng-dev >/dev/null

docker-php-ext-install -j"$(nproc)" pdo_pgsql intl zip gd >/dev/null

# Composer: official installer, verified against the published SHA-384.
expected="$(curl -fsSL https://composer.github.io/installer.sig)"
php -r "copy('https://getcomposer.org/installer', '/tmp/composer-setup.php');"
actual="$(php -r "echo hash_file('sha384', '/tmp/composer-setup.php');")"
if [ "$expected" != "$actual" ]; then
    echo "Composer installer checksum mismatch" >&2
    exit 1
fi
php /tmp/composer-setup.php --quiet --install-dir=/usr/local/bin --filename=composer
rm /tmp/composer-setup.php

# Node: official tarball, verified against the release SHASUMS256.
arch="linux-x64"
tarball="node-v${NODE_VERSION}-${arch}.tar.xz"
curl -fsSLO "https://nodejs.org/dist/v${NODE_VERSION}/${tarball}"
curl -fsSL "https://nodejs.org/dist/v${NODE_VERSION}/SHASUMS256.txt" | grep " ${tarball}\$" | sha256sum -c -
tar -xJf "$tarball" -C /usr/local --strip-components=1
rm "$tarball"

php -v | head -1
composer --version
node --version
npm --version
