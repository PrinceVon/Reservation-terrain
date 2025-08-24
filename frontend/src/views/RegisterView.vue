<template>
  <div class="min-h-screen flex bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900 overflow-hidden">
    <!-- Background animé avec parallax -->
    <div class="absolute inset-0">
      <div class="absolute inset-0 bg-gradient-to-r from-orange-500/20 to-red-500/20"></div>
      <div class="absolute inset-0 bg-cover bg-center opacity-30 animate-pulse" :style="{ backgroundImage: `url(${imgGazon})` }"></div>
      <div class="absolute inset-0 bg-black/50"></div>
      <!-- Particules flottantes -->
      <div class="absolute inset-0 overflow-hidden">
        <div class="absolute top-32 left-16 w-2 h-2 bg-orange-400 rounded-full animate-bounce" style="animation-delay: 0s;"></div>
        <div class="absolute top-48 right-24 w-1 h-1 bg-red-400 rounded-full animate-bounce" style="animation-delay: 1s;"></div>
        <div class="absolute bottom-40 left-1/4 w-1.5 h-1.5 bg-yellow-400 rounded-full animate-bounce" style="animation-delay: 2s;"></div>
        <div class="absolute top-1/3 right-1/3 w-1 h-1 bg-orange-300 rounded-full animate-bounce" style="animation-delay: 3s;"></div>
      </div>
    </div>

    <!-- Partie gauche : formulaire moderne -->
    <div class="relative z-10 flex-1 flex flex-col justify-center items-center px-8 py-12">
      <div class="w-full max-w-md">
        <!-- Logo et titre -->
        <div class="text-center mb-8 animate-fade-in-up">
          <div class="flex items-center justify-center mb-6">
            <img src="/src/assets/images/Five_city_logo-modified_2.png" alt="Five City Sports" class="w-16 h-16 mr-4 animate-float" />
            <span class="text-3xl font-black bg-gradient-to-r from-orange-400 to-red-400 bg-clip-text text-transparent">
              FIVE CITY SPORTS
            </span>
          </div>
          <h1 class="text-4xl font-black text-white mb-4 drop-shadow-2xl">
            Rejoignez <span class="bg-gradient-to-r from-orange-400 to-red-400 bg-clip-text text-transparent">l'aventure</span>
          </h1>
          <p class="text-xl text-gray-300 font-light leading-relaxed">
            Créez votre compte et accédez à l'excellence sportive
          </p>
        </div>

        <!-- Message de succès -->
        <div v-if="successMessage" class="mb-6 p-4 bg-green-500/20 border border-green-500/30 rounded-xl text-green-300 text-center font-medium animate-fade-in-up">
          {{ successMessage }}
        </div>

        <!-- Formulaire moderne -->
        <div class="bg-white/10 backdrop-blur-md rounded-2xl p-8 border border-white/20 shadow-2xl animate-fade-in-up" style="animation-delay: 0.2s;">
          <form @submit.prevent="handleRegister" class="space-y-6">
            <div>
              <label class="block mb-2 text-white font-semibold text-lg">Nom complet</label>
              <div class="relative">
                <input 
                  v-model="name" 
                  type="text" 
                  class="w-full px-4 py-3 bg-white/20 border border-white/30 rounded-xl text-white placeholder-gray-300 focus:bg-white/30 focus:border-orange-500 focus:outline-none transition-all duration-300" 
                  placeholder="Votre nom complet"
                  required 
                />
                <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                  <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                  </svg>
                </div>
              </div>
            </div>

            <div>
              <label class="block mb-2 text-white font-semibold text-lg">Adresse e-mail</label>
              <div class="relative">
                <input 
                  v-model="email" 
                  type="email" 
                  class="w-full px-4 py-3 bg-white/20 border border-white/30 rounded-xl text-white placeholder-gray-300 focus:bg-white/30 focus:border-orange-500 focus:outline-none transition-all duration-300" 
                  placeholder="votre@email.com"
                  required 
                />
                <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                  <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                  </svg>
                </div>
              </div>
            </div>

            <div>
              <label class="block mb-2 text-white font-semibold text-lg">Mot de passe</label>
              <div class="relative">
                <input 
                  v-model="password" 
                  :type="showPassword ? 'text' : 'password'" 
                  class="w-full px-4 py-3 pr-12 bg-white/20 border border-white/30 rounded-xl text-white placeholder-gray-300 focus:bg-white/30 focus:border-orange-500 focus:outline-none transition-all duration-300" 
                  placeholder="••••••••"
                  required 
                />
                <button 
                  type="button"
                  @click="showPassword = !showPassword"
                  class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-orange-400 transition-colors duration-300"
                >
                  <svg v-if="showPassword" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21" />
                  </svg>
                  <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                  </svg>
                </button>
              </div>
            </div>

            <div>
              <label class="block mb-2 text-white font-semibold text-lg">Confirmer le mot de passe</label>
              <div class="relative">
                <input 
                  v-model="password_confirmation" 
                  :type="showPasswordConfirmation ? 'text' : 'password'" 
                  class="w-full px-4 py-3 pr-12 bg-white/20 border border-white/30 rounded-xl text-white placeholder-gray-300 focus:bg-white/30 focus:border-orange-500 focus:outline-none transition-all duration-300" 
                  placeholder="••••••••"
                  required 
                />
                <button 
                  type="button"
                  @click="showPasswordConfirmation = !showPasswordConfirmation"
                  class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-orange-400 transition-colors duration-300"
                >
                  <svg v-if="showPasswordConfirmation" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21" />
                  </svg>
                  <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                  </svg>
                </button>
              </div>
          </div>

            <button 
              type="submit" 
              :disabled="loading" 
              class="w-full py-4 bg-gradient-to-r from-orange-500 to-red-500 text-white font-bold rounded-xl text-lg shadow-lg hover:from-orange-600 hover:to-red-600 transition-all duration-300 transform hover:scale-105 disabled:opacity-50 disabled:transform-none"
            >
              <span v-if="loading" class="flex items-center justify-center">
                <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Création en cours...
              </span>
              <span v-else>Créer mon compte</span>
            </button>

            <div v-if="error" class="mt-4 p-4 bg-red-500/20 border border-red-500/30 rounded-xl text-red-300 text-center font-medium">
              {{ error }}
          </div>
          </form>

          <!-- Séparateur -->
          <div class="my-8 flex items-center">
            <div class="flex-1 border-t border-white/20"></div>
            <span class="px-4 text-white/60 font-medium">ou</span>
            <div class="flex-1 border-t border-white/20"></div>
          </div>

          <!-- Google OAuth -->
          <button 
            @click="handleGoogleLogin" 
            :disabled="loading"
            class="w-full flex items-center justify-center gap-3 py-4 bg-white/10 border border-white/30 rounded-xl text-white font-semibold hover:bg-white/20 transition-all duration-300 disabled:opacity-50"
          >
            <img src="https://www.svgrepo.com/show/475656/google-color.svg" alt="Google" class="w-6 h-6" />
            <span>{{ loading ? 'Connexion...' : 'S\'inscrire avec Google' }}</span>
          </button>

          <!-- Lien de connexion -->
          <div class="text-center mt-8 text-white/80">
            <span class="font-medium">Vous avez déjà un compte ?</span>
            <router-link to="/login" class="text-orange-400 hover:text-orange-300 font-bold ml-1 transition-colors duration-300">
              Se connecter
            </router-link>
          </div>
        </div>
      </div>
    </div>

    <!-- Partie droite : illustration spectaculaire -->
    <div class="hidden lg:flex flex-1 relative overflow-hidden">
      <div class="absolute inset-0 bg-gradient-to-br from-orange-500/30 to-red-500/30"></div>
      <div
    class="absolute inset-0 bg-cover bg-center opacity-40"
    :style="{ backgroundImage: `url(${img888})` }"
  ></div>      
  <div class="absolute inset-0 bg-black/30"></div>
      
      <!-- Contenu de la partie droite -->
      <div class="relative z-10 flex flex-col justify-center items-center text-center text-white p-12">
        <div class="max-w-md animate-fade-in-up" style="animation-delay: 0.4s;">
          <h2 class="text-5xl font-black mb-6 drop-shadow-2xl">
            Commencez votre <span class="bg-gradient-to-r from-orange-400 to-red-400 bg-clip-text text-transparent">voyage</span>
          </h2>
          <p class="text-xl text-gray-200 leading-relaxed mb-8">
            Rejoignez notre communauté de passionnés et découvrez les meilleurs terrains de sport de la région
          </p>
          
          <!-- Avantages animés -->
          <div class="space-y-6 mt-12">
            <div class="flex items-center space-x-4 animate-fade-in-up" style="animation-delay: 0.6s;">
              <div class="w-12 h-12 bg-orange-500 rounded-full flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
              </div>
              <div class="text-left">
                <div class="text-lg font-bold text-orange-400">Réservation instantanée</div>
                <div class="text-sm text-gray-300">Réservez vos terrains en quelques clics</div>
              </div>
            </div>
            
            <div class="flex items-center space-x-4 animate-fade-in-up" style="animation-delay: 0.8s;">
              <div class="w-12 h-12 bg-orange-500 rounded-full flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
              </div>
              <div class="text-left">
                <div class="text-lg font-bold text-orange-400">Disponibilité 24/7</div>
                <div class="text-sm text-gray-300">Accès à tout moment, jour et nuit</div>
              </div>
            </div>
            
            <div class="flex items-center space-x-4 animate-fade-in-up" style="animation-delay: 1s;">
              <div class="w-12 h-12 bg-orange-500 rounded-full flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                </svg>
              </div>
              <div class="text-left">
                <div class="text-lg font-bold text-orange-400">Terrains premium</div>
                <div class="text-sm text-gray-300">Qualité garantie pour votre plaisir</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import { useUserStore } from '@/store/user';
import { useRouter } from 'vue-router';
import img888 from '@/assets/images/888.jpg';
import imgGazon from '@/assets/images/gazon.jpeg';


const name = ref('');
const email = ref('');
const password = ref('');
const password_confirmation = ref('');
const showPassword = ref(false);
const showPasswordConfirmation = ref(false);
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