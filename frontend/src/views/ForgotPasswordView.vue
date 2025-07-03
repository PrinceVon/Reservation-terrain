<template>
  <div class="min-h-screen flex">
    <div class="flex-1 flex flex-col justify-center items-center bg-white px-8 py-12">
      <div class="w-full max-w-md">
        <div class="flex items-center mb-8">
          <span class="w-8 h-8 bg-green-600 rounded mr-2 flex items-center justify-center"><svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="4" y="4" width="16" height="16" rx="4" fill="currentColor" /></svg></span>
          <span class="text-2xl font-bold text-gray-900">FIVE CITY SPORTS</span>
        </div>
        <h1 class="text-3xl font-bold mb-2">Mot de passe oublié ?</h1>
        <p class="text-gray-500 mb-6">Entrez votre adresse e-mail pour recevoir un lien de réinitialisation.</p>
        <form @submit.prevent="handleForgot">
          <div class="mb-4">
            <label class="block mb-1 font-semibold">Adresse e-mail</label>
            <input v-model="email" type="email" class="w-full px-3 py-2 border rounded" required />
          </div>
          <button type="submit" class="w-full py-2 mt-2 font-bold text-white bg-green-600 rounded hover:bg-green-700">Envoyer le lien</button>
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
import { ref } from 'vue';

const email = ref('');
const message = ref('');
const error = ref('');

const handleForgot = async () => {
  message.value = '';
  error.value = '';
  try {
    // À adapter selon l'API backend
    // await axios.post('/api/password/forgot', { email: email.value });
    message.value = 'Un lien de réinitialisation a été envoyé à votre adresse e-mail.';
  } catch (e) {
    error.value = e.response?.data?.message || 'Erreur lors de la demande.';
  }
};
</script> 