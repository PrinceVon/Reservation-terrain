import { defineStore } from 'pinia';
import api from '@/plugins/axios';

export const useUserStore = defineStore('user', {
  state: () => ({
    user: null,
    token: localStorage.getItem('access_token') || null,
  }),
  actions: {
    async login(email, password) {
      try {
        const response = await api.post('/login', { email, password });
        this.token = response.data.access_token;
        localStorage.setItem('access_token', this.token);
        this.user = response.data.user;
        return response.data;
      } catch (error) {
        // Si c'est une erreur de désactivation, la laisser passer
        if (error.response?.status === 403) {
          throw error; // Laisser l'erreur passer au composant
        }
        throw error;
      }
    },
    async register(payload) {
      const response = await api.post('/register', payload);
      this.token = response.data.access_token;
      localStorage.setItem('access_token', this.token);
      this.user = response.data.user;
      return response.data;
    },
    async logout() {
      try {
        await api.post('/logout');
      } catch (error) {
        console.error('Erreur lors de la déconnexion:', error);
      } finally {
      this.token = null;
      this.user = null;
      localStorage.removeItem('access_token');
      window.location.href = '/';
      }
    },
    setUser(user) {
      this.user = user;
    },
    async fetchUser() {
      if (!this.token) return;
      try {
        const response = await api.get('/user');
        this.user = response.data;
      } catch (e) {
        // Ne pas se déconnecter automatiquement en cas d'erreur
        console.error('Erreur lors de la récupération de l\'utilisateur:', e);
        
        // Si c'est une erreur 401 (non autorisé), le token est invalide
        if (e.response?.status === 401) {
          // Nettoyer le token invalide sans redirection
          this.token = null;
          this.user = null;
          localStorage.removeItem('access_token');
        }
        // Pour les autres erreurs, ne rien faire (pas de redirection)
      }
    },
    async updateProfile(payload) {
      let data = payload;
      let config = {};
      if (payload.profile_picture instanceof File) {
        data = new FormData();
        Object.entries(payload).forEach(([key, value]) => {
          data.append(key, value);
        });
        config.headers = { 'Content-Type': 'multipart/form-data' };
      }
      const response = await api.post('/profile', data, config);
      this.user = response.data.user;
    },
    async updatePassword(payload) {
      await api.put('/profile/password', payload);
    },
    async deleteProfilePhoto() {
      const response = await api.delete('/profile/photo');
      this.user = response.data.user;
    },
    async checkEmailVerification() {
      const response = await api.get('/email/verify');
      return response.data;
    },
    async resendVerificationEmail() {
      const response = await api.post('/email/verification-notification');
      return response.data;
    },
  },
}); 