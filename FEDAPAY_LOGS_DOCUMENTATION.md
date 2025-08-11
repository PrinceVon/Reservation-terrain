# 🔍 Documentation des Logs FedaPay

## 📋 Vue d'ensemble

Des logs détaillés ont été ajoutés dans le système pour tracer toutes les interactions avec FedaPay, permettant de déboguer facilement les paiements et de vérifier la conversion des montants.

## 🚀 Logs disponibles

### 1. Configuration FedaPay (Abonnements)

**Fichier :** `frontend/src/views/client/ClientSubscriptions.vue`

**Fonction :** `createSubscriptionWidget()`

**Logs affichés :**
```
🚀 FEDAPAY - Configuration Abonnement
📍 Terrain: [Nom du terrain]
💰 Prix mensuel (FCFA): [Montant]
🔄 Conversion FCFA → Centimes:
   • Montant FCFA: [Montant]
   • Montant Centimes: [Montant converti]
   • Formule: Math.round([Montant] × 100)
⚙️ Configuration complète FedaPay:
   • Public Key: [Clé publique]
   • Environment: [Environnement]
   • Montant (centimes): [Montant en centimes]
   • Devise: [Devise]
   • Description: [Description]
   • Client Email: [Email]
   • Client Prénom: [Prénom]
   • Client Nom: [Nom]
📋 Objet config complet: [Objet complet]
✅ Widget FedaPay initialisé avec succès pour l'abonnement
```

### 2. Configuration FedaPay (Réservations)

**Fichier :** `frontend/src/views/client/ClientReservations.vue`

**Fonction :** `initFedaPayPayment()`

**Logs affichés :**
```
🚀 FEDAPAY - Configuration Réservation
📍 Terrain: [Nom du terrain]
📅 Date: [Date]
⏰ Heure début: [Heure début]
⏰ Heure fin: [Heure fin]
💰 Prix (FCFA): [Montant]
🔄 Conversion FCFA → Centimes:
   • Montant FCFA: [Montant]
   • Montant Centimes: [Montant converti]
   • Formule: Math.round([Montant] × 100)
⚙️ Configuration complète FedaPay:
   • Public Key: [Clé publique]
   • Environment: [Environnement]
   • Montant (centimes): [Montant en centimes]
   • Devise: [Devise]
   • Description: [Description]
   • Client Email: [Email]
   • Client Prénom: [Prénom]
   • Client Nom: [Nom]
📋 Objet fedaPayConfig complet: [Objet complet]
✅ Widget FedaPay initialisé avec succès pour la réservation
```

### 3. Callback Paiement (Abonnements)

**Fichier :** `frontend/src/views/client/ClientSubscriptions.vue`

**Fonction :** `handleSubscriptionPaymentComplete()`

**Logs affichés :**
```
🔄 FEDAPAY - Callback Paiement Abonnement
📨 Raison reçue: [Raison]
📋 Transaction complète: [Objet transaction]

✅ Paiement réussi !
   • ID Transaction: [ID]
   • Montant: [Montant]
   • Statut: [Statut]
   • Devise: [Devise]

📤 Envoi au backend: [Données envoyées]
✅ Paiement confirmé par le backend
```

### 4. Callback Paiement (Réservations)

**Fichier :** `frontend/src/views/client/ClientReservations.vue`

**Fonction :** `onComplete` callback

**Logs affichés :**
```
🔄 FEDAPAY - Callback Paiement Réservation
📨 Raison reçue: [Raison]
📋 Transaction complète: [Objet transaction]

✅ Paiement réussi !
   • ID Transaction: [ID]
   • Montant: [Montant]
   • Statut: [Statut]
   • Devise: [Devise]
```

### 5. Traitement Succès (Réservations)

**Fichier :** `frontend/src/views/client/ClientReservations.vue`

**Fonction :** `handlePaymentSuccess()`

**Logs affichés :**
```
🔄 FEDAPAY - Traitement Succès Réservation
📨 Transaction reçue: [Objet transaction]
💰 Réservation sélectionnée: [Objet réservation]

🔍 Données extraites:
   • ID Transaction: [ID]
   • Montant: [Montant]
   • Type ID: [Type]
   • Type Montant: [Type]

📤 Données envoyées au backend: [Données]
✅ Paiement confirmé par le backend
```

## 🛠️ Utilitaires de Logs

### Fichier : `frontend/src/utils/fedapay-logs.js`

**Fonctions disponibles :**

- `fedapayLog(message, ...args)` - Log simple
- `fedapayLogGroup(label, callback)` - Log groupé
- `fedapayError(message, ...args)` - Log d'erreur (toujours affiché)
- `fedapaySuccess(message, ...args)` - Log de succès
- `fedapayInfo(message, ...args)` - Log d'information
- `fedapayConfig(message, ...args)` - Log de configuration
- `fedapayAmountConversion(amountFCFA, amountCents)` - Log de conversion
- `fedapayFullConfig(config)` - Log de configuration complète

### Contrôle via Console

**Commandes disponibles dans la console du navigateur :**

```javascript
// Activer les logs
fedapayLogs.enable()

// Désactiver les logs
fedapayLogs.disable()

// Vérifier le statut
fedapayLogs.status()

// Afficher l'aide
fedapayLogs.help()
```

## 🔍 Exemple d'utilisation

### 1. Ouvrir la console du navigateur (F12)
### 2. Aller sur la page de paiement d'abonnement ou réservation
### 3. Cliquer sur le bouton de paiement
### 4. Observer les logs dans la console

**Exemple de sortie pour un abonnement de 15 000 FCFA :**

```
🚀 FEDAPAY - Configuration Abonnement
📍 Terrain: Terrain Lomé
💰 Prix mensuel (FCFA): 15000
🔄 Conversion FCFA → Centimes:
   • Montant FCFA: 15000
   • Montant Centimes: 1500000
   • Formule: Math.round(15000 × 100)
⚙️ Configuration complète FedaPay:
   • Public Key: pk_test_...
   • Environment: test
   • Montant (centimes): 1500000
   • Devise: XOF
   • Description: Abonnement Terrain Lomé
   • Client Email: client@example.com
   • Client Prénom: Jean
   • Client Nom: Dupont
📋 Objet config complet: {public_key: "pk_test_...", ...}
✅ Widget FedaPay initialisé avec succès pour l'abonnement
```

## 🚨 Cas d'erreur

### Erreur d'initialisation
```
❌ Erreur initialisation FedaPay: [Détails de l'erreur]
```

### Paiement échoué
```
❌ Paiement échoué ou annulé
   • Raison: [Raison]
   • Transaction: [Transaction]
```

### Erreur backend
```
❌ Erreur backend: [Message d'erreur]
```

## 💡 Conseils d'utilisation

1. **Débogage :** Activez les logs avant de tester un paiement
2. **Production :** Désactivez les logs en production avec `fedapayLogs.disable()`
3. **Conversion :** Vérifiez que les montants sont bien convertis en centimes
4. **Configuration :** Assurez-vous que toutes les données sont correctement remplies
5. **Callbacks :** Surveillez les retours de FedaPay pour identifier les problèmes

## 🔧 Personnalisation

Pour ajouter de nouveaux logs ou modifier les existants :

1. **Ajouter un log :** Utilisez `console.log()` ou les fonctions utilitaires
2. **Modifier un log :** Éditez directement dans les composants Vue
3. **Nouveau composant :** Importez `fedapay-logs.js` et utilisez les fonctions

## 📱 Compatibilité

- ✅ Chrome/Chromium
- ✅ Firefox
- ✅ Safari
- ✅ Edge
- ✅ Mobile (console accessible via outils de développement)

## 🆘 Dépannage

### Logs non visibles
- Vérifiez que la console est ouverte (F12)
- Vérifiez le niveau de log (Info, Warnings, Errors)
- Utilisez `fedapayLogs.status()` pour vérifier l'état

### Logs trop verbeux
- Utilisez `fedapayLogs.disable()` pour désactiver
- Filtrez par type de log dans la console
- Utilisez les groupes pour organiser l'information
