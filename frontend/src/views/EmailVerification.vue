<template>
  <div class="min-h-screen flex items-center justify-center bg-gray-50">
    <div class="max-w-md w-full bg-white rounded-lg shadow-md p-6">
      <div class="text-center">
        <div v-if="loading" class="mb-4">
          <span class="inline-block w-8 h-8 border-4 border-green-600 border-t-transparent rounded-full animate-spin"></span>
          <p class="mt-4 text-gray-600">Vérification en cours...</p>
        </div>
        <div v-else-if="message" class="text-green-700 font-bold text-lg mb-2">{{ message }}</div>
        <div v-else-if="error" class="text-red-600 font-bold text-lg mb-2">{{ error }}</div>
        <router-link to="/login" class="mt-6 inline-block text-green-700 hover:underline">Retour à la connexion</router-link>
      </div>
    </div>
  </div>
</template>

<script setup>
import { onMounted, ref } from 'vue';
import { useRoute } from 'vue-router';
import axios from '@/plugins/axios';

const route = useRoute();
const loading = ref(true);
const message = ref('');
const error = ref('');

onMounted(async () => {
  try {
    const { id, hash } = route.params;
    const { expires, signature } = route.query;
    await axios.get(`/email/verify/${id}/${hash}?expires=${expires}&signature=${signature}`);
    message.value = 'Votre adresse e-mail a bien été vérifiée !';
  } catch (e) {
    error.value = e.response?.data?.message || 'Erreur lors de la vérification.';
  } finally {
    loading.value = false;
  }
});
</script> 