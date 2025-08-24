# Système de Pages d'Erreur - Five City Sports

## 📋 Vue d'ensemble

Ce document décrit le système de gestion d'erreurs implémenté dans l'application Five City Sports, incluant les pages d'erreur personnalisées et le gestionnaire d'erreurs centralisé.

## 🎨 Pages d'Erreur Disponibles

### 1. **Error404.vue** - Page introuvable
- **Route**: `/error/404`
- **Couleur**: Orange/Rouge
- **Icône**: ⚽ (ballon de football)
- **Utilisation**: Pages non trouvées, URLs invalides
- **Actions**: Retour à l'accueil, voir les terrains

### 2. **Error500.vue** - Erreur serveur
- **Route**: `/error/500`
- **Couleur**: Rouge/Rose
- **Icône**: 🛠️ (outils)
- **Utilisation**: Erreurs serveur, maintenance
- **Actions**: Réessayer, retour à l'accueil

### 3. **Error403.vue** - Accès interdit
- **Route**: `/error/403`
- **Couleur**: Jaune/Orange
- **Icône**: 🚫 (interdiction)
- **Utilisation**: Permissions insuffisantes
- **Actions**: Se connecter, retour à l'accueil

### 4. **Error401.vue** - Accès non autorisé
- **Route**: `/error/401`
- **Couleur**: Bleu/Indigo
- **Icône**: 🔐 (cadenas)
- **Utilisation**: Authentification requise
- **Actions**: Se connecter, créer un compte

### 5. **ErrorNetwork.vue** - Problème de connexion
- **Route**: `/error/network`
- **Couleur**: Gris/Slate
- **Icône**: 📡 (antenne)
- **Utilisation**: Erreurs réseau, connexion perdue
- **Actions**: Réessayer, retour à l'accueil

### 6. **ErrorGeneric.vue** - Erreur générique
- **Route**: `/error`
- **Couleur**: Violet/Rose
- **Icône**: ❓ (point d'interrogation)
- **Utilisation**: Erreurs non spécifiques
- **Actions**: Retour en arrière, accueil

## 🛠️ Gestionnaire d'Erreurs Centralisé

### Fichier: `utils/errorHandler.js`

Le gestionnaire d'erreurs offre les fonctionnalités suivantes :

#### Méthodes principales :
- `handleHttpError(error)` - Gestion des erreurs HTTP
- `handleAuthError(error)` - Gestion des erreurs d'authentification
- `handleValidationError(error)` - Gestion des erreurs de validation
- `handleError(error)` - Gestion des erreurs génériques
- `navigateToError(type, params)` - Navigation vers une page d'erreur
- `showErrorNotification(message, duration)` - Notification d'erreur
- `showSuccessNotification(message, duration)` - Notification de succès

#### Intégration avec Axios :
```javascript
// Intercepteur de réponse pour gérer automatiquement les erreurs
api.interceptors.response.use(
  response => response,
  error => {
    // Gestion automatique selon le type d'erreur
    if (error.response?.status === 401) {
      errorHandler.handleAuthError(error);
    } else if (error.response?.status === 403) {
      errorHandler.handleHttpError(error);
    }
    // ... autres cas
    return Promise.reject(error);
  }
);
```

## 🚀 Utilisation

### Navigation manuelle vers une page d'erreur :
```javascript
import errorHandler from '@/utils/errorHandler';

// Navigation simple
errorHandler.navigateToError('404');

// Navigation avec paramètres
errorHandler.navigateToError('generic', {
  code: 'CUSTOM_ERROR',
  message: 'Message personnalisé'
});
```

### Affichage de notifications :
```javascript
// Notification d'erreur
errorHandler.showErrorNotification('Une erreur s\'est produite');

// Notification de succès
errorHandler.showSuccessNotification('Opération réussie !');
```

### Gestion d'erreurs dans les composants :
```javascript
try {
  const response = await api.get('/some-endpoint');
  // Traitement de la réponse
} catch (error) {
  // Le gestionnaire d'erreurs s'occupe automatiquement de la redirection
  // ou vous pouvez gérer manuellement :
  if (error.response?.status === 422) {
    const validationErrors = errorHandler.handleValidationError(error);
    // Afficher les erreurs dans le formulaire
  }
}
```

## 🎯 Routes de Test

### Page de test : `/test-errors`
Une page de test est disponible pour vérifier toutes les pages d'erreur :
- Test de chaque type d'erreur
- Test des notifications
- Navigation entre les pages

**⚠️ Note**: Cette page doit être supprimée en production.

## 🎨 Design et Animations

### Caractéristiques communes :
- **Arrière-plan**: Gradient sombre avec effet glassmorphism
- **Animations**: Effets de pulse, bounce, et transitions fluides
- **Responsive**: Design adaptatif pour mobile et desktop
- **Cohérence**: Style uniforme avec le reste de l'application

### Couleurs par type d'erreur :
- **404**: Orange/Rouge (sportif, énergique)
- **500**: Rouge/Rose (urgent, critique)
- **403**: Jaune/Orange (attention, avertissement)
- **401**: Bleu/Indigo (information, authentification)
- **Network**: Gris/Slate (neutre, technique)
- **Generic**: Violet/Rose (mystérieux, inconnu)

## 🔧 Configuration

### Initialisation dans main.js :
```javascript
import errorHandler from '@/utils/errorHandler';

// Initialiser le gestionnaire
errorHandler.init();
errorHandler.setRouter(router);
```

### Routes dans router/index.js :
```javascript
// Routes d'erreur
{
  path: '/error/404',
  name: 'error-404',
  component: () => import('@/views/errors/Error404.vue'),
},
// ... autres routes d'erreur

// Route catch-all pour les pages non trouvées
{
  path: '/:pathMatch(.*)*',
  name: 'not-found',
  component: () => import('@/views/errors/Error404.vue'),
}
```

## 📱 Accessibilité

### Fonctionnalités incluses :
- **Contraste**: Couleurs avec contraste suffisant
- **Navigation clavier**: Tous les éléments sont accessibles au clavier
- **Lecteurs d'écran**: Textes alternatifs et structure sémantique
- **Focus visible**: Indicateurs de focus pour la navigation

## 🚀 Évolutions Futures

### Améliorations possibles :
- **Analytics**: Traçage des erreurs pour analyse
- **Rapports automatiques**: Envoi automatique des erreurs au support
- **Mode hors ligne**: Pages d'erreur fonctionnelles sans connexion
- **Personnalisation**: Messages d'erreur adaptés au contexte utilisateur

## 📞 Support

Pour toute question concernant le système d'erreurs :
- **Email**: support@fivecitysports.com
- **Documentation**: Ce fichier et les commentaires dans le code
- **Tests**: Utiliser la page `/test-errors` pour vérifier le fonctionnement

