# Système de Négociation des Abonnements

## 🎯 **Vue d'ensemble**

Le système de négociation des abonnements permet aux administrateurs de proposer des prix alternatifs aux clients et aux clients de négocier ces prix. Il fonctionne de manière similaire au système de négociation des réservations.

## 🔄 **Workflow de négociation**

### 1. **Création d'abonnement**
- Le client crée un abonnement → statut "en attente"
- L'admin voit l'abonnement dans sa liste

### 2. **Proposition de prix par l'admin**
- L'admin clique sur "💰 Proposer un prix"
- Modal avec :
  - Prix proposé (obligatoire)
  - Notes internes (optionnel)
  - Message au client (obligatoire)
- L'abonnement passe en statut "en négociation"

### 3. **Négociation**
- Le client voit le bouton "💬 Négocier"
- Ouverture du chat de négociation
- Le client peut :
  - Accepter le prix → statut "approuvée"
  - Refuser le prix → retour "en attente"
  - Proposer un nouveau prix
  - Envoyer des messages

### 4. **Finalisation**
- Si accepté : l'abonnement devient "approuvée"
- Si refusé : retour en "en attente"

## 🛠 **Fonctionnalités techniques**

### **Backend**
- **Modèle Message** : Support des abonnements (`subscription_id`)
- **Modèle Subscription** : Champs `admin_proposed_price`, `admin_notes`
- **Contrôleur** : `SubscriptionNegotiationController`
- **Routes API** : Toutes les opérations de négociation
- **Événements** : `NewMessageEvent` supporte réservations et abonnements
- **Canaux de diffusion** : `subscription.{id}` pour les messages temps réel

### **Frontend**
- **Composant** : `SubscriptionNegotiationChat.vue`
- **Interface Admin** : Modal de proposition de prix
- **Interface Client** : Chat de négociation avec proposition de prix

## 📡 **API Endpoints**

### **Proposition de prix (Admin)**
```
POST /api/subscriptions/{id}/propose-price
{
  "proposed_price": 15000,
  "notes": "Prix spécial pour client fidèle",
  "message": "Nous vous proposons un tarif préférentiel..."
}
```

### **Envoi de message**
```
POST /api/subscription-negotiations/message
{
  "subscription_id": 25,
  "content": "Pouvez-vous faire un effort sur le prix ?",
  "proposed_price": 14000
}
```

### **Accepter/Refuser**
```
PATCH /api/subscriptions/{id}/accept-negotiation
PATCH /api/subscriptions/{id}/refuse-negotiation
```

### **Récupérer les messages**
```
GET /api/subscriptions/{id}/messages
```

## 🎨 **Interface utilisateur**

### **Admin**
- Bouton "💰 Proposer un prix" sur les abonnements en attente
- Modal avec formulaire complet
- Bouton "💬 Voir la négociation" sur les abonnements en négociation

### **Client**
- Bouton "💬 Négocier" sur les abonnements en négociation
- Chat avec historique des messages
- Champ de prix proposé (optionnel)
- Boutons Accepter/Refuser

## 🔧 **Configuration**

### **Base de données**
- Table `messages` : colonne `subscription_id` ajoutée
- Table `subscriptions` : colonnes `admin_proposed_price`, `admin_notes`

### **Broadcasting**
- Canal `subscription.{id}` pour les messages temps réel
- Support des réservations et abonnements dans `NewMessageEvent`

## 🚀 **Utilisation**

### **Pour tester le système :**

1. **Créer un abonnement** (client)
2. **Se connecter en tant qu'admin**
3. **Cliquer "Proposer un prix"**
4. **Remplir le formulaire et valider**
5. **Se reconnecter en tant que client**
6. **Cliquer "Négocier"**
7. **Tester l'envoi de messages et l'acceptation/refus**

## 📝 **Notes importantes**

- Les prix sont stockés en entiers (FCFA)
- Le statut "en négociation" est temporaire
- Les messages sont conservés pour l'historique
- Le système supporte les deux sens de négociation (admin → client, client → admin)
