<template>
  <div class="min-h-screen bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900 flex items-center justify-center px-4">
    <div class="text-center max-w-2xl mx-auto">
      <!-- Animation d'erreur -->
      <div class="mb-8">
        <div class="relative">
          <div class="w-32 h-32 mx-auto mb-6 relative">
            <div class="absolute inset-0 bg-gradient-to-br from-purple-500 to-pink-600 rounded-full animate-pulse"></div>
            <div class="absolute inset-2 bg-white rounded-full flex items-center justify-center">
              <div class="text-6xl">❓</div>
            </div>
          </div>
          <div class="text-8xl md:text-9xl font-black text-white/20 absolute top-0 left-1/2 transform -translate-x-1/2 -z-10">
            ERR
          </div>
        </div>
      </div>

      <h1 class="text-4xl md:text-6xl font-black text-white mb-6">
        <span class="bg-gradient-to-r from-purple-400 to-pink-400 bg-clip-text text-transparent">
          Une erreur s'est produite
        </span>
      </h1>
      
      <p class="text-lg text-gray-400 mb-8 leading-relaxed">
        {{ errorMessage || "Une erreur inattendue s'est produite. Veuillez réessayer ou contacter notre support." }}
      </p>

      <div class="flex flex-col sm:flex-row gap-4 justify-center mb-12">
        <button 
          @click="goBack" 
          class="px-8 py-4 bg-gradient-to-r from-purple-500 to-pink-500 text-white font-bold rounded-full text-lg shadow-2xl hover:shadow-purple-500/25 transition-all duration-300 transform hover:scale-105"
        >
          Retour en arrière
        </button>
        
        <router-link 
          to="/" 
          class="px-8 py-4 border-2 border-white/30 text-white font-semibold rounded-full text-lg hover:bg-white/10 transition-all duration-300"
        >
          Accueil
        </router-link>
      </div>

      <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/20">
        <h3 class="text-xl font-bold text-white mb-4">Code d'erreur</h3>
        <div class="bg-black/20 rounded-lg p-4 mb-4">
          <code class="text-purple-400 font-mono text-sm">{{ errorCode || 'ERREUR_INCONNUE' }}</code>
        </div>
        <p class="text-gray-300 text-sm">
          Si ce problème persiste, veuillez noter ce code et contacter notre support.
        </p>
      </div>

      <div class="mt-8 text-center">
        <p class="text-gray-500 text-sm">
          Besoin d'aide ? 
          <a href="mailto:support@fivecitysports.com" class="text-purple-400 hover:text-purple-300">
            Contactez notre support
          </a>
        </p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue';
import { useRoute, useRouter } from 'vue-router';

const route = useRoute();
const router = useRouter();

const errorCode = computed(() => route.params.code || route.query.code);
const errorMessage = computed(() => route.params.message || route.query.message);

const goBack = () => {
  if (window.history.length > 1) {
    router.go(-1);
  } else {
    router.push('/');
  }
};
</script>

<style scoped>
.animate-pulse {
  animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}

@keyframes pulse {
  0%, 100% { opacity: 1; }
  50% { opacity: 0.5; }
}

.backdrop-blur-sm {
  backdrop-filter: blur(8px);
}

.bg-clip-text {
  -webkit-background-clip: text;
  background-clip: text;
}
</style>

