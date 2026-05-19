#!/bin/bash
set -e

# Run migrations
php /var/www/sms-notify-serv/artisan migrate --force || true

# Start supervisord
exec /usr/bin/supervisord -c /etc/supervisor/supervisord.conf