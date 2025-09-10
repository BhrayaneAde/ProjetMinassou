# Configuration FedaPay pour MyAssur

## Vue d'ensemble
Cette application a été configurée pour utiliser FedaPay comme processeur de paiement principal, remplaçant KKiaPay. FedaPay est une solution de paiement africaine qui prend en charge les paiements mobile money et cartes bancaires.

## Configuration

### 1. Variables d'environnement
Ajoutez ces variables à votre fichier `.env` :

```env
# FedaPay Configuration
FEDAPAY_PUBLIC_KEY=pk_live_votre_cle_publique
FEDAPAY_SECRET_KEY=sk_live_votre_cle_secrete
FEDAPAY_SANDBOX=false
FEDAPAY_WEBHOOK_SECRET=votre_secret_webhook
```

**Important :** 
- Remplacez `votre_cle_publique` et `votre_cle_secrete` par vos vraies clés FedaPay
- Utilisez `FEDAPAY_SANDBOX=true` pour les tests
- Le `FEDAPAY_WEBHOOK_SECRET` est fourni dans votre dashboard FedaPay

### 2. Migration de base de données
Exécutez la migration pour ajouter les champs FedaPay :

```bash
php artisan migrate
```

Cette migration ajoute :
- `fedapay_transaction_id` : ID de transaction FedaPay
- `status` : Statut du paiement (pending, completed, failed, canceled)

## Utilisation

### 1. Initier un paiement
**Endpoint :** `POST /api/fedapay/initiate`

**Paramètres :**
```json
{
    "assurance_id": 1,
    "montant": 50000,
    "phone": "+22967123456",
    "user_id": 1
}
```

**Réponse :**
```json
{
    "success": true,
    "message": "Transaction initiée avec succès",
    "paiement": {...},
    "payment_url": "https://checkout.fedapay.com/...",
    "transaction_id": "txn_xxx"
}
```

### 2. Vérifier le statut d'un paiement
**Endpoint :** `GET /api/fedapay/status/{transactionId}`

**Réponse :**
```json
{
    "success": true,
    "status": "completed",
    "paiement": {...}
}
```

### 3. Webhook FedaPay
**Endpoint :** `POST /api/fedapay/webhook`

Configurez cette URL dans votre dashboard FedaPay pour recevoir les notifications automatiques.

## Statuts de paiement

| Statut FedaPay | Statut local | Description |
|----------------|--------------|-------------|
| `pending` | `pending` | Paiement en attente |
| `approved` | `completed` | Paiement réussi |
| `declined` | `failed` | Paiement échoué |
| `canceled` | `canceled` | Paiement annulé |

## Intégration Frontend

### Exemple d'utilisation avec Axios :

```javascript
// Initier un paiement
async function initiatePayment(paymentData) {
    try {
        const response = await axios.post('/api/fedapay/initiate', paymentData);
        
        if (response.data.success) {
            // Rediriger vers l'URL de paiement FedaPay
            window.location.href = response.data.payment_url;
        }
    } catch (error) {
        console.error('Erreur paiement:', error.response.data);
    }
}

// Vérifier le statut d'un paiement
async function checkPaymentStatus(transactionId) {
    try {
        const response = await axios.get(`/api/fedapay/status/${transactionId}`);
        return response.data;
    } catch (error) {
        console.error('Erreur statut:', error.response.data);
    }
}
```

## Configuration du Webhook dans FedaPay

1. Connectez-vous à votre dashboard FedaPay
2. Allez dans **Paramètres** > **Webhooks**
3. Ajoutez l'URL : `https://votre-domaine.com/api/fedapay/webhook`
4. Sélectionnez les événements :
   - `transaction.approved`
   - `transaction.declined`
   - `transaction.canceled`
5. Copiez le secret webhook et ajoutez-le à `FEDAPAY_WEBHOOK_SECRET`

## Sécurité

- ✅ Validation des signatures webhook
- ✅ Clés API sécurisées via variables d'environnement
- ✅ Validation des données d'entrée
- ✅ Gestion des erreurs appropriée

## Support des devises

L'application est configurée pour utiliser le **Franc CFA (XOF)** par défaut. Vous pouvez modifier cela dans `config/fedapay.php`.

## Dépannage

### Erreur "Invalid API Key"
- Vérifiez que `FEDAPAY_SECRET_KEY` est correctement définie
- Assurez-vous d'utiliser la bonne clé (sandbox vs live)

### Webhook non reçu
- Vérifiez l'URL du webhook dans le dashboard FedaPay
- Assurez-vous que `FEDAPAY_WEBHOOK_SECRET` correspond
- Vérifiez les logs Laravel pour les erreurs

### Paiement bloqué en "pending"
- Vérifiez la connectivité réseau
- Consultez les logs FedaPay dans votre dashboard
- Vérifiez que le numéro de téléphone est valide

## Migration depuis KKiaPay

Les changements principaux :
- ❌ Suppression de la dépendance `kkiapay` du package.json
- ✅ Ajout du service FedaPay
- ✅ Nouvelles routes API pour FedaPay
- ✅ Gestion des webhooks FedaPay
- ✅ Nouveaux champs en base de données

## Support

Pour toute question technique, consultez :
- [Documentation FedaPay](https://docs.fedapay.com)
- [Support FedaPay](https://fedapay.com/support)
