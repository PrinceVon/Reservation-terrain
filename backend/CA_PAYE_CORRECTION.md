# 🔧 Correction du CA Payé - Dashboard Admin et Superadmin

## 📊 Problème identifié

Le CA payé (`ca_paye`) ne considère actuellement que les réservations avec le statut "payée", mais il devrait inclure aussi les réservations "terminées" car :

- **Réservations payées** : Client a payé mais la réservation n'est pas encore terminée
- **Réservations terminées** : Réservation terminée (implicitement payée)

## 🎯 Correction nécessaire

### **Dans `adminStats()` (ligne ~190)**
```php
// AVANT (incorrect)
$caPaye = (clone $baseQuery)->where('status', 'payée')->sum('price');

// APRÈS (correct)
$caPaye = (clone $baseQuery)->whereIn('status', ['payée', 'terminée'])->sum('price');
```

### **Dans `superadminStats()` (ligne ~266)**
```php
// AVANT (incorrect)
$caPaye = (clone $baseQuery)->where('status', 'payée')->sum('price');

// APRÈS (correct)
$caPaye = (clone $baseQuery)->whereIn('status', ['payée', 'terminée'])->sum('price');
```

## 🔄 Mise à jour automatique des statuts

### **Commande Artisan créée :**
```bash
php artisan reservations:update-expired
```

### **Fonctionnement :**
- S'exécute automatiquement tous les jours à 00:01
- Met à jour le statut des réservations passées en "annulée"
- Ne touche que les réservations qui ne sont ni "payées" ni "terminées"

### **Logique :**
```php
// Réservations passées qui ne sont pas finalisées
$expiredReservations = Reservation::where('date', '<', Carbon::today())
    ->whereNotIn('status', ['payée', 'terminée'])
    ->get();

// Mise à jour automatique
foreach ($expiredReservations as $reservation) {
    $reservation->status = 'annulée';
    $reservation->save();
}
```

## 📈 Impact sur les statistiques

### **CA Payé plus précis :**
- **Avant :** Seulement les réservations "payées"
- **Après :** Réservations "payées" + "terminées" = CA réellement perçu

### **Statuts plus cohérents :**
- Les réservations passées non finalisées sont automatiquement "annulées"
- Évite les confusions dans les rapports
- Statistiques plus fiables

## 🚀 Déploiement

1. **Corriger le code** dans `DashboardController.php`
2. **Tester la commande** : `php artisan reservations:update-expired`
3. **Vérifier les statistiques** dans les dashboards admin
4. **Configurer le cron** pour l'exécution automatique

## ⚠️ Points d'attention

- La commande s'exécute en arrière-plan pour éviter les blocages
- Les modifications sont loggées pour traçabilité
- Pas de risque de perte de données (seulement mise à jour de statut)
