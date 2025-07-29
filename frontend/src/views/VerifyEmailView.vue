<template>
  <div class="min-h-screen flex bg-gray-50">
    <div class="flex-1 flex flex-col justify-center items-center bg-white px-8 py-12 shadow-lg rounded-lg">
      <div class="w-full max-w-md text-center">
        <div class="flex items-center justify-center mb-8">
          <span class="w-8 h-8 bg-green-600 rounded mr-2 flex items-center justify-center">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
            </svg>
          </span>
          <span class="text-2xl font-bold text-green-700">FIVE CITY SPORTS</span>
        </div>
        
        <div v-if="!emailVerified" class="mb-8">
          <h1 class="text-3xl font-bold mb-4 text-green-800">Vérifiez votre email</h1>
          <p class="text-gray-600 mb-6">
            Nous avons envoyé un lien de vérification à votre adresse email.
            Veuillez cliquer sur le lien pour activer votre compte.
          </p>
          
          <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
            <p class="text-blue-800 font-semibold mb-2">Email envoyé à :</p>
            <p class="text-blue-600">{{ userEmail }}</p>
          </div>
          
          <div class="space-y-4">
            <button 
              @click="resendVerificationEmail" 
              :disabled="resending"
              class="w-full py-2 px-4 bg-blue-600 text-white rounded hover:bg-blue-700 disabled:opacity-50 font-semibold"
            >
              {{ resending ? 'Envoi en cours...' : 'Renvoyer l\'email' }}
            </button>
            
            <button 
              @click="checkVerificationStatus" 
              :disabled="checking"
              class="w-full py-2 px-4 bg-green-600 text-white rounded hover:bg-green-700 disabled:opacity-50 font-semibold"
            >
              {{ checking ? 'Vérification...' : 'J\'ai vérifié mon email' }}
            </button>
          </div>
          
          <div v-if="message" class="mt-4 p-3 rounded" :class="messageType === 'success' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'">
            {{ message }}
          </div>
        </div>
        
        <div v-else class="mb-8">
          <div class="text-green-600 mb-4">
            <svg class="w-16 h-16 mx-auto" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          </div>
          <h1 class="text-3xl font-bold mb-4 text-green-800">Email vérifié !</h1>
          <p class="text-gray-600 mb-6">
            Votre adresse email a été vérifiée avec succès. Votre compte est maintenant actif.
          </p>
          <button 
            @click="goToHome" 
            class="w-full py-2 px-4 bg-green-600 text-white rounded hover:bg-green-700 font-semibold"
          >
            Aller à l'accueil
          </button>
        </div>
        
        <div class="text-center text-sm text-gray-600">
          <p>Vous avez des problèmes ?</p>
          <router-link to="/login" class="text-green-700 hover:underline font-semibold">
            Retour à la connexion
          </router-link>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import { useUserStore } from '@/store/user';
import api from '@/plugins/axios';

const router = useRouter();
const userStore = useUserStore();

const emailVerified = ref(false);
const userEmail = ref('');
const message = ref('');
const messageType = ref('success');
const resending = ref(false);
const checking = ref(false);

onMounted(async () => {
  // Vérifier si l'utilisateur est connecté
  if (!userStore.user) {
    router.push('/login');
    return;
  }
  
  // Vérifier le statut de vérification d'email
  await checkVerificationStatus();
});

const checkVerificationStatus = async () => {
  checking.value = true;
  message.value = '';
  
  try {
    const response = await api.get('/email/verify');
    emailVerified.value = response.data.verified;
    userEmail.value = response.data.email;
    
    if (emailVerified.value) {
      message.value = 'Votre email a été vérifié avec succès !';
      messageType.value = 'success';
    }
  } catch (error) {
    console.error('Erreur lors de la vérification:', error);
    message.value = 'Erreur lors de la vérification du statut.';
    messageType.value = 'error';
  } finally {
    checking.value = false;
  }
};

const resendVerificationEmail = async () => {
  resending.value = true;
  message.value = '';
  
  try {
    await api.post('/email/verification-notification');
    message.value = 'Email de vérification renvoyé avec succès !';
    messageType.value = 'success';
  } catch (error) {
    console.error('Erreur lors de l\'envoi:', error);
    message.value = error.response?.data?.message || 'Erreur lors de l\'envoi de l\'email.';
    messageType.value = 'error';
  } finally {
    resending.value = false;
  }
};

const goToHome = () => {
  router.push('/');
};
</script> 