import { defineStore } from 'pinia';
import api from '@/plugins/axios';

export const useUserStore = defineStore('user', {
  state: () => ({
    user: null,
    token: localStorage.getItem('access_token') || null,
  }),
  actions: {
    async login(email, password) {
      const response = await api.post('/login', { email, password });
      this.token = response.data.access_token;
      localStorage.setItem('access_token', this.token);
      this.user = response.data.user;
    },
    async register(payload) {
      const response = await api.post('/register', payload);
      this.token = response.data.access_token;
      localStorage.setItem('access_token', this.token);
      this.user = response.data.user;
    },
    logout() {
      this.token = null;
      this.user = null;
      localStorage.removeItem('access_token');
    },
    setUser(user) {
      this.user = user;
    },
    async fetchUser() {
      if (!this.token) return;
      try {
        const response = await api.get('/me');
        this.user = response.data.user;
      } catch (e) {
        this.logout();
      }
    },
    async updateProfile(payload) {
      const response = await api.put('/profile', payload);
      this.user = response.data.user;
    },
    async updatePassword(payload) {
      await api.put('/profile/password', payload);
    },
  },
}); 