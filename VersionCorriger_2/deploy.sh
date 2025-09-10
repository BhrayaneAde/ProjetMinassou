#!/bin/bash

# Script de déploiement pour Hostinger
echo "🚀 Déploiement en cours..."

# Build des assets
echo "📦 Build des assets..."
npm run build

# Optimisation Laravel
echo "⚡ Optimisation Laravel..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Permissions
echo "🔐 Configuration des permissions..."
chmod -R 755 storage
chmod -R 755 bootstrap/cache

echo "✅ Déploiement terminé!"
echo "📋 N'oubliez pas de :"
echo "   1. Uploader tous les fichiers sur Hostinger"
echo "   2. Configurer la base de données"
echo "   3. Exécuter les migrations : php artisan migrate"
echo "   4. Configurer le domaine vers /public"