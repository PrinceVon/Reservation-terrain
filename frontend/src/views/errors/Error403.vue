<template>
  <div class="min-h-screen bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900 flex items-center justify-center px-4">
    <div class="text-center max-w-2xl mx-auto">
      <!-- Animation d'erreur -->
      <div class="mb-8">
        <div class="relative">
          <div class="w-32 h-32 mx-auto mb-6 relative">
            <div class="absolute inset-0 bg-gradient-to-br from-yellow-500 to-orange-600 rounded-full animate-pulse"></div>
            <div class="absolute inset-2 bg-white rounded-full flex items-center justify-center">
              <div class="text-6xl">🚫</div>
            </div>
          </div>
          <div class="text-8xl md:text-9xl font-black text-white/20 absolute top-0 left-1/2 transform -translate-x-1/2 -z-10">
            403
          </div>
        </div>
      </div>

      <h1 class="text-4xl md:text-6xl font-black text-white mb-6">
        <span class="bg-gradient-to-r from-yellow-400 to-orange-400 bg-clip-text text-transparent">
          Accès interdit
        </span>
      </h1>
      
      <p class="text-lg text-gray-400 mb-8 leading-relaxed">
        Vous n'avez pas les permissions nécessaires pour accéder à cette page. 
        Veuillez vous connecter avec un compte approprié ou contacter l'administrateur.
      </p>

      <div class="flex flex-col sm:flex-row gap-4 justify-center mb-12">
        <router-link 
          to="/login" 
          class="px-8 py-4 bg-gradient-to-r from-yellow-500 to-orange-500 text-white font-bold rounded-full text-lg shadow-2xl hover:shadow-yellow-500/25 transition-all duration-300 transform hover:scale-105"
        >
          Se connecter
        </router-link>
        
        <router-link 
          to="/" 
          class="px-8 py-4 border-2 border-white/30 text-white font-semibold rounded-full text-lg hover:bg-white/10 transition-all duration-300"
        >
          Retour à l'accueil
        </router-link>
      </div>

      <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/20">
        <h3 class="text-xl font-bold text-white mb-4">Besoin d'aide ?</h3>
        <div class="flex justify-center space-x-4 text-sm">
          <a href="mailto:support@fivecitysports.com" class="text-yellow-400 hover:text-yellow-300">
            📧 Support
          </a>
          <span class="text-gray-600">|</span>
          <a href="tel:+22890123456" class="text-yellow-400 hover:text-yellow-300">
            📞 Contact
          </a>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
// Pas de logique spéciale nécessaire pour cette page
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

