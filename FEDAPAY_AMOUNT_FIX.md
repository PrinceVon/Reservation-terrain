# 🔧 Correction du problème de montant FedaPay

## 🚨 Problème identifié

L'erreur **"Amount doit être un nombre entier"** se produisait lors du paiement des abonnements et réservations via FedaPay.

## 🔍 Cause racine

**FedaPay attend un montant en centimes (nombre entier)**, mais le système envoyait le montant en **FCFA** (avec décimales potentielles).

### Exemple concret
```javascript
// ❌ AVANT (incorrect)
amount: 15000  // 15 000 FCFA

// ✅ APRÈS (correct)
amount: 1500000  // 15 000 FCFA = 1 500 000 centimes
```

## 🛠️ Corrections appliquées

### 1. Frontend - Conversion des montants

#### `frontend/src/utils/fedapay.js`
```javascript
export function convertToFedaPayAmount(amountInFCFA) {
  // FedaPay attend un montant en centimes (nombre entier)
  // 1 FCFA = 100 centimes
  return Math.round(amountInFCFA * 100);
}
```

#### `frontend/src/views/client/ClientSubscriptions.vue`
```javascript
// Convertir le montant en centimes (FedaPay attend un nombre entier)
const amountInCents = convertToFedaPayAmount(selectedSubscription.value.price_per_month);

const config = { 
  transaction: { 
    amount: amountInCents, // Montant en centimes (nombre entier)
    // ...
  }
};
```

#### `frontend/src/views/client/ClientReservations.vue`
```javascript
// Convertir le montant en centimes (FedaPay attend un nombre entier)
const amountInCents = convertToFedaPayAmount(selectedReservation.value.price);

const fedaPayConfig = {
  transaction: {
    amount: amountInCents, // Montant en centimes (nombre entier)
    // ...
  }
};
```

### 2. Backend - Gestion des montants reçus

#### `backend/app/Http/Controllers/SubscriptionController.php`
```php
// Convertir le montant reçu (en centimes) vers FCFA pour la comparaison
$amountInFCFA = $request->amount / 100;

// Vérifier que le montant correspond au prix de l'abonnement (avec une tolérance de 1 FCFA)
if (abs($amountInFCFA - $subscription->price_per_month) > 1) {
    return response()->json([
        'message' => 'Le montant ne correspond pas au prix de l\'abonnement.',
        'expected' => $subscription->price_per_month,
        'received' => $amountInFCFA
    ], 422);
}
```

#### `backend/app/Http/Controllers/ReservationController.php`
```php
// Convertir le montant reçu (en centimes) vers FCFA pour la comparaison
$amountInFCFA = $request->amount / 100;

if (abs($amountInFCFA - $reservation->price) > 1) {
    return response()->json([
        'message' => 'Le montant ne correspond pas au prix de la réservation.',
        'expected' => $reservation->price,
        'received' => $amountInFCFA
    ], 422);
}
```

## 🔍 Logs détaillés pour débogage

### Nouveaux logs ajoutés

Des logs détaillés ont été ajoutés pour tracer toutes les interactions avec FedaPay :

#### Configuration FedaPay
- Montants FCFA et centimes
- Conversion des montants
- Configuration complète
- Informations client

#### Callbacks de paiement
- Raisons reçues de FedaPay
- Objets transaction complets
- Données envoyées au backend
- Confirmations de paiement

#### Fichiers de logs
- `frontend/src/utils/fedapay-logs.js` - Utilitaires centralisés
- `FEDAPAY_LOGS_DOCUMENTATION.md` - Documentation complète

#### Contrôle via console
```javascript
// Activer/désactiver les logs
fedapayLogs.enable()
fedapayLogs.disable()

// Vérifier le statut
fedapayLogs.status()
```

## 📊 Exemples de conversion

| Montant FCFA | Montant Centimes | Description |
|--------------|------------------|-------------|
| 12 000       | 1 200 000        | Prix jour terrain Lomé |
| 15 000       | 1 500 000        | Prix nuit terrain Lomé |
| 10 000       | 1 000 000        | Prix jour terrain Kara |
| 13 000       | 1 300 000        | Prix nuit terrain Kara |
| 9 000        | 900 000          | Prix jour terrain annexe |
| 11 000       | 1 100 000        | Prix nuit terrain annexe |

## 🔒 Tolérance de validation

Une tolérance de **1 FCFA** est appliquée lors de la validation des montants pour gérer les arrondis potentiels :

```php
if (abs($amountInFCFA - $expectedPrice) > 1) {
    // Montant invalide
}
```

## ✅ Avantages de cette correction

1. **Conformité FedaPay** : Respect des exigences de l'API
2. **Précision** : Élimination des erreurs d'arrondi
3. **Maintenabilité** : Fonction utilitaire centralisée
4. **Validation robuste** : Gestion des montants avec tolérance
5. **Debugging amélioré** : Messages d'erreur détaillés
6. **Logs complets** : Traçabilité complète des paiements
7. **Contrôle flexible** : Activation/désactivation des logs

## 🚀 Utilisation

### Pour les développeurs
```javascript
import { convertToFedaPayAmount } from '@/utils/fedapay';

// Toujours utiliser cette fonction pour les montants FedaPay
const fedaPayAmount = convertToFedaPayAmount(priceInFCFA);
```

### Pour le débogage
```javascript
// Activer les logs détaillés
fedapayLogs.enable();

// Vérifier le statut
fedapayLogs.status();

// Consulter la documentation
fedapayLogs.help();
```

### Pour les tests
```javascript
// Test de conversion
expect(convertToFedaPayAmount(15000)).toBe(1500000);
expect(convertToFedaPayAmount(1000)).toBe(100000);
```

## 📝 Notes importantes

- **FedaPay** : Montants en centimes (entiers)
- **Système interne** : Montants en FCFA (décimaux)
- **Conversion** : Toujours multiplier par 100 pour FedaPay
- **Validation** : Tolérance de 1 FCFA pour les arrondis
- **Logs** : Les montants reçus et attendus sont loggés en cas d'erreur
- **Débogage** : Logs détaillés disponibles pour tracer les paiements
- **Contrôle** : Possibilité d'activer/désactiver les logs via la console

## 🔄 Migration

Cette correction est **rétrocompatible** et n'affecte pas les données existantes. Seuls les nouveaux paiements utilisent la nouvelle logique de conversion.

## 📚 Documentation

- **Logs détaillés** : `FEDAPAY_LOGS_DOCUMENTATION.md`
- **Correction montants** : Ce fichier
- **Utilitaires** : `frontend/src/utils/fedapay.js`
- **Fonctions de log** : `frontend/src/utils/fedapay-logs.js`
