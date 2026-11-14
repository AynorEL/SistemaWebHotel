#!/bin/sh
# Se ejecuta al construir la imagen: crea la base de datos con el esquema y los datos de demostración.
set -e
cd /var/www/html

mkdir -p /run/mysqld && chown mysql:mysql /run/mysqld
mysqld_safe --user=mysql >/dev/null 2>&1 &
for i in $(seq 1 60); do mysqladmin ping --silent && break; sleep 1; done

mysql < configuracion/DbHotel.sql
mysql <<'SQL'
CREATE USER IF NOT EXISTS 'hotel'@'localhost' IDENTIFIED BY 'hotel_demo';
CREATE USER IF NOT EXISTS 'hotel'@'127.0.0.1' IDENTIFIED BY 'hotel_demo';
GRANT ALL PRIVILEGES ON `bdhotel`.* TO 'hotel'@'localhost';
GRANT ALL PRIVILEGES ON `bdhotel`.* TO 'hotel'@'127.0.0.1';
FLUSH PRIVILEGES;
SQL

mysqladmin shutdown
for i in $(seq 1 30); do [ -e /run/mysqld/mysqld.sock ] || break; sleep 1; done
echo "Base de datos de demostración lista."
