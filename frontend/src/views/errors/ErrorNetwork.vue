<template>
  <div class="min-h-screen bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900 flex items-center justify-center px-4">
    <div class="text-center max-w-2xl mx-auto">
      <!-- Animation d'erreur -->
      <div class="mb-8">
        <div class="relative">
          <div class="w-32 h-32 mx-auto mb-6 relative">
            <div class="absolute inset-0 bg-gradient-to-br from-gray-500 to-slate-600 rounded-full animate-pulse"></div>
            <div class="absolute inset-2 bg-white rounded-full flex items-center justify-center">
              <div class="text-6xl">📡</div>
            </div>
          </div>
          <div class="text-8xl md:text-9xl font-black text-white/20 absolute top-0 left-1/2 transform -translate-x-1/2 -z-10">
            NET
          </div>
        </div>
      </div>

      <h1 class="text-4xl md:text-6xl font-black text-white mb-6">
        <span class="bg-gradient-to-r from-gray-400 to-slate-400 bg-clip-text text-transparent">
          Problème de connexion
        </span>
      </h1>
      
      <p class="text-lg text-gray-400 mb-8 leading-relaxed">
        Impossible de se connecter au serveur. Vérifiez votre connexion internet 
        et réessayez dans quelques instants.
      </p>

      <div class="flex flex-col sm:flex-row gap-4 justify-center mb-12">
        <button 
          @click="retryConnection" 
          class="px-8 py-4 bg-gradient-to-r from-gray-500 to-slate-500 text-white font-bold rounded-full text-lg shadow-2xl hover:shadow-gray-500/25 transition-all duration-300 transform hover:scale-105"
        >
          Réessayer
        </button>
        
        <router-link 
          to="/" 
          class="px-8 py-4 border-2 border-white/30 text-white font-semibold rounded-full text-lg hover:bg-white/10 transition-all duration-300"
        >
          Retour à l'accueil
        </router-link>
      </div>

      <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/20">
        <h3 class="text-xl font-bold text-white mb-4">Vérifications à effectuer</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
          <div class="text-left p-4 rounded-xl bg-white/5">
            <div class="text-2xl mb-2">🌐</div>
            <p class="text-gray-300">Connexion internet</p>
            <p class="text-gray-500 text-xs mt-1">Vérifiez votre connexion</p>
          </div>
          <div class="text-left p-4 rounded-xl bg-white/5">
            <div class="text-2xl mb-2">🔄</div>
            <p class="text-gray-300">Actualiser la page</p>
            <p class="text-gray-500 text-xs mt-1">Appuyez sur F5</p>
          </div>
        </div>
      </div>

      <div class="mt-8 text-center">
        <p class="text-gray-500 text-sm">
          Si le problème persiste, contactez notre support technique
        </p>
      </div>
    </div>
  </div>
</template>

<script setup>
const retryConnection = () => {
  window.location.reload();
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

