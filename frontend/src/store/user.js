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
      // if (!this.user.email_verified_at) {
      //   window.location.href = '/verify-email';
      // }
    },
    async register(payload) {
      const response = await api.post('/register', payload);
      this.token = response.data.access_token;
      localStorage.setItem('access_token', this.token);
      this.user = response.data.user;
      // if (!this.user.email_verified_at) {
      //   window.location.href = '/verify-email';
      // }
    },
    logout() {
      this.token = null;
      this.user = null;
      localStorage.removeItem('access_token');
      window.location.href = '/';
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
        this.logout();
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
  },
}); 