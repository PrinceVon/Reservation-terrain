<template>
  <div class="min-h-screen flex bg-gray-50">
    <!-- Partie gauche : formulaire -->
    <div class="flex-1 flex flex-col justify-center items-center bg-white px-8 py-12 shadow-lg rounded-lg">
      <div class="w-full max-w-md">
        <div class="flex items-center mb-8">
          <span class="w-8 h-8 bg-green-600 rounded mr-2 flex items-center justify-center"><svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="4" y="4" width="16" height="16" rx="4" fill="currentColor" /></svg></span>
          <span class="text-2xl font-bold text-green-700">FIVE CITY SPORTS</span>
        </div>
        <h1 class="text-3xl font-bold mb-2 text-green-800">Créer un compte</h1>
        <p class="text-gray-900 mb-6 text-lg font-semibold">Inscrivez-vous pour réserver un terrain ou gérer vos réservations</p>
        
        <!-- Message de succès pour vérification d'email -->
        <div v-if="successMessage" class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
          {{ successMessage }}
        </div>
        
        <form @submit.prevent="handleRegister">
          <div class="mb-4">
            <label class="block mb-1 font-bold text-gray-900 text-base">Nom complet</label>
            <input v-model="name" type="text" class="w-full px-3 py-2 border rounded text-gray-900 text-base bg-gray-100 focus:bg-white focus:border-green-600" required />
          </div>
          <div class="mb-4">
            <label class="block mb-1 font-bold text-gray-900 text-base">Adresse e-mail</label>
            <input v-model="email" type="email" class="w-full px-3 py-2 border rounded text-gray-900 text-base bg-gray-100 focus:bg-white focus:border-green-600" required />
          </div>
          <div class="mb-4">
            <label class="block mb-1 font-bold text-gray-900 text-base">Mot de passe</label>
            <input v-model="password" type="password" class="w-full px-3 py-2 border rounded text-gray-900 text-base bg-gray-100 focus:bg-white focus:border-green-600" required />
          </div>
          <div class="mb-4">
            <label class="block mb-1 font-bold text-gray-900 text-base">Confirmer le mot de passe</label>
            <input v-model="password_confirmation" type="password" class="w-full px-3 py-2 border rounded text-gray-900 text-base bg-gray-100 focus:bg-white focus:border-green-600" required />
          </div>
          <button type="submit" :disabled="loading" class="w-full py-2 mt-2 font-bold text-white bg-green-600 rounded hover:bg-green-700 text-lg shadow disabled:opacity-50">
            {{ loading ? 'Création en cours...' : 'Créer un compte' }}
          </button>
          <div v-if="error" class="mt-4 text-red-600 text-center font-bold text-base">{{ error }}</div>
        </form>
        <div class="my-6 flex items-center justify-center">
          <div class="border-t w-1/4"></div>
          <span class="mx-2 text-gray-400">ou</span>
          <div class="border-t w-1/4"></div>
        </div>
        <button 
          @click="handleGoogleLogin" 
          :disabled="loading"
          class="w-full flex items-center justify-center gap-2 py-2 border rounded hover:bg-gray-50 mb-4 text-gray-900 font-bold text-base bg-white shadow disabled:opacity-50"
        >
          <img src="https://www.svgrepo.com/show/475656/google-color.svg" alt="Google" class="w-5 h-5" />
          <span>{{ loading ? 'Connexion...' : 'S\'inscrire avec Google' }}</span>
        </button>
        <div class="text-center text-sm text-gray-900 font-semibold">
          Vous avez déjà un compte ?
          <router-link to="/login" class="text-green-700 hover:underline font-bold">Se connecter</router-link>
        </div>
      </div>
    </div>
    <!-- Partie droite : illustration -->
    <div class="hidden md:flex flex-1 bg-cover bg-center" style="background-image: url('/src/assets/images/gazon2.jpeg');">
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
const successMessage = ref('');
const loading = ref(false);
const userStore = useUserStore();
const router = useRouter();

const handleRegister = async () => {
  error.value = '';
  successMessage.value = '';
  loading.value = true;
  
  if (password.value !== password_confirmation.value) {
    error.value = 'Les mots de passe ne correspondent pas.';
    loading.value = false;
    return;
  }
  
  try {
    const response = await userStore.register({ 
      name: name.value, 
      email: email.value, 
      password: password.value, 
      password_confirmation: password_confirmation.value 
    });
    
    // Si l'inscription réussit mais nécessite une vérification d'email
    if (response && response.message) {
      successMessage.value = response.message;
      // Rediriger vers la page de vérification d'email
      router.push('/verify-email');
    } else {
      router.push('/');
    }
  } catch (e) {
    if (e.response?.data?.errors) {
      // Gérer les erreurs de validation
      const errors = e.response.data.errors;
      error.value = Object.values(errors).flat().join(', ');
    } else {
      error.value = e.response?.data?.message || "Échec de l'inscription.";
    }
  } finally {
    loading.value = false;
  }
};

const handleGoogleLogin = async () => {
  error.value = '';
  successMessage.value = '';
  loading.value = true;
  
  try {
    // Rediriger vers l'endpoint Google OAuth
    window.location.href = 'http://localhost:8000/api/auth/google';
  } catch (e) {
    error.value = 'Erreur lors de la connexion avec Google.';
    loading.value = false;
  }
};
</script> 