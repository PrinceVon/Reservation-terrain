<template>
  <div class="max-w-xl mx-auto mt-10 p-8 bg-white rounded shadow">
    <h1 class="text-2xl font-bold mb-6 text-green-700">Mon profil</h1>
    <div class="flex items-center mb-6">
      <img :src="profilePictureUrl" alt="Photo de profil" class="w-20 h-20 rounded-full object-cover border mr-4 cursor-pointer" @click="showLightbox = true" />
      <input type="file" accept="image/*" @change="onFileChange" class="block" />
      <button v-if="user.profile_picture" @click="deletePhoto" class="ml-4 px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600">Supprimer la photo</button>
    </div>
    <!-- Lightbox -->
    <div v-if="showLightbox" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-80">
      <button @click="showLightbox = false" class="absolute top-4 right-4 text-white text-3xl font-bold">&times;</button>
      <img :src="profilePictureUrl" class="max-h-[80vh] max-w-[90vw] rounded-full shadow-lg border-4 border-white" />
    </div>
    <form @submit.prevent="updateProfile">
      <div class="mb-4">
        <label class="block font-bold mb-1 text-gray-900">Nom</label>
        <input v-model="name" type="text" class="w-full px-3 py-2 border rounded text-gray-900 bg-gray-100 focus:bg-white focus:border-green-600" />
      </div>
      <div class="mb-4">
        <label class="block font-bold mb-1 text-gray-900">Email</label>
        <input :value="user.email" type="email" class="w-full px-3 py-2 border rounded bg-gray-100 text-gray-900" disabled />
      </div>
      <div class="mb-4">
        <label class="block font-bold mb-1 text-gray-900">Rôle</label>
        <input :value="user.role" type="text" class="w-full px-3 py-2 border rounded bg-gray-100 text-gray-900" disabled />
      </div>
      <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded font-bold hover:bg-green-700">Mettre à jour</button>
      <div v-if="success" class="mt-4 text-green-600 font-bold">Profil mis à jour !</div>
      <div v-if="error" class="mt-4 text-red-600 font-bold">{{ error }}</div>
    </form>

    <hr class="my-8" />
    
    <!-- Section pour les clients -->
    <div v-if="user.role === 'client'" class="mb-8">
      <h2 class="text-xl font-bold mb-4 text-green-800">Actions</h2>
      <div class="flex flex-wrap gap-4">
        <router-link to="/reviews" class="px-4 py-2 bg-purple-600 text-white rounded hover:bg-purple-700 transition font-bold">
          Laisser un avis sur l'application
        </router-link>
      </div>
    </div>
    
    <hr class="my-8" />
    <h2 class="text-xl font-bold mb-4 text-green-800">Changer le mot de passe</h2>
    <form @submit.prevent="updatePassword">
      <div class="mb-4">
        <label class="block font-bold mb-1 text-gray-900">Nouveau mot de passe</label>
        <input v-model="password" type="password" class="w-full px-3 py-2 border rounded text-gray-900 bg-gray-100 focus:bg-white focus:border-green-600" />
      </div>
      <div class="mb-4">
        <label class="block font-bold mb-1 text-gray-900">Confirmer le mot de passe</label>
        <input v-model="password_confirmation" type="password" class="w-full px-3 py-2 border rounded text-gray-900 bg-gray-100 focus:bg-white focus:border-green-600" />
      </div>
      <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded font-bold hover:bg-blue-700">Changer le mot de passe</button>
      <div v-if="successPwd" class="mt-4 text-green-600 font-bold">Mot de passe mis à jour !</div>
      <div v-if="errorPwd" class="mt-4 text-red-600 font-bold">{{ errorPwd }}</div>
    </form>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { useUserStore } from '@/store/user';
import { useRouter } from 'vue-router';

const userStore = useUserStore();
const router = useRouter();
const user = computed(() => userStore.user || {});
const name = ref(user.value.name || '');
const password = ref('');
const password_confirmation = ref('');
const success = ref(false);
const error = ref('');
const successPwd = ref(false);
const errorPwd = ref('');
const profilePicture = ref(null);
const showLightbox = ref(false);

const profilePictureUrl = computed(() => {
  if (profilePicture.value) {
    return URL.createObjectURL(profilePicture.value);
  }
  if (user.value.profile_picture) {
    return user.value.profile_picture.startsWith('http')
      ? user.value.profile_picture
      : `${import.meta.env.VITE_BACKEND_URL || 'http://localhost:8000'}/storage/${user.value.profile_picture}`;
  }
  return 'https://ui-avatars.com/api/?name=' + encodeURIComponent(user.value.name || 'User');
});

const onFileChange = (e) => {
  const file = e.target.files[0];
  if (file) {
    profilePicture.value = file;
  }
};

const updateProfile = async () => {
  success.value = false;
  error.value = '';
  try {
    await userStore.updateProfile({ name: name.value, profile_picture: profilePicture.value });
    success.value = true;
    profilePicture.value = null;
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

const goToProfile = () => {
  router.push('/profile');
};

const deletePhoto = async () => {
  if (!confirm('Voulez-vous vraiment supprimer votre photo de profil ?')) return;
  try {
    await userStore.deleteProfilePhoto();
    profilePicture.value = null;
  } catch (e) {}
};
</script> 