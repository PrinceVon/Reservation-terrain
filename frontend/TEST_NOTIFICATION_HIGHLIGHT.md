# Test de la Fonctionnalité de Surbrillance des Réservations

## Prérequis
- Frontend démarré sur `http://localhost:5173`
- Backend démarré sur `http://localhost:8000`
- Base de données avec des données de test

## Test Manuel

### 1. Test de l'URL Directe
1. Ouvrez votre navigateur
2. Allez sur `http://localhost:5173/client/reservations?highlight=1`
3. Vérifiez que :
   - La réservation avec l'ID 1 est mise en surbrillance
   - L'animation de pulsation fonctionne
   - Le scroll automatique fonctionne
   - L'URL est nettoyée après 3 secondes

### 2. Test Complet du Workflow
1. **Connectez-vous en tant qu'admin**
   - Email : `admin@example.com`
   - Mot de passe : `password`

2. **Approuvez une réservation**
   - Allez sur `/admin/reservations`
   - Trouvez une réservation "en attente"
   - Cliquez sur "Approuver"

3. **Connectez-vous en tant que client**
   - Email : `client@example.com`
   - Mot de passe : `password`

4. **Cliquez sur la notification**
   - Vérifiez que la cloche de notification affiche un badge
   - Cliquez sur la notification d'approbation
   - Vérifiez la redirection vers `/client/reservations?highlight={id}`

5. **Vérifiez l'effet de surbrillance**
   - La réservation doit être mise en surbrillance
   - L'animation de pulsation doit fonctionner
   - Le scroll automatique doit fonctionner
   - L'icône ✨ doit apparaître à côté du nom du terrain
   - Le message "Réservation mise en surbrillance !" doit s'afficher
   - Un son de notification doit être joué (si supporté)

## Test des Cas d'Erreur

### 1. Réservation Inexistante
1. Allez sur `http://localhost:5173/client/reservations?highlight=999999`
2. Vérifiez que :
   - Un message d'erreur s'affiche
   - L'URL est nettoyée immédiatement
   - Aucune surbrillance n'apparaît

### 2. Paramètre Invalide
1. Allez sur `http://localhost:5173/client/reservations?highlight=abc`
2. Vérifiez que :
   - Aucune erreur ne se produit
   - L'URL est nettoyée
   - Aucune surbrillance n'apparaît

## Test de Performance

### 1. Test de Responsivité
1. Testez sur mobile (responsive design)
2. Vérifiez que l'animation fonctionne correctement
3. Vérifiez que le scroll automatique fonctionne

### 2. Test de Compatibilité Navigateur
1. Testez sur Chrome, Firefox, Safari, Edge
2. Vérifiez que l'audio fonctionne (ou est ignoré gracieusement)
3. Vérifiez que les animations CSS fonctionnent

## Validation Visuelle

### Éléments à Vérifier
- [ ] Bordure orange à gauche et droite de la ligne
- [ ] Animation de pulsation pendant 3 secondes
- [ ] Effet de glow autour de la ligne
- [ ] Icône ✨ à côté du nom du terrain
- [ ] Message de confirmation en haut de page
- [ ] Scroll automatique vers la réservation
- [ ] Nettoyage automatique de l'URL

### Couleurs et Animations
- Couleur principale : Orange (#f97316)
- Couleur secondaire : Rouge (#ef4444)
- Durée d'animation : 3 secondes
- Type d'animation : Pulsation avec glow

## Debug

### Console Browser
Vérifiez qu'aucune erreur n'apparaît dans la console du navigateur.

### Network Tab
Vérifiez que les requêtes API fonctionnent correctement.

### Vue DevTools
Si vous utilisez Vue DevTools, vérifiez que :
- `highlightedReservationId` est correctement défini
- Les composants se mettent à jour correctement
