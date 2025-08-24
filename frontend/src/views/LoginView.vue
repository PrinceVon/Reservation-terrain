<template>
  <div class="min-h-screen flex bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900 overflow-hidden">
    <!-- Background animé avec parallax -->
    <div class="absolute inset-0">
      <div class="absolute inset-0 bg-gradient-to-r from-orange-500/20 to-red-500/20"></div>
      <div class="absolute inset-0 bg-cover bg-center opacity-30 animate-pulse" :style="{ backgroundImage: `url(${imgTete})` }"></div>
      <div class="absolute inset-0 bg-black/50"></div>
      <!-- Particules flottantes -->
      <div class="absolute inset-0 overflow-hidden">
        <div class="absolute top-20 left-20 w-2 h-2 bg-orange-400 rounded-full animate-bounce" style="animation-delay: 0s;"></div>
        <div class="absolute top-40 right-32 w-1 h-1 bg-red-400 rounded-full animate-bounce" style="animation-delay: 1s;"></div>
        <div class="absolute bottom-32 left-1/3 w-1.5 h-1.5 bg-yellow-400 rounded-full animate-bounce" style="animation-delay: 2s;"></div>
        <div class="absolute top-1/2 right-1/4 w-1 h-1 bg-orange-300 rounded-full animate-bounce" style="animation-delay: 3s;"></div>
      </div>
    </div>

    <!-- Partie gauche : formulaire moderne -->
    <div class="relative z-10 flex-1 flex flex-col justify-center items-center px-8 py-12">
      <div class="w-full max-w-md">
        <!-- Logo et titre -->
        <div class="text-center mb-8 animate-fade-in-up">
          <div class="flex items-center justify-center mb-6">
            <img src="/src/assets/images/Five_city_logo-modified_2.png" alt="Five City Sports" class="w-16 h-16 mr-4 animate-float" />
            <span class="text-3xl font-black bg-gradient-to-r from-orange-300 to-red-300 bg-clip-text text-transparent">
              FIVE CITY SPORTS
            </span>
          </div>
          <h1 class="text-4xl font-black text-white mb-4 drop-shadow-2xl">
            Bienvenue <span class="bg-gradient-to-r from-orange-300 to-red-300 bg-clip-text text-transparent">à bord</span>
          </h1>
          <p class="text-xl text-gray-300 font-light leading-relaxed">
            Connectez-vous pour accéder à l'excellence sportive
          </p>
        </div>

        <!-- Formulaire moderne -->
        <div class="bg-white/10 backdrop-blur-md rounded-2xl p-8 border border-white/20 shadow-2xl animate-fade-in-up" style="animation-delay: 0.2s;">
          <form @submit.prevent="handleLogin" class="space-y-6">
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

            <div class="flex items-center justify-between">
              <label class="flex items-center text-white font-medium">
                <input type="checkbox" v-model="remember" class="mr-2 w-4 h-4 text-orange-500 bg-white/20 border-white/30 rounded focus:ring-orange-500" />
              Se souvenir de moi
            </label>
              <router-link to="/forgot" class="text-orange-400 hover:text-orange-300 font-medium transition-colors duration-300">
                Mot de passe oublié ?
              </router-link>
            </div>

            <button 
              type="submit" 
              :disabled="loading" 
              class="w-full py-4 bg-gradient-to-r from-orange-500 to-red-500 text-white font-bold rounded-xl text-lg shadow-lg hover:from-orange-600 hover:to-red-600 transition-all duration-300 transform hover:scale-105 disabled:opacity-50 disabled:transform-none disabled:cursor-not-allowed"
            >
              <span v-if="loading" class="flex items-center justify-center">
                <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Connexion en cours...
              </span>
              <span v-else>Se connecter</span>
            </button>

            <div v-if="error" class="mt-4 p-4 bg-red-500/20 border border-red-500/30 rounded-xl text-red-300 text-center font-medium">
              {{ error }}
            </div>
            
            <!-- Affichage du motif de désactivation -->
            <div v-if="deactivationInfo" class="mt-4 p-6 bg-yellow-500/20 border-2 border-yellow-500/40 rounded-xl text-yellow-800 shadow-lg">
              <div class="text-center">
                <div class="flex items-center justify-center mb-3">
                  <svg class="w-8 h-8 mr-3 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z" />
                  </svg>
                  <span class="font-bold text-xl text-yellow-700">Compte désactivé</span>
                </div>
                <div class="bg-white/30 rounded-lg p-4 mb-3">
                  <p class="text-base font-medium mb-2">{{ deactivationInfo.reason }}</p>
                  <p class="text-sm opacity-80">Désactivé le {{ formatDate(deactivationInfo.deactivated_at) }}</p>
                </div>
                <button 
                  @click="resetForm" 
                  class="px-6 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition-colors font-medium"
                >
                  Compris
                </button>
              </div>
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
            <span>{{ loading ? 'Connexion...' : 'Continuer avec Google' }}</span>
          </button>

          <!-- Lien d'inscription -->
          <div class="text-center mt-8 text-white/80">
            <span class="font-medium">Pas encore de compte ?</span>
            <router-link to="/register" class="text-orange-400 hover:text-orange-300 font-bold ml-1 transition-colors duration-300">
              Créer un compte
            </router-link>
        </div>
        </div>
      </div>
    </div>

    <!-- Partie droite : illustration spectaculaire -->
    <div class="hidden lg:flex flex-1 relative overflow-hidden">
      <div class="absolute inset-0 bg-gradient-to-br from-orange-500/30 to-red-500/30"></div>
      <div class="absolute inset-0 bg-cover bg-center opacity-40" :style="{ backgroundImage: `url(${imgAvif})` }"></div>
      <div class="absolute inset-0 bg-black/30"></div>
      
      <!-- Contenu de la partie droite -->
      <div class="relative z-10 flex flex-col justify-center items-center text-center text-white p-12">
        <div class="max-w-md animate-fade-in-up" style="animation-delay: 0.4s;">
          <h2 class="text-5xl font-black mb-6 drop-shadow-2xl">
            L'<span class="bg-gradient-to-r from-orange-300 to-red-300 bg-clip-text text-transparent">excellence</span> 
            sportive
          </h2>
          <p class="text-xl text-gray-200 leading-relaxed mb-8">
            Rejoignez la communauté des passionnés de sport et accédez aux meilleurs terrains de la région
          </p>
          
          <!-- Statistiques animées -->
          <div class="grid grid-cols-3 gap-6 mt-12">
            <div class="text-center animate-fade-in-up" style="animation-delay: 0.6s;">
              <div class="text-3xl font-bold text-orange-400 mb-2">3+</div>
              <div class="text-sm text-gray-300">Terrains Premium</div>
            </div>
            <div class="text-center animate-fade-in-up" style="animation-delay: 0.8s;">
              <div class="text-3xl font-bold text-orange-400 mb-2">500+</div>
              <div class="text-sm text-gray-300">Joueurs Satisfaits</div>
            </div>
            <div class="text-center animate-fade-in-up" style="animation-delay: 1s;">
              <div class="text-3xl font-bold text-orange-400 mb-2">24/7</div>
              <div class="text-sm text-gray-300">Réservation</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useUserStore } from '@/store/user';
import { useRouter, useRoute } from 'vue-router';
import imgTete from '@/assets/images/0603889249631-web-tete.jpg';
import imgAvif from '@/assets/images/photo-1638868699118-73af322e79c9.avif';


const email = ref('');
const password = ref('');
const showPassword = ref(false);
const remember = ref(false);
const error = ref('');
const deactivationInfo = ref(null);
const loading = ref(false);
const userStore = useUserStore();
const router = useRouter();
const route = useRoute();

// Suppression de toute la logique de redirection automatique
onMounted(async () => {
  // Rien ici pour l'instant
});

const handleLogin = async () => {
  error.value = '';
  deactivationInfo.value = null;
  loading.value = true;
  
  try {
    await userStore.login(email.value, password.value);
    // Si on arrive ici, la connexion a réussi
    router.push('/');
  } catch (e) {
    console.log('Erreur de connexion:', e);
    
    // Vérifier si c'est une erreur de désactivation
    if (e.response?.status === 403 && e.response?.data?.deactivation_reason) {
      // Compte désactivé
      deactivationInfo.value = {
        reason: e.response.data.deactivation_reason,
        deactivated_at: e.response.data.deactivated_at
      };
      error.value = 'Votre compte est désactivé.';
      // IMPORTANT: Ne pas rediriger !
      return;
    }
    
    // Autres types d'erreurs
    if (e.response?.data?.errors) {
      const errors = e.response.data.errors;
      error.value = Object.values(errors).flat().join(', ');
    } else {
      error.value = e.response?.data?.message || 'Échec de la connexion.';
    }
  } finally {
    loading.value = false;
  }
};

const handleGoogleLogin = async () => {
  error.value = '';
  loading.value = true;
  
  try {
    // Rediriger vers l'endpoint Google OAuth
    window.location.href = 'http://localhost:8000/api/auth/google';
  } catch (e) {
    error.value = 'Erreur lors de la connexion avec Google.';
    loading.value = false;
  }
};

const formatDate = (timestamp) => {
  if (!timestamp) return '';
  const date = new Date(timestamp);
  const options = { year: 'numeric', month: 'numeric', day: 'numeric', hour: 'numeric', minute: 'numeric' };
  return date.toLocaleDateString('fr-FR', options);
};

const resetForm = () => {
  deactivationInfo.value = null;
  error.value = '';
  email.value = '';
  password.value = '';
};

onMounted(() => {
  // Initialisation vide pour l'instant
});
</script> 

<style scoped>
/* Animations personnalisées */
@keyframes fadeInUp {
  from {
    opacity: 0;
    transform: translateY(30px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

@keyframes float {
  0%, 100% { transform: translateY(0px); }
  50% { transform: translateY(-10px); }
}

@keyframes pulse {
  0%, 100% { opacity: 1; }
  50% { opacity: 0.5; }
}

/* Classes d'animation */
.animate-fade-in-up {
  animation: fadeInUp 0.4s ease-out forwards;
}

.animate-float {
  animation: float 6s ease-in-out infinite;
}

.animate-pulse {
  animation: pulse 4s ease-in-out infinite;
}

/* Glassmorphism */
.backdrop-blur-md {
  backdrop-filter: blur(12px);
}

/* Gradients personnalisés */
.bg-gradient-to-r.from-orange-500.to-red-500 {
  background: linear-gradient(135deg, #f97316 0%, #ef4444 100%);
}

.bg-gradient-to-r.from-orange-400.to-red-400 {
  background: linear-gradient(135deg, #fb923c 0%, #f87171 100%);
}

/* Ombres personnalisées */
.shadow-2xl {
  box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
}

.drop-shadow-2xl {
  filter: drop-shadow(0 25px 25px rgba(0, 0, 0, 0.15));
}

/* Transitions fluides */
.transition-all {
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.transition-colors {
  transition: color 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

/* Effets de texte */
.bg-clip-text {
  -webkit-background-clip: text;
  background-clip: text;
}

/* Responsive design */
@media (max-width: 1024px) {
  .hidden.lg\:flex {
    display: none;
  }
}

/* Focus states pour l'accessibilité */
input:focus {
  outline: 2px solid #f97316;
  outline-offset: 2px;
}

/* Particules animées */
.animate-bounce {
  animation: bounce 2s infinite;
}

@keyframes bounce {
  0%, 20%, 53%, 80%, 100% {
    transform: translate3d(0, 0, 0);
  }
  40%, 43% {
    transform: translate3d(0, -30px, 0);
  }
  70% {
    transform: translate3d(0, -15px, 0);
  }
  90% {
    transform: translate3d(0, -4px, 0);
  }
}

/* Loading spinner */
.animate-spin {
  animation: spin 1s linear infinite;
}

@keyframes spin {
  from {
    transform: rotate(0deg);
  }
  to {
    transform: rotate(360deg);
  }
}

/* Hover effects */
.hover\:scale-105:hover {
  transform: scale(1.05);
}

.hover\:from-orange-600:hover {
  background: linear-gradient(135deg, #ea580c 0%, #dc2626 100%);
}

.hover\:to-red-600:hover {
  background: linear-gradient(135deg, #ea580c 0%, #dc2626 100%);
}

/* Opacity transitions */
.transition-opacity {
  transition: opacity 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

/* Z-index management */
.z-10 {
  z-index: 10;
}

/* Overflow hidden */
.overflow-hidden {
  overflow: hidden;
}

/* Background effects */
.bg-white\/10 {
  background-color: rgba(255, 255, 255, 0.1);
}

.bg-white\/20 {
  background-color: rgba(255, 255, 255, 0.2);
}

.bg-white\/30 {
  background-color: rgba(255, 255, 255, 0.3);
}

/* Border effects */
.border-white\/20 {
  border-color: rgba(255, 255, 255, 0.2);
}

.border-white\/30 {
  border-color: rgba(255, 255, 255, 0.3);
}

/* Text colors */
.text-white\/60 {
  color: rgba(255, 255, 255, 0.6);
}

.text-white\/80 {
  color: rgba(255, 255, 255, 0.8);
}

/* Placeholder colors */
.placeholder-gray-300::placeholder {
  color: rgba(209, 213, 219, 1);
}

/* Focus ring */
.focus\:ring-orange-500:focus {
  box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.5);
}

/* Disabled states */
.disabled\:opacity-50:disabled {
  opacity: 0.5;
}

.disabled\:transform-none:disabled {
  transform: none;
}
</style> 