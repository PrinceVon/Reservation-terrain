<template>
  <div class="min-h-screen flex">
    <div class="flex-1 flex flex-col justify-center items-center bg-white px-8 py-12">
      <div class="w-full max-w-md">
        <div class="flex items-center mb-8">
          <span class="w-8 h-8 bg-green-600 rounded mr-2 flex items-center justify-center"><svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="4" y="4" width="16" height="16" rx="4" fill="currentColor" /></svg></span>
          <span class="text-2xl font-bold text-gray-900">FIVE CITY SPORTS</span>
        </div>
        <h1 class="text-3xl font-bold mb-2">Nouveau mot de passe</h1>
        <p class="text-gray-500 mb-6">Choisissez un nouveau mot de passe pour votre compte.</p>
        <form @submit.prevent="handleReset">
          <input v-model="token" type="hidden" />
          <div class="mb-4">
            <label class="block mb-1 font-semibold">Adresse e-mail</label>
            <input v-model="email" type="email" class="w-full px-3 py-2 border rounded" required />
          </div>
          <div class="mb-4">
            <label class="block mb-1 font-semibold">Nouveau mot de passe</label>
            <div class="relative">
              <input 
                v-model="password" 
                :type="showPassword ? 'text' : 'password'" 
                class="w-full px-3 py-2 pr-10 border rounded" 
                required 
              />
              <button 
                type="button"
                @click="showPassword = !showPassword"
                class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-500 hover:text-gray-700"
              >
                <svg v-if="showPassword" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21"></path>
                </svg>
                <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                </svg>
              </button>
            </div>
          </div>
          <div class="mb-4">
            <label class="block mb-1 font-semibold">Confirmer le mot de passe</label>
            <div class="relative">
              <input 
                v-model="password_confirmation" 
                :type="showPasswordConfirmation ? 'text' : 'password'" 
                class="w-full px-3 py-2 pr-10 border rounded" 
                required 
              />
              <button 
                type="button"
                @click="showPasswordConfirmation = !showPasswordConfirmation"
                class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-500 hover:text-gray-700"
              >
                <svg v-if="showPasswordConfirmation" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21"></path>
                </svg>
                <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                </svg>
              </button>
            </div>
          </div>
          <button type="submit" class="w-full py-2 mt-2 font-bold text-white bg-green-600 rounded hover:bg-green-700">Réinitialiser le mot de passe</button>
          <div v-if="message" class="mt-4 text-green-700 text-center">{{ message }}</div>
          <div v-if="error" class="mt-4 text-red-600 text-center">{{ error }}</div>
        </form>
        <div class="text-center text-sm text-gray-500 mt-6">
          <router-link to="/login" class="text-green-700 hover:underline">Retour à la connexion</router-link>
        </div>
      </div>
    </div>
    <div class="hidden md:flex flex-1 bg-cover bg-center" style="background-image: url('/src/assets/images/gazon.jpeg');"></div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from '@/plugins/axios';
import { useRoute, useRouter } from 'vue-router';

const route = useRoute();
const router = useRouter();
const token = ref('');
const email = ref('');
const password = ref('');
const password_confirmation = ref('');
const message = ref('');
const error = ref('');
const showPassword = ref(false);
const showPasswordConfirmation = ref(false);

onMounted(() => {
  token.value = route.query.token || '';
  email.value = route.query.email || '';
});

const handleReset = async () => {
  message.value = '';
  error.value = '';
  if (password.value !== password_confirmation.value) {
    error.value = 'Les mots de passe ne correspondent pas.';
    return;
  }
  try {
    await axios.post('/password/reset', {
      token: token.value,
      email: email.value,
      password: password.value,
      password_confirmation: password_confirmation.value
    });
    message.value = 'Votre mot de passe a été réinitialisé avec succès.';
    setTimeout(() => router.push('/login'), 2000);
  } catch (e) {
    error.value = e.response?.data?.message || 'Erreur lors de la réinitialisation.';
  }
};
</script> 