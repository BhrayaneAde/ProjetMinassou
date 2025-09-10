#!/usr/bin/env bash
set -o errexit
 
# Installer dépendances
composer install --no-dev --optimize-autoloader
npm install && npm run build
 
# Préparer le cache Laravel
php artisan config:cache
php artisan route:cache
php artisan view:cache
 
# Créer base de données SQLite si nécessaire
mkdir -p database
touch database/database.sqlite