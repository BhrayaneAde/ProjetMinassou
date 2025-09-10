@echo off
echo 🚀 Déploiement complet AssurZen sur Hostinger
echo ================================================

echo.
echo 📦 1. Build Backend Laravel...
cd VersionCorriger_2
call npm install
call npm run build
php artisan config:cache
php artisan route:cache
php artisan view:cache
echo ✅ Backend prêt!

echo.
echo 🎨 2. Build Frontend Vue.js...
cd ..\assurzen-web_corriger
call npm install
call npm run build
echo ✅ Frontend prêt!

echo.
echo 📁 3. Création des archives...
cd ..\VersionCorriger_2
powershell Compress-Archive -Path * -DestinationPath ..\backend-production.zip -Force
cd ..\assurzen-web_corriger\dist
powershell Compress-Archive -Path * -DestinationPath ..\..\frontend-production.zip -Force

echo.
echo ✅ Déploiement préparé!
echo 📋 Fichiers créés:
echo    - backend-production.zip (à uploader dans /new/)
echo    - frontend-production.zip (à uploader dans la racine du domaine)
echo.
echo 📖 Consultez GUIDE_DEPLOIEMENT_HOSTINGER.md pour les étapes suivantes
pause