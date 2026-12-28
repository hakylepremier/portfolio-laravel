#!/usr/bin/env bash
# Updates the live site. On the server, run: bash deploy.sh
# To use a specific PHP version: PHP=/path/to/php bash deploy.sh
set -euo pipefail
cd "$(dirname "$0")"

PHP="${PHP:-php}"
COMPOSER="$([ -f composer.phar ] && echo composer.phar || command -v composer)"

"$PHP" -r 'exit(PHP_VERSION_ID >= 80300 ? 0 : 1);' || { echo "PHP 8.3 or newer is needed, this is $("$PHP" -r 'echo PHP_VERSION;')."; exit 1; }

git fetch origin

"$PHP" artisan down --retry=30
trap 'echo "Deploy failed: the site is still in maintenance mode. Fix the problem and run this again, or run: $PHP artisan up"' ERR

git merge --ff-only '@{upstream}'
"$PHP" "$COMPOSER" install --no-dev --no-interaction --optimize-autoloader
"$PHP" artisan migrate --force
"$PHP" artisan optimize

"$PHP" artisan up
echo "Deployed $(git log -1 --format='%h %s')"
