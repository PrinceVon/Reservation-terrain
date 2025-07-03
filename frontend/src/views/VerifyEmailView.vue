<template>
  <div class="min-h-screen flex">
    <div class="flex-1 flex flex-col justify-center items-center bg-white px-8 py-12">
      <div class="w-full max-w-md">
        <div class="flex items-center mb-8">
          <span class="w-8 h-8 bg-green-600 rounded mr-2 flex items-center justify-center"><svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="4" y="4" width="16" height="16" rx="4" fill="currentColor" /></svg></span>
          <span class="text-2xl font-bold text-gray-900">FIVE CITY SPORTS</span>
        </div>
        <h1 class="text-3xl font-bold mb-2">Vérification de l'email</h1>
        <p class="text-gray-500 mb-6">Un email de vérification a été envoyé à votre adresse. Veuillez cliquer sur le lien reçu pour activer votre compte.</p>
        <div class="flex flex-col gap-3">
          <button @click="resend" class="w-full py-2 font-bold text-white bg-green-600 rounded hover:bg-green-700">Renvoyer l'email de vérification</button>
          <button @click="refresh" class="w-full py-2 font-bold text-green-700 border border-green-600 rounded hover:bg-green-50">J'ai déjà validé mon email</button>
        </div>
        <div v-if="message" class="mt-4 text-green-700 text-center">{{ message }}</div>
        <div v-if="error" class="mt-4 text-red-600 text-center">{{ error }}</div>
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
import axios from '@/plugins/axios';
import { useRouter } from 'vue-router';

const message = ref('');
const error = ref('');
const router = useRouter();

const resend = async () => {
  message.value = '';
  error.value = '';
  try {
    await axios.post('/email/verification-notification');
    message.value = "Un nouvel email de vérification a été envoyé.";
  } catch (e) {
    error.value = e.response?.data?.message || "Erreur lors de l'envoi.";
  }
};

const refresh = async () => {
  try {
    const res = await axios.get('/email/verify');
    if (res.data.verified) {
      router.push('/');
    } else {
      error.value = "Votre email n'est pas encore vérifié.";
    }
  } catch (e) {
    error.value = e.response?.data?.message || "Erreur lors de la vérification.";
  }
};
</script> 