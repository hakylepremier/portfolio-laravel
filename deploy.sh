#!/usr/bin/env bash
# Updates the live site. GitHub Actions runs this after the tests pass.
# To run it by hand on the server: bash deploy.sh
# To use a specific PHP version: PHP=/path/to/php bash deploy.sh
# If you change this file, the change is used from the next deploy on.
set -Eeuo pipefail
cd "$(dirname "$0")"

PHP="${PHP:-php}"

# Hostinger blocks proc_open, which Composer's own scripts need, so they are run here instead.
install_app() {
    "$PHP" "$COMPOSER" install --no-dev --no-interaction --no-scripts --optimize-autoloader
    rm -f bootstrap/cache/config.php bootstrap/cache/packages.php bootstrap/cache/services.php
    "$PHP" artisan package:discover
    "$PHP" artisan filament:assets
}

# Go back to the version that worked. The site only stays down if that isn't possible.
undo() {
    trap - ERR
    set +e

    if [ "$STEP" = migrate ]; then
        echo "Deploy failed while changing the database, so the site is still in maintenance mode. Check it, then run: $PHP artisan up"
        exit 1
    fi

    echo "Deploy failed. Going back to the version before it."
    if git reset --keep "$PREVIOUS" && install_app && "$PHP" artisan optimize && "$PHP" artisan up; then
        echo "The site is back on $(git log -1 --format='%h %s'). The new version is not live."
    else
        echo "Could not go back, so the site is still in maintenance mode. Fix the problem, then run: $PHP artisan up"
    fi
    exit 1
}

# In a function, so bash has read all of it before git replaces this file.
deploy() {
    local url

    for COMPOSER in composer.phar ~/composer.phar "$(command -v composer || true)"; do
        [ -f "$COMPOSER" ] && break
    done
    [ -f "$COMPOSER" ] || { echo "Composer was not found."; exit 1; }

    "$PHP" -r 'exit(PHP_VERSION_ID >= 80300 ? 0 : 1);' || { echo "PHP 8.3 or newer is needed, this is $("$PHP" -r 'echo PHP_VERSION;')."; exit 1; }

    git fetch origin
    PREVIOUS="$(git rev-parse HEAD)"

    "$PHP" artisan down --retry=30
    STEP=install
    trap undo ERR

    git merge --ff-only '@{upstream}'
    install_app
    STEP=migrate
    "$PHP" artisan migrate --force
    STEP=optimize
    "$PHP" artisan optimize

    "$PHP" artisan up
    trap - ERR

    url="$(sed -n 's/^APP_URL=//p' .env | tr -d "\"'\r")"
    curl -fsS -o /dev/null --retry 3 --max-time 30 "$url" || { echo "Deployed, but $url did not load."; exit 1; }
    echo "Deployed $(git log -1 --format='%h %s')"
}

deploy </dev/null
exit
