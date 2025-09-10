# Guide d'Intégration FedaPay - Assurzen

## Configuration Requise

### 1. Variables d'Environnement
Ajoutez ces variables dans votre fichier `.env` :

```env
# FedaPay Configuration
FEDAPAY_PUBLIC_KEY=pk_live_votre_cle_publique
FEDAPAY_SECRET_KEY=sk_live_votre_cle_secrete
FEDAPAY_SANDBOX=false
FEDAPAY_WEBHOOK_SECRET=votre_secret_webhook
```

Pour les tests, utilisez :
```env
FEDAPAY_SANDBOX=true
FEDAPAY_PUBLIC_KEY=pk_sandbox_votre_cle_test
FEDAPAY_SECRET_KEY=sk_sandbox_votre_cle_test
```

### 2. Migration Base de Données
Exécutez la migration pour ajouter les champs FedaPay :
```bash
php artisan migrate
```

## Fonctionnalités Implémentées

### Backend (Laravel)

#### Services
- **`FedaPayService`** : Service principal pour l'intégration FedaPay
  - Création de transactions
  - Vérification de statut
  - Gestion des webhooks

#### Contrôleurs
- **`PaiementController`** : Gestion complète des paiements
  - `initiateFedaPayPayment()` : Initiation d'un paiement
  - `checkFedaPayStatus()` : Vérification du statut
  - `fedaPayWebhook()` : Traitement des webhooks

#### Routes API
```php
// Initiation d'un paiement
POST /api/fedapay/initiate

// Vérification du statut
GET /api/fedapay/status/{id}

// Webhook FedaPay
POST /api/fedapay/webhook
```

### Frontend (Vue.js)

#### Composants Mis à Jour
- **`assurance.vue`** : Intégration FedaPay pour les assurances
- **`paiement.vue`** : Gestion des paiements via FedaPay

#### Fonctions Principales
- `FedaPayFunction()` : Initiation des paiements
- Suppression complète des références KKiaPay

## Modèles de Données

### Table `paiements`
Nouveaux champs ajoutés :
- `fedapay_transaction_id` : ID de transaction FedaPay
- `status` : Statut du paiement (pending, completed, failed, canceled)

## Configuration du Webhook

Dans le dashboard FedaPay, configurez l'URL de webhook :
```
https://votre-domaine.com/api/fedapay/webhook
```

## Sécurité

### Validations Implémentées
- Validation des données d'entrée
- Vérification des signatures webhook
- Gestion des erreurs et exceptions
- Protection CSRF via Sanctum

### Contrôles d'Intégrité
- Vérification des relations avant suppression
- Gestion des erreurs 404 pour les ressources inexistantes
- Messages d'erreur appropriés

## Utilisation

### Initier un Paiement
```javascript
const paymentData = {
    assurance_id: 1,
    montant: 50000,
    phone: '+22912345678',
    user_id: 1
};

const response = await axios.post('/api/fedapay/initiate', paymentData);
```

### Vérifier un Statut
```javascript
const response = await axios.get('/api/fedapay/status/1');
```

## Tests

### Commandes de Test
```bash
# Lancer les serveurs
php artisan serve
npm run dev

# Tester les endpoints
curl -X POST http://localhost:8000/api/fedapay/initiate \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -d '{"assurance_id":1,"montant":1000,"phone":"+22912345678","user_id":1}'
```

## Dépannage

### Erreurs Communes
1. **Clés API invalides** : Vérifiez vos clés dans le dashboard FedaPay
2. **Webhook non reçu** : Vérifiez l'URL et le secret webhook
3. **Erreur de validation** : Vérifiez les données envoyées

### Logs
Surveillez les logs Laravel :
```bash
tail -f storage/logs/laravel.log
```

## Support

Pour toute assistance :
1. Consultez la documentation FedaPay
2. Vérifiez les logs d'erreur
3. Testez en mode sandbox avant la production

---

**Statut** : ✅ Intégration complète et fonctionnelle
**Version** : 1.0
**Dernière mise à jour** : 16 août 2025
