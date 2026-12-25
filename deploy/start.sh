#!/bin/sh
# start.sh: the one process tree of the container. It caches the configuration, the routes and the views, builds the
# database from the seeder and then keeps PHP-FPM and nginx running. When one of them ends, the container ends with it
# and Docker starts it again. No page writes to the database, so there is nothing to reset at night. Settings come from
# the environment (deploy/init-env.sh). It runs as www-data, never as root.
set -eu
cd "${DEMO_ROOT:-/var/www/html}"

if [ -z "${APP_KEY:-}" ]; then
    echo "start: APP_KEY is not set (deploy/init-env.sh makes it)" >&2
    exit 1
fi

[ -e "$DB_DATABASE" ] || : > "$DB_DATABASE"
php artisan config:cache --quiet
php artisan route:cache --quiet
php artisan view:cache --quiet
php artisan migrate:fresh --seed --force --quiet

php-fpm -F &
fpm=$!
nginx -e /dev/stderr -c /etc/nginx/demo.conf -g "daemon off;" &
web=$!

stop() {
    kill -QUIT "$web" "$fpm" 2> /dev/null || true
    wait "$web" "$fpm" 2> /dev/null || true
    exit 0
}
trap stop TERM INT QUIT

echo "start: ready on port 3000"
while kill -0 "$fpm" 2> /dev/null && kill -0 "$web" 2> /dev/null; do
    sleep 5 &
    wait $! || true
done
echo "start: PHP-FPM or nginx has ended" >&2
exit 1
