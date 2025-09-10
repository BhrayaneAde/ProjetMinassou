# 🚀 Guide de Déploiement sur Hostinger

## 📋 Prérequis
- Compte Hostinger avec hébergement web
- Accès au panneau de contrôle Hostinger
- Base de données MySQL créée

## 🔧 Étape 1: Configuration Backend (Laravel)

### 1.1 Préparer les fichiers
```bash
cd VersionCorriger_2
npm run build
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### 1.2 Configurer la base de données
Dans Hostinger, créez une base de données MySQL et notez :
- Nom de la base : `u123456789_assurzen`
- Utilisateur : `u123456789_assurzen` 
- Mot de passe : `VotreMotDePasseDB`

### 1.3 Upload Backend
1. Compressez tout le dossier `VersionCorriger_2`
2. Uploadez dans `/domains/api.itsmbenin.com/public_html/new/`
3. Décompressez sur le serveur
4. Configurez le domaine pour pointer vers `/new/public`

### 1.4 Permissions
```bash
chmod -R 755 storage
chmod -R 755 bootstrap/cache
```

### 1.5 Migrations
```bash
php artisan migrate
php artisan db:seed
```

## 🎨 Étape 2: Configuration Frontend (Vue.js)

### 2.1 Build de production
```bash
cd assurzen-web_corriger
npm install
npm run build
```

### 2.2 Upload Frontend
1. Uploadez le contenu du dossier `dist` vers `/domains/itsmbenin.com/public_html/`
2. Assurez-vous que le fichier `.htaccess` est présent

## 🔗 Étape 3: Configuration des domaines

### Backend API
- Domaine: `api.itsmbenin.com`
- Pointe vers: `/new/public`

### Frontend
- Domaine: `itsmbenin.com`
- Pointe vers: `/` (racine avec les fichiers du dossier dist)

## ✅ Étape 4: Tests

1. **Backend**: `https://api.itsmbenin.com/new/public/api/allcategorie`
2. **Frontend**: `https://itsmbenin.com`

## 🐛 Dépannage

### Erreur 500 Backend
- Vérifiez les permissions des dossiers
- Vérifiez la configuration `.env`
- Consultez les logs dans `storage/logs/`

### Erreur 404 Frontend
- Vérifiez que le fichier `.htaccess` est présent
- Vérifiez que l'URL de l'API est correcte dans `.env`

### CORS Errors
- Vérifiez la configuration dans `config/cors.php`
- Assurez-vous que les domaines sont autorisés

## 📞 Support
En cas de problème, vérifiez :
1. Les logs Laravel dans `storage/logs/`
2. Les logs du serveur dans le panneau Hostinger
3. La console du navigateur pour les erreurs frontend