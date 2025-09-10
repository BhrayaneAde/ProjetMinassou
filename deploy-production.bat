@echo off
echo 🚀 Préparation pour déploiement PRODUCTION
echo ==========================================

echo.
echo 📝 1. Copie de la configuration de production...
cd VersionCorriger_2
copy .env.production .env
echo ✅ Configuration production activée

echo.
echo 📦 2. Build Backend Laravel...
call npm install
call npm run build
php artisan config:cache
php artisan route:cache
php artisan view:cache
echo ✅ Backend prêt pour production

echo.
echo 🎨 3. Build Frontend Vue.js...
cd ..\assurzen-web_corriger
copy .env.production .env
call npm install
call npm run build
echo ✅ Frontend prêt pour production

echo.
echo 📁 4. Création des archives de déploiement...
cd ..\VersionCorriger_2
powershell Compress-Archive -Path * -DestinationPath ..\backend-hostinger.zip -Force
cd ..\assurzen-web_corriger\dist
powershell Compress-Archive -Path * -DestinationPath ..\..\frontend-hostinger.zip -Force

echo.
echo ✅ DÉPLOIEMENT PRÊT!
echo 📦 Fichiers créés:
echo    - backend-hostinger.zip (à uploader dans /new/)
echo    - frontend-hostinger.zip (à uploader dans la racine)
echo.
echo 🔧 Étapes suivantes sur Hostinger:
echo    1. Créer la base de données MySQL
echo    2. Uploader et décompresser les archives
echo    3. Configurer les domaines
echo    4. Exécuter: php artisan migrate
echo.
echo 📖 Voir GUIDE_DEPLOIEMENT_HOSTINGER.md pour plus de détails
pause