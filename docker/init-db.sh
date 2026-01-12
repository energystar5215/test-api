#!/bin/bash
set -e

echo "Waiting for PostgreSQL to be ready..."
until php -r "try { \$pdo = new PDO('pgsql:host=postgres;dbname=loans', 'user', 'password'); exit(0); } catch (Exception \$e) { exit(1); }" 2>/dev/null; do
  >&2 echo "PostgreSQL is unavailable - sleeping"
  sleep 1
done

>&2 echo "PostgreSQL is up - executing migrations"

cd /var/www/html
php yii migrate --interactive=0

echo "Database initialized successfully"

