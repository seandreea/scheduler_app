#!/bin/bash
set -e

mkdir -p /var/www/html/logs
chown -R www-data:www-data /var/www/html/logs

exec "$@"
