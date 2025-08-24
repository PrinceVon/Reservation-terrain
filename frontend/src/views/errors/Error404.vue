<template>
  <div class="min-h-screen bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900 flex items-center justify-center px-4">
    <div class="text-center max-w-2xl mx-auto">
      <!-- Animation d'erreur -->
      <div class="mb-8">
        <div class="relative">
          <!-- Ballon de football animé -->
          <div class="w-32 h-32 mx-auto mb-6 relative">
            <div class="absolute inset-0 bg-gradient-to-br from-orange-400 to-red-500 rounded-full animate-bounce"></div>
            <div class="absolute inset-2 bg-white rounded-full flex items-center justify-center">
              <div class="text-6xl">⚽</div>
            </div>
            <!-- Effet de rebond -->
            <div class="absolute -bottom-2 left-1/2 transform -translate-x-1/2 w-16 h-4 bg-orange-500/30 rounded-full animate-pulse"></div>
          </div>
          
          <!-- Icône 404 stylisée -->
          <div class="text-8xl md:text-9xl font-black text-white/20 absolute top-0 left-1/2 transform -translate-x-1/2 -z-10">
            404
          </div>
        </div>
      </div>

      <!-- Message d'erreur -->
      <h1 class="text-4xl md:text-6xl font-black text-white mb-6">
        <span class="bg-gradient-to-r from-orange-300 to-red-300 bg-clip-text text-transparent">
          Oups !
        </span>
      </h1>
      
      <h2 class="text-2xl md:text-3xl font-bold text-gray-300 mb-4">
        Page introuvable
      </h2>
      
      <p class="text-lg text-gray-400 mb-8 leading-relaxed">
        Il semble que le terrain que vous recherchez n'existe pas ou a été déplacé. 
        Ne vous inquiétez pas, nous avons d'autres terrains exceptionnels à vous proposer !
      </p>

      <!-- Actions -->
      <div class="flex flex-col sm:flex-row gap-4 justify-center mb-12">
        <router-link 
          to="/" 
          class="group relative px-8 py-4 bg-gradient-to-r from-orange-500 to-red-500 text-white font-bold rounded-full text-lg shadow-2xl hover:shadow-orange-500/25 transition-all duration-300 transform hover:scale-105"
        >
          <span class="relative z-10">Retour à l'accueil</span>
          <div class="absolute inset-0 bg-gradient-to-r from-orange-600 to-red-600 rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
        </router-link>
        
        <router-link 
          to="/terrains" 
          class="px-8 py-4 border-2 border-white/30 text-white font-semibold rounded-full text-lg hover:bg-white/10 transition-all duration-300 backdrop-blur-sm"
        >
          Voir nos terrains
        </router-link>
      </div>

      <!-- Suggestions -->
      <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/20">
        <h3 class="text-xl font-bold text-white mb-4">Que faire maintenant ?</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
          <div class="text-center p-4 rounded-xl bg-white/5">
            <div class="text-2xl mb-2">🔍</div>
            <p class="text-gray-300">Vérifiez l'URL dans votre navigateur</p>
          </div>
          <div class="text-center p-4 rounded-xl bg-white/5">
            <div class="text-2xl mb-2">🏟️</div>
            <p class="text-gray-300">Découvrez nos terrains disponibles</p>
          </div>
          <div class="text-center p-4 rounded-xl bg-white/5">
            <div class="text-2xl mb-2">📞</div>
            <p class="text-gray-300">Contactez-nous si besoin d'aide</p>
          </div>
        </div>
      </div>

      <!-- Statistiques amusantes -->
      <div class="mt-8 text-center">
        <p class="text-gray-500 text-sm">
          <span class="text-orange-400 font-semibold">Fun fact :</span> 
          Cette erreur 404 est plus rare qu'un but de 30 mètres ! ⚽
        </p>
      </div>
    </div>

    <!-- Particules d'arrière-plan -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
      <div class="absolute top-1/4 left-1/4 w-2 h-2 bg-orange-400 rounded-full animate-ping"></div>
      <div class="absolute top-3/4 right-1/4 w-1 h-1 bg-red-400 rounded-full animate-pulse"></div>
      <div class="absolute top-1/2 left-1/2 w-3 h-3 bg-purple-400 rounded-full animate-bounce"></div>
    </div>
  </div>
</template>

<script setup>
import { onMounted } from 'vue';

onMounted(() => {
  // Ajouter une classe au body pour le style d'erreur
  document.body.classList.add('error-page');
  
  return () => {
    document.body.classList.remove('error-page');
  };
});
</script>

<style scoped>
/* Animations personnalisées */
@keyframes float {
  0%, 100% { transform: translateY(0px); }
  50% { transform: translateY(-10px); }
}

@keyframes bounce {
  0%, 20%, 53%, 80%, 100% {
    transform: translate3d(0,0,0);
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

.animate-bounce {
  animation: bounce 2s infinite;
}

.animate-ping {
  animation: ping 1s cubic-bezier(0, 0, 0.2, 1) infinite;
}

@keyframes ping {
  75%, 100% {
    transform: scale(2);
    opacity: 0;
  }
}

/* Effets de glassmorphism */
.backdrop-blur-sm {
  backdrop-filter: blur(8px);
}

/* Gradients personnalisés */
.bg-gradient-to-r.from-orange-500.to-red-500 {
  background: linear-gradient(135deg, #f97316 0%, #ef4444 100%);
}

.bg-gradient-to-r.from-orange-400.to-red-400 {
  background: linear-gradient(135deg, #fb923c 0%, #f87171 100%);
}

/* Responsive design */
@media (max-width: 768px) {
  .text-8xl {
    font-size: 6rem;
  }
  
  .text-9xl {
    font-size: 7rem;
  }
}

/* Effets de hover avancés */
.group:hover .group-hover\:scale-105 {
  transform: scale(1.05);
}

.group:hover .group-hover\:opacity-100 {
  opacity: 1;
}

/* Transitions fluides */
.transition-all {
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

/* Effets de texte */
.bg-clip-text {
  -webkit-background-clip: text;
  background-clip: text;
}

/* Ombres personnalisées */
.shadow-2xl {
  box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
}

.hover\:shadow-orange-500\/25:hover {
  box-shadow: 0 25px 50px -12px rgba(249, 115, 22, 0.25);
}
</style>

