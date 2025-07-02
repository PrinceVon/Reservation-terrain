<template>
  <div class="flex flex-col items-center justify-center min-h-screen bg-gray-100">
    <div class="w-full max-w-sm p-6 bg-white rounded shadow text-black">
      <h2 class="mb-4 text-2xl font-bold text-center text-black !opacity-100">Connexion</h2>
      <form @submit.prevent="handleLogin">
        <div class="mb-4">
          <label class="block mb-1 font-semibold text-gray-700">Email</label>
          <input v-model="email" type="email" class="w-full px-3 py-2 border rounded text-gray-900 placeholder-gray-400" required />
        </div>
        <div class="mb-4">
          <label class="block mb-1 font-semibold text-gray-700">Mot de passe</label>
          <input v-model="password" type="password" class="w-full px-3 py-2 border rounded text-gray-900 placeholder-gray-400" required />
        </div>
        <button type="submit" class="w-full py-2 mt-2 font-bold text-white bg-blue-600 rounded hover:bg-blue-700">Se connecter</button>
        <div v-if="error" class="mt-4 text-sm text-red-600 text-center">{{ error }}</div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import { useUserStore } from '@/store/user';
import { useRouter } from 'vue-router';

const email = ref('');
const password = ref('');
const error = ref('');
const userStore = useUserStore();
const router = useRouter();

const handleLogin = async () => {
  error.value = '';
  try {
    await userStore.login(email.value, password.value);
    router.push('/'); // Redirige vers l'accueil ou dashboard
  } catch (e) {
    error.value = e.response?.data?.message || 'Erreur de connexion.';
  }
};
</script> 