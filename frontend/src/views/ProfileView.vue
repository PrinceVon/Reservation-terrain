<template>
  <div class="max-w-xl mx-auto mt-10 p-8 bg-white rounded shadow">
    <h1 class="text-2xl font-bold mb-6">Mon profil</h1>
    <form @submit.prevent="updateProfile">
      <div class="mb-4">
        <label class="block font-semibold mb-1">Nom</label>
        <input v-model="name" type="text" class="w-full px-3 py-2 border rounded" />
      </div>
      <div class="mb-4">
        <label class="block font-semibold mb-1">Email</label>
        <input :value="user.email" type="email" class="w-full px-3 py-2 border rounded bg-gray-100" disabled />
      </div>
      <div class="mb-4">
        <label class="block font-semibold mb-1">Rôle</label>
        <input :value="user.role" type="text" class="w-full px-3 py-2 border rounded bg-gray-100" disabled />
      </div>
      <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded font-semibold hover:bg-green-700">Mettre à jour</button>
      <div v-if="success" class="mt-4 text-green-600">Profil mis à jour !</div>
      <div v-if="error" class="mt-4 text-red-600">{{ error }}</div>
    </form>

    <hr class="my-8" />
    <h2 class="text-xl font-bold mb-4">Changer le mot de passe</h2>
    <form @submit.prevent="updatePassword">
      <div class="mb-4">
        <label class="block font-semibold mb-1">Nouveau mot de passe</label>
        <input v-model="password" type="password" class="w-full px-3 py-2 border rounded" />
      </div>
      <div class="mb-4">
        <label class="block font-semibold mb-1">Confirmer le mot de passe</label>
        <input v-model="password_confirmation" type="password" class="w-full px-3 py-2 border rounded" />
      </div>
      <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded font-semibold hover:bg-blue-700">Changer le mot de passe</button>
      <div v-if="successPwd" class="mt-4 text-green-600">Mot de passe mis à jour !</div>
      <div v-if="errorPwd" class="mt-4 text-red-600">{{ errorPwd }}</div>
    </form>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { useUserStore } from '@/store/user';

const userStore = useUserStore();
const user = computed(() => userStore.user || {});
const name = ref(user.value.name || '');
const password = ref('');
const password_confirmation = ref('');
const success = ref(false);
const error = ref('');
const successPwd = ref(false);
const errorPwd = ref('');

const updateProfile = async () => {
  success.value = false;
  error.value = '';
  try {
    await userStore.updateProfile({ name: name.value });
    success.value = true;
  } catch (e) {
    error.value = e.response?.data?.message || 'Erreur lors de la mise à jour.';
  }
};

const updatePassword = async () => {
  successPwd.value = false;
  errorPwd.value = '';
  if (password.value !== password_confirmation.value) {
    errorPwd.value = 'Les mots de passe ne correspondent pas.';
    return;
  }
  try {
    await userStore.updatePassword({ password: password.value, password_confirmation: password_confirmation.value });
    successPwd.value = true;
    password.value = '';
    password_confirmation.value = '';
  } catch (e) {
    errorPwd.value = e.response?.data?.message || 'Erreur lors du changement de mot de passe.';
  }
};
</script> 