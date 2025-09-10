@echo off
echo 🚀 DÉPLOIEMENT FINAL HOSTINGER
echo ===============================

echo.
echo 📝 1. Configuration Hostinger...
cd VersionCorriger_2
copy .env.hostinger .env
echo ✅ Configuration Hostinger activée

echo.
echo 📦 2. Build Backend...
call npm run build
php artisan config:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
echo ✅ Backend optimisé

echo.
echo 🎨 3. Build Frontend...
cd ..\assurzen-web_corriger
copy .env.production .env
call npm run build
echo ✅ Frontend buildé

echo.
echo 📁 4. Création archives finales...
cd ..\VersionCorriger_2
powershell Compress-Archive -Path * -DestinationPath ..\BACKEND-FINAL.zip -Force
cd ..\assurzen-web_corriger\dist
powershell Compress-Archive -Path * -DestinationPath ..\..\FRONTEND-FINAL.zip -Force

echo.
echo ✅ PRÊT POUR HOSTINGER!
echo 📦 Fichiers:
echo    - BACKEND-FINAL.zip → /domains/api.itsmbenin.com/public_html/new/
echo    - FRONTEND-FINAL.zip → /domains/itsmbenin.com/public_html/
echo.
echo 🔧 Sur Hostinger:
echo    1. Uploader et décompresser les archives
echo    2. Pointer api.itsmbenin.com vers /new/public
echo    3. Pointer itsmbenin.com vers la racine
echo    4. Exécuter: php artisan migrate --force
echo.
echo 🎯 URLs finales:
echo    Frontend: https://itsmbenin.com
echo    API: https://api.itsmbenin.com/new/public/api
pause