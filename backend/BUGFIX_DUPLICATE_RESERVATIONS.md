# Correction du Bug de Réservations Dupliquées

## 🐛 Problème identifié

Quand un client cliquait sur le bouton "Négocier" pour une réservation, le système créait **deux réservations** :
1. Une réservation avec le statut `'en attente'` (via la méthode `store()`)
2. Une réservation avec le statut `'en négociation'` (via la méthode `startNegotiation()`)

Cela causait une confusion dans l'interface admin où les réservations "en attente" apparaissaient dans la section "Réservations à approuver" alors qu'elles n'avaient pas lieu d'être.

## ✅ Solution implémentée

### Modification de la méthode `startNegotiation()`

**Fichier** : `backend/app/Http/Controllers/ReservationController.php`

**Ajout** : Suppression automatique des réservations en attente existantes avant de créer la réservation de négociation.

```php
// Supprimer toute réservation en attente existante pour le même créneau et le même utilisateur
Reservation::where('user_id', Auth::id())
    ->where('terrain_id', $request->terrain_id)
    ->where('date', $request->date)
    ->where('start_time', $request->start_time)
    ->where('end_time', $request->end_time)
    ->where('status', 'en attente')
    ->delete();
```

### Logique de nettoyage

1. **Avant** de créer la réservation de négociation
2. **Recherche** des réservations en attente pour le même :
   - Utilisateur (`user_id`)
   - Terrain (`terrain_id`)
   - Date (`date`)
   - Heures (`start_time`, `end_time`)
   - Statut (`'en attente'`)
3. **Suppression** automatique de ces réservations
4. **Création** de la nouvelle réservation avec le statut `'en négociation'`

## 🎯 Résultat

- ✅ **Une seule réservation** créée lors de la négociation
- ✅ **Statut correct** : `'en négociation'` uniquement
- ✅ **Interface admin propre** : Plus de réservations en attente indésirables
- ✅ **Fonctionnalité préservée** : La négociation fonctionne normalement

## 🔄 Workflow corrigé

1. **Client** remplit le formulaire de réservation
2. **Client** clique sur "Négocier" au lieu de "Réserver"
3. **Système** supprime automatiquement toute réservation en attente existante
4. **Système** crée une seule réservation avec le statut `'en négociation'`
5. **Admin** voit la réservation uniquement dans la section "Négociations en cours"

## 🧪 Test de la correction

1. Connectez-vous en tant que client
2. Remplissez un formulaire de réservation
3. Cliquez sur "Négocier"
4. Vérifiez qu'une seule réservation est créée avec le statut "en négociation"
5. Connectez-vous en tant qu'admin
6. Vérifiez que la réservation apparaît uniquement dans "Négociations en cours"

## 📝 Notes techniques

- **Sécurité** : La suppression ne concerne que les réservations de l'utilisateur connecté
- **Performance** : Requête optimisée avec des conditions précises
- **Intégrité** : Pas d'impact sur les autres types de réservations
- **Rétrocompatibilité** : Aucun changement dans l'API publique
