<template>
  <div class="flex flex-col items-center justify-center min-h-screen bg-gray-100">
    <div class="w-full max-w-sm p-6 bg-white rounded shadow">
      <h2 class="mb-4 text-2xl font-bold text-center">Inscription</h2>
      <form @submit.prevent="handleRegister">
        <div class="mb-4">
          <label class="block mb-1 font-semibold">Nom</label>
          <input v-model="name" type="text" class="w-full px-3 py-2 border rounded" required />
        </div>
        <div class="mb-4">
          <label class="block mb-1 font-semibold">Email</label>
          <input v-model="email" type="email" class="w-full px-3 py-2 border rounded" required />
        </div>
        <div class="mb-4">
          <label class="block mb-1 font-semibold">Mot de passe</label>
          <input v-model="password" type="password" class="w-full px-3 py-2 border rounded" required />
        </div>
        <div class="mb-4">
          <label class="block mb-1 font-semibold">Confirmer le mot de passe</label>
          <input v-model="password_confirmation" type="password" class="w-full px-3 py-2 border rounded" required />
        </div>
        <button type="submit" class="w-full py-2 mt-2 font-bold text-white bg-green-600 rounded hover:bg-green-700">S'inscrire</button>
        <div v-if="error" class="mt-4 text-sm text-red-600 text-center">{{ error }}</div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import { useUserStore } from '@/store/user';
import { useRouter } from 'vue-router';

const name = ref('');
const email = ref('');
const password = ref('');
const password_confirmation = ref('');
const error = ref('');
const userStore = useUserStore();
const router = useRouter();

const handleRegister = async () => {
  error.value = '';
  try {
    await userStore.register({
      name: name.value,
      email: email.value,
      password: password.value,
      password_confirmation: password_confirmation.value,
    });
    router.push('/'); // Redirige vers l'accueil ou dashboard
  } catch (e) {
    error.value = e.response?.data?.errors
      ? Object.values(e.response.data.errors).flat().join(' ')
      : (e.response?.data?.message || 'Erreur lors de l\'inscription.');
  }
};
</script> 