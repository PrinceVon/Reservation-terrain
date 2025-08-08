# Fonctionnalité de Surbrillance des Réservations

## Description
Cette fonctionnalité permet de mettre en surbrillance une réservation spécifique lorsqu'un client clique sur une notification d'approbation ou d'acceptation de négociation.

## Fonctionnement

### 1. Déclenchement
- L'admin approuve une réservation via le bouton "Approuver"
- L'admin accepte une négociation
- Le client reçoit une notification

### 2. Redirection
- Le client clique sur la notification
- Il est redirigé vers `/client/reservations?highlight={reservation_id}`
- La réservation correspondante est mise en surbrillance pendant 3 secondes

### 3. Effet Visuel
- **Animation de pulsation** : 3 secondes avec effet de glow
- **Bordure colorée** : Bordure orange à gauche et droite
- **Scroll automatique** : La page scroll automatiquement vers la réservation
- **Nettoyage automatique** : L'URL est nettoyée après 3 secondes

## Fichiers Modifiés

### Frontend
- `frontend/src/components/NotificationBell.vue` : Redirection avec paramètre `highlight`
- `frontend/src/views/client/ClientReservations.vue` : Gestion de la surbrillance

### Backend
- Les notifications existantes incluent déjà l'ID de réservation (`reservation_id`)

## Types de Notifications Supportés

1. **ReservationApprovedNotification** : Réservation approuvée par l'admin
2. **NegotiationAcceptedNotification** : Négociation acceptée (admin ou client)

## CSS Animations

```css
.highlighted-reservation {
  animation: highlightPulse 3s ease-in-out;
  background: linear-gradient(135deg, rgba(249, 115, 22, 0.2), rgba(239, 68, 68, 0.2));
  border-left: 4px solid #f97316;
  border-right: 2px solid #f97316;
  box-shadow: 0 0 20px rgba(249, 115, 22, 0.3);
}
```

## Test de la Fonctionnalité

1. Connectez-vous en tant qu'admin
2. Approuvez une réservation d'un client
3. Connectez-vous en tant que client
4. Cliquez sur la notification d'approbation
5. Vérifiez que vous êtes redirigé vers `/client/reservations` avec la réservation en surbrillance

## URL de Test
```
http://localhost:5173/client/reservations?highlight=123
```
(Remplacez 123 par l'ID d'une réservation existante)
