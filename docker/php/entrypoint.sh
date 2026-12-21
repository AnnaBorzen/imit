#!/bin/sh
set -e

cd /var/www/html

# dependencies are not committed, install them on the first run.
# The app service does the install; the other services only wait for vendor/,
# otherwise three containers would run composer over the same volume.
if [ ! -f vendor/autoload.php ]; then
    if [ "${IMIT_SKIP_COMPOSER:-0}" = "1" ]; then
        echo "==> waiting for composer install in the app service"
        while [ ! -f vendor/autoload.php ]; do
            sleep 2
        done
    else
        echo "==> vendor/ is empty, running composer install"
        composer install --no-interaction --prefer-dist
    fi
fi

# the application needs .env and APP_KEY (both are git-ignored)
if [ ! -f .env ]; then
    echo "==> .env is missing, copying .env.example"
    cp .env.example .env
fi

if ! grep -q '^APP_KEY=base64:' .env; then
    echo "==> generating APP_KEY"
    php artisan key:generate --force
fi

# public/storage -> storage/app/public (teacher photos, PDFs).
# A relative link stays valid both inside the container and on the host
# (artisan storage:link --relative is not available in Laravel 11.8 yet).
if [ ! -e public/storage ]; then
    ln -s ../storage/app/public public/storage
fi

exec "$@"
