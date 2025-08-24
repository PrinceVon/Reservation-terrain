import { useRouter } from 'vue-router';

/**
 * Gestionnaire d'erreurs centralisé pour l'application
 */
class ErrorHandler {
  constructor() {
    this.router = null;
  }

  /**
   * Initialise le gestionnaire d'erreurs
   */
  init() {
    // Gestionnaire d'erreurs global pour les erreurs non capturées
    window.addEventListener('error', (event) => {
      console.error('Erreur JavaScript non capturée:', event.error);
      this.handleError(event.error);
    });

    // Gestionnaire pour les promesses rejetées
    window.addEventListener('unhandledrejection', (event) => {
      console.error('Promesse rejetée non gérée:', event.reason);
      this.handleError(event.reason);
    });
  }

  /**
   * Définit le router pour la navigation
   */
  setRouter(router) {
    this.router = router;
  }

  /**
   * Gère les erreurs HTTP
   */
  handleHttpError(error) {
    console.error('Erreur HTTP:', error);

    if (!error.response) {
      // Erreur de réseau
      this.navigateToError('network', {
        message: 'Impossible de se connecter au serveur. Vérifiez votre connexion internet.'
      });
      return;
    }

    const status = error.response.status;
    const message = error.response.data?.message || 'Une erreur s\'est produite';

    switch (status) {
      case 401:
        this.navigateToError('401', { message });
        break;
      case 403:
        this.navigateToError('403', { message });
        break;
      case 404:
        this.navigateToError('404', { message });
        break;
      case 500:
        this.navigateToError('500', { message });
        break;
      default:
        this.navigateToError('generic', {
          code: `HTTP_${status}`,
          message
        });
    }
  }

  /**
   * Gère les erreurs d'authentification
   */
  handleAuthError(error) {
    console.error('Erreur d\'authentification:', error);
    
    // Supprimer le token invalide
    localStorage.removeItem('access_token');
    
    this.navigateToError('401', {
      message: 'Votre session a expiré. Veuillez vous reconnecter.'
    });
  }

  /**
   * Gère les erreurs de validation
   */
  handleValidationError(error) {
    console.error('Erreur de validation:', error);
    
    // Retourner les erreurs de validation pour affichage dans le formulaire
    return error.response?.data?.errors || {};
  }

  /**
   * Gère les erreurs génériques
   */
  handleError(error) {
    console.error('Erreur générique:', error);
    
    this.navigateToError('generic', {
      code: error.code || 'UNKNOWN_ERROR',
      message: error.message || 'Une erreur inattendue s\'est produite'
    });
  }

  /**
   * Navigue vers une page d'erreur spécifique
   */
  navigateToError(type, params = {}) {
    if (!this.router) {
      console.error('Router non initialisé');
      return;
    }

    const query = {};
    
    // Ajouter les paramètres à la query string
    Object.keys(params).forEach(key => {
      query[key] = params[key];
    });

    this.router.push({
      name: `error-${type}`,
      query
    });
  }

  /**
   * Affiche une notification d'erreur
   */
  showErrorNotification(message, duration = 5000) {
    // Créer une notification d'erreur
    const notification = document.createElement('div');
    notification.className = 'fixed top-4 right-4 bg-red-500 text-white px-6 py-4 rounded-lg shadow-lg z-50 transform translate-x-full transition-transform duration-300';
    notification.innerHTML = `
      <div class="flex items-center space-x-2">
        <span class="text-xl">⚠️</span>
        <span>${message}</span>
        <button onclick="this.parentElement.parentElement.remove()" class="ml-4 text-white hover:text-gray-200">×</button>
      </div>
    `;
    
    document.body.appendChild(notification);
    
    // Animer l'entrée
    setTimeout(() => {
      notification.classList.remove('translate-x-full');
    }, 100);
    
    // Supprimer automatiquement
    setTimeout(() => {
      notification.classList.add('translate-x-full');
      setTimeout(() => {
        if (notification.parentElement) {
          notification.remove();
        }
      }, 300);
    }, duration);
  }

  /**
   * Affiche une notification de succès
   */
  showSuccessNotification(message, duration = 3000) {
    const notification = document.createElement('div');
    notification.className = 'fixed top-4 right-4 bg-green-500 text-white px-6 py-4 rounded-lg shadow-lg z-50 transform translate-x-full transition-transform duration-300';
    notification.innerHTML = `
      <div class="flex items-center space-x-2">
        <span class="text-xl">✅</span>
        <span>${message}</span>
        <button onclick="this.parentElement.parentElement.remove()" class="ml-4 text-white hover:text-gray-200">×</button>
      </div>
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
      notification.classList.remove('translate-x-full');
    }, 100);
    
    setTimeout(() => {
      notification.classList.add('translate-x-full');
      setTimeout(() => {
        if (notification.parentElement) {
          notification.remove();
        }
      }, 300);
    }, duration);
  }
}

// Instance singleton
const errorHandler = new ErrorHandler();

export default errorHandler;

