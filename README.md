# AssurProjet - Démarrer les serveurs (Backend Laravel + Front assurzen-web)

Ce guide explique comment lancer les deux serveurs de développement:
- Backend (Laravel) dans `VersionCorriger_2/`
- Front public (Vue 3 + Vite) dans `assurzen-web/`

## 1) Prérequis
- PHP 8.2+
- Composer
- Node.js 18+ et npm
- MySQL/MariaDB opérationnel

Assurez-vous que `php`, `composer`, `node`, `npm` sont dans le PATH.

---

## 2) Backend (Laravel) – dossier `VersionCorriger_2/`

1. Installer les dépendances PHP
```
composer install
```

2. Installer les dépendances Node
```
npm install
```

3. Configurer l’environnement (si besoin)
- Dupliquer `.env.example` en `.env`
- Ajuster la connexion DB
- Générer la clé d’application (si nécessaire)
```
php artisan key:generate
```

4. (Optionnel) Rafraîchir la base + seeders de démo
```
php artisan migrate:fresh --seed
```

5. Lancer Vite (assets)
```
npm run dev
```

6. Lancer le serveur Laravel
```
php artisan serve --host=127.0.0.1 --port=8000
```

- Backend accessible: http://127.0.0.1:8000

> Important: L’erreur « Vite manifest not found » disparaît lorsque Vite est démarré (étape 5) ou après un build des assets.

Build de production (si vous ne voulez pas lancer Vite):
```
npm run build
```
Cela génère `public/build/manifest.json`.

---

## 3) Frontend public – dossier `assurzen-web/`

1. Installer les dépendances
```
cd assurzen-web
npm install
```

2. Lancer le serveur Vite
```
npm run dev -- --host --port 5173
```

- Front accessible: http://127.0.0.1:5173 (ou http://localhost:5173)

---

## 4) URLs utiles
- Backend Laravel: http://127.0.0.1:8000
- Front assurzen-web: http://127.0.0.1:5173

---

## 5) Dépannage rapide
- « Vite manifest not found » (Laravel):
  - Démarrer Vite dans `VersionCorriger_2/` (npm run dev)
  - Ou exécuter `npm run build` pour générer `public/build/manifest.json`

- Port déjà utilisé:
  - Laravel: changer `--port` (ex: 8001)
  - Vite: lancer avec `--port 5174`

- Variables d’environnement:
  - Vérifier `.env` (DB_*, APP_URL, etc.)

- Webhook/retour paiement (démo):
  - Les pages de test front existent (succès/annulation)
  - Les tranches (épargnes) sont mises à jour via le webhook backend

---

## 6) Scénario de test recommandé
1. Démarrer les deux serveurs (sections 2 et 3)
2. Sur le front public (http://127.0.0.1:5173), aller à « Mon compte » → Assurances
3. Ouvrir l’historique d’une assurance → cliquer « Payé » sur une tranche « en Attente »
4. Suivre la redirection de paiement FedaPay (environnement de test)
5. Au retour, vérifier dans le dashboard/UX que la tranche passe à « Payé » après webhook

---

## 7) Scripts récapitulatif (rapide)

Dans `VersionCorriger_2/`:
```
composer install
npm install
php artisan migrate:fresh --seed   # optionnel
npm run dev                        # Vite pour Laravel
php artisan serve --host=127.0.0.1 --port=8000
```

Dans `assurzen-web/`:
```
npm install
npm run dev -- --host --port 5173
```

Bon démarrage !

---

## 8) CORS et configuration des URLs (dev / prod)

* __CORS côté Laravel__ (`VersionCorriger_2/config/cors.php`)
  - Par défaut: `allowed_origins` est à `*` (ouvert). Pour la prod, restreignez:
    ```php
    'paths' => ['api/*', 'sanctum/csrf-cookie'],
    'allowed_methods' => ['*'],
    'allowed_origins' => [
        'https://www.votre-domaine.com',
        'https://app.votre-domaine.com',
    ],
    'allowed_headers' => ['*'],
    'supports_credentials' => false, // passez à true si vous utilisez des cookies/sessions cross-site
    ```
  - Si vous utilisez des cookies (Sanctum/session): mettez `supports_credentials => true`, et configurez aussi les cookies/SESSION dans `.env` (voir ci-dessous).

* __Changer localhost en une autre adresse (prod)__
  - Backend Laravel (`VersionCorriger_2/.env`):
    ```env
    APP_ENV=production
    APP_URL=https://api.votre-domaine.com
    # URL de base exposée au front si nécessaire
    # FRONTEND_URL=https://www.votre-domaine.com

    # CORS strict (exemple)
    SESSION_DOMAIN=.votre-domaine.com
    SESSION_SECURE_COOKIE=true
    SANCTUM_STATEFUL_DOMAINS=www.votre-domaine.com,app.votre-domaine.com
    ```
  - Front assurzen-web (`assurzen-web/.env`):
    ```env
    VITE_API_BASE_URL=https://api.votre-domaine.com/api
    ```
    Le front utilise `import.meta.env.VITE_API_BASE_URL` via `assurzen-web/src/components/plugins/index.js`. Par défaut, il tombe sur `/api`.

* __Dev: pointer le front vers le back local__
  - Option A (simple): définir `VITE_API_BASE_URL` dans `assurzen-web/.env`:
    ```env
    VITE_API_BASE_URL=http://127.0.0.1:8000/api
    ```
  - Option B (proxy Vite): ajouter un proxy dans `assurzen-web/vite.config.js` pour `/api` (si vous conservez `baseURL` à `/api`):
    ```js
    export default defineConfig({
      server: {
        proxy: {
          '/api': 'http://127.0.0.1:8000'
        }
      }
    })
    ```

* __Build et assets en prod (Laravel)__
  - Dans `VersionCorriger_2/`: `npm run build` génère `public/build/manifest.json`. Déployez ce dossier sur votre hébergeur (Apache/Nginx). Assurez-vous que `APP_URL` est correct.

* __Résumé rapide__
  - Dev: `APP_URL=http://127.0.0.1:8000`, `VITE_API_BASE_URL=http://127.0.0.1:8000/api`
  - Prod: `APP_URL=https://api.votre-domaine.com`, `VITE_API_BASE_URL=https://api.votre-domaine.com/api`, restreindre `allowed_origins` dans `config/cors.php`.
