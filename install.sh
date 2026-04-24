#!/bin/bash
set -e

echo "=== Building Docker containers ==="
docker compose build

echo "=== Starting Docker services ==="
docker compose up -d

echo "=== Waiting for services to be ready ==="
sleep 10

echo "=== Installing PHP dependencies ==="
docker compose exec -T php-fpm composer install --no-interaction --optimize-autoloader

echo "=== Running database migrations ==="
docker compose exec -T php-fpm php artisan migrate --force

echo "=== Clearing caches ==="
docker compose exec -T php-fpm php artisan config:clear
docker compose exec -T php-fpm php artisan cache:clear
docker compose exec -T php-fpm php artisan view:clear

echo "=== Installing frontend dependencies ==="
docker compose exec -T php-fpm npm install

echo "=== Building frontend assets ==="
docker compose exec -T php-fpm npm run build

echo "=== Installation complete ==="
echo "Application is available at http://localhost"
