#!/bin/sh
set -eu

cd /var/www/html

mkdir -p \
    core/storage/blade \
    core/storage/bootstrap \
    core/storage/cache \
    core/storage/sessions \
    core/storage/updater \
    core/bootstrap/cache \
    assets/cache
chown -R www-data:www-data core/storage core/bootstrap/cache assets/cache 2>/dev/null || true
install -d -o www-data -g www-data /tmp/composer

if [ ! -f core/vendor/autoload.php ]; then
    echo "[entrypoint] Composer dependencies are missing; installing..."
    su -s /bin/sh www-data -c "cd /var/www/html/core && COMPOSER_HOME=/tmp/composer composer install --no-interaction --prefer-dist --no-progress --no-scripts"
fi

echo "[entrypoint] Ensuring Evolution CMS installation..."
su -s /bin/sh www-data -c "cd /var/www/html && php core/custom/install/install.php --auto"

chown -R www-data:www-data core/storage core/bootstrap/cache assets/cache 2>/dev/null || true

if [ "$#" -eq 0 ]; then
    set -- apache2-foreground
fi
exec "$@"
