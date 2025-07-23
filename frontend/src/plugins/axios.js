import axios from 'axios';

const api = axios.create({
  baseURL: 'http://localhost:8000/api', 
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
    if (error.response?.status === 401) {
      // Vérifier si c'est une tentative de login
      const isLoginAttempt = error.config?.url?.includes('/login');
      
      if (!isLoginAttempt) {
        window.location.href = '/login';
      }
    }
    if (error.response?.status === 403 && error.response?.data?.message?.includes('désactivé')) {
      localStorage.removeItem('access_token');
      localStorage.setItem('account_deactivated', '1');
      window.location.href = '/login';
    }
    return Promise.reject(error);
  }
);

export default api; 