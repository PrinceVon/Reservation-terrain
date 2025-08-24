import axios from 'axios';
import errorHandler from '@/utils/errorHandler';

const api = axios.create({
  baseURL: '/api', 
});

// Ajouter le token d'authentification à chaque requête si présent
api.interceptors.request.use((config) => {
  const token = localStorage.getItem('access_token');
  if (token) {
    config.headers.Authorization = `Bearer ${token}`;
  }
  return config;
});

api.interceptors.response.use(
  response => response,
  error => {
    // Gestion des erreurs HTTP avec le gestionnaire centralisé
    if (error.response?.status === 401) {
      // Vérifier si c'est une tentative de login
      const isLoginAttempt = error.config?.url?.includes('/login');
      
      // Ne rediriger que si ce n'est PAS une tentative de login ET qu'on n'est pas déjà sur la page de login
      if (!isLoginAttempt && window.location.pathname !== '/login') {
        errorHandler.handleAuthError(error);
        return Promise.reject(error);
      }
    }
    
    // Gestion des erreurs 403 (accès interdit)
    if (error.response?.status === 403) {
      errorHandler.handleHttpError(error);
      return Promise.reject(error);
    }
    
    // Gestion des erreurs 404 (ressource non trouvée)
    if (error.response?.status === 404) {
      errorHandler.handleHttpError(error);
      return Promise.reject(error);
    }
    
    // Gestion des erreurs 500 (erreur serveur)
    if (error.response?.status >= 500) {
      errorHandler.handleHttpError(error);
      return Promise.reject(error);
    }
    
    // Gestion des erreurs de réseau
    if (!error.response) {
      errorHandler.handleHttpError(error);
      return Promise.reject(error);
    }
    
    return Promise.reject(error);
  }
);

export default api; 