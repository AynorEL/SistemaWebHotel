#!/bin/sh
# Arranque del contenedor: MariaDB en segundo plano y Apache en el puerto que asigne Render ($PORT).
set -e
PORT="${PORT:-10000}"
sed -ri "s/^Listen [0-9]+/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

mkdir -p /run/mysqld && chown mysql:mysql /run/mysqld
mysqld_safe --user=mysql >/dev/null 2>&1 &
for i in $(seq 1 60); do mysqladmin ping --silent && break; sleep 1; done

exec apache2-foreground
