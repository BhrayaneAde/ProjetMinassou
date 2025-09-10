@echo off
echo 🚀 Build pour production...

echo 📦 Installation des dépendances...
call npm install

echo 🏗️ Build de l'application...
call npm run build

echo ✅ Build terminé!
echo 📁 Les fichiers sont dans le dossier 'dist'
echo 📋 Étapes suivantes:
echo    1. Uploadez le contenu du dossier 'dist' sur votre serveur
echo    2. Configurez votre domaine pour pointer vers ce dossier
echo    3. Vérifiez que l'API backend est accessible

pause