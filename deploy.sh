#!/usr/bin/env bash
# Updates the live site. GitHub Actions runs this after the tests pass.
# To run it by hand on the server: bash deploy.sh
# To use a specific PHP version: PHP=/path/to/php bash deploy.sh
set -Eeuo pipefail
cd "$(dirname "$0")"

PHP="${PHP:-php}"

# In a function, so bash has read all of it before git replaces this file.
deploy() {
    local composer url

    for composer in composer.phar ~/composer.phar "$(command -v composer || true)"; do
        [ -f "$composer" ] && break
    done
    [ -f "$composer" ] || { echo "Composer was not found."; exit 1; }

    "$PHP" -r 'exit(PHP_VERSION_ID >= 80300 ? 0 : 1);' || { echo "PHP 8.3 or newer is needed, this is $("$PHP" -r 'echo PHP_VERSION;')."; exit 1; }

    git fetch origin

    "$PHP" artisan down --retry=30
    trap 'echo "Deploy failed: the site is still in maintenance mode. Fix the problem and run this again, or run: $PHP artisan up"' ERR

    git merge --ff-only '@{upstream}'
    "$PHP" "$composer" install --no-dev --no-interaction --optimize-autoloader
    "$PHP" artisan migrate --force
    "$PHP" artisan filament:assets
    "$PHP" artisan optimize

    "$PHP" artisan up
    trap - ERR

    url="$(sed -n 's/^APP_URL=//p' .env | tr -d "\"'\r")"
    curl -fsS -o /dev/null --retry 3 --max-time 30 "$url" || { echo "Deployed, but $url did not load."; exit 1; }
    echo "Deployed $(git log -1 --format='%h %s')"
}

deploy </dev/null
exit
