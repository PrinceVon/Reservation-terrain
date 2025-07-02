import axios from 'axios';

const api = axios.create({
  baseURL: 'http://localhost:8000/api', // à adapter si besoin
});

// Ajouter le token d'authentification à chaque requête si présent
api.interceptors.request.use((config) => {
  const token = localStorage.getItem('access_token');
  if (token) {
    config.headers.Authorization = `Bearer ${token}`;
  }
  return config;
});

export default api; 