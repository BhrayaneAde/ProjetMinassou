# Fonctionnalité Montant Restant - Laravel Inertia

## Nouvelles fonctionnalités ajoutées

### 1. Champ `montant_restant` dans la table assurances

- **Migration** : `2025_01_15_000000_add_montant_restant_to_assurances_table.php`
- **Champ** : `montant_restant` (decimal 10,2)
- **Calcul automatique** : Montant total - Total des paiements confirmés
- **Affichage** : Visible dans toutes les listes d'assurances

### 2. API pour statistiques de paiements

**Endpoint** : `GET /api/dashboard/stats`

**Réponse** :
```json
{
  "paiements_momo": 200000,
  "paiements_cash": 150000,
  "total_paiements": 350000,
  "montant_total_assurances": 500000,
  "montant_restant_total": 150000
}
```

### 3. Statistiques par client

**Endpoint** : `GET /api/dashboard/client/{clientId}`

**Réponse** :
```json
{
  "montant_total": 75000,
  "montant_restant": 25000,
  "paiements_momo": 30000,
  "paiements_cash": 20000,
  "total_paiements": 50000
}
```

## Installation et mise à jour

### 1. Exécuter les migrations
```bash
php artisan migrate
```

### 2. Mettre à jour les données existantes
```bash
# Option 1: Commande Artisan
php artisan assurance:update-montant-restant

# Option 2: Script standalone
php update_montant_restant.php
```

### 3. Utilisation dans Inertia
- **API Stats** : `GET /api/dashboard/stats`
- **API Client** : `GET /api/dashboard/client/{id}`
- **Montant restant** : Disponible dans toutes les réponses d'assurances

## Fonctionnement automatique

### Calcul du montant_restant
- **Création d'assurance** : `montant_restant = montant` (initialement)
- **Après paiement confirmé** : `montant_restant = montant - total_paiements_completed`
- **Mise à jour automatique** : Lors de l'affichage des listes d'assurances

### Statut des assurances
- **enCours** : `montant_restant > 0`
- **solder** : `montant_restant = 0`

## Récapitulatif des paiements

### Par méthode de paiement
- **Mobile Money (MoMo)** : Somme des paiements `method_paiement = 'momo'` et `status = 'completed'`
- **Cash** : Somme des paiements `method_paiement = 'cash'` et `status = 'completed'`
- **Total** : Somme de tous les paiements confirmés

### Affichage pour l'utilisateur (Inertia)
- Montant total de l'assurance
- **Montant restant à payer** (nouveau champ)
- Récapitulatif MoMo vs Cash via API

## Fichiers modifiés/ajoutés

### Contrôleurs
- `app/Http/Controllers/DashboardController.php` (nouveau - API seulement)
- `app/Http/Controllers/AssuranceController.php` (modifié)

### Migrations
- `database/migrations/2025_01_15_000000_add_montant_restant_to_assurances_table.php`
- `database/migrations/2025_01_16_000000_update_existing_assurances_montant_restant.php` (nouveau)

### Routes
- `routes/api.php` (ajout routes dashboard)

### Commandes
- `app/Console/Commands/UpdateMontantRestant.php` (nouveau)

### Scripts
- `update_montant_restant.php` (nouveau)