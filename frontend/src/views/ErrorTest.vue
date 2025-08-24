<template>
  <div class="min-h-screen bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900 p-8">
    <div class="max-w-4xl mx-auto">
      <h1 class="text-4xl font-bold text-white mb-8 text-center">
        Test des Pages d'Erreur
      </h1>
      
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Test 404 -->
        <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/20">
          <h3 class="text-xl font-bold text-white mb-4">Erreur 404</h3>
          <p class="text-gray-300 mb-4">Page introuvable</p>
          <router-link 
            to="/error/404" 
            class="inline-block px-4 py-2 bg-orange-500 text-white rounded-lg hover:bg-orange-600 transition-colors"
          >
            Tester 404
          </router-link>
        </div>

        <!-- Test 500 -->
        <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/20">
          <h3 class="text-xl font-bold text-white mb-4">Erreur 500</h3>
          <p class="text-gray-300 mb-4">Erreur serveur</p>
          <router-link 
            to="/error/500" 
            class="inline-block px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition-colors"
          >
            Tester 500
          </router-link>
        </div>

        <!-- Test 403 -->
        <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/20">
          <h3 class="text-xl font-bold text-white mb-4">Erreur 403</h3>
          <p class="text-gray-300 mb-4">Accès interdit</p>
          <router-link 
            to="/error/403" 
            class="inline-block px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition-colors"
          >
            Tester 403
          </router-link>
        </div>

        <!-- Test 401 -->
        <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/20">
          <h3 class="text-xl font-bold text-white mb-4">Erreur 401</h3>
          <p class="text-gray-300 mb-4">Accès non autorisé</p>
          <router-link 
            to="/error/401" 
            class="inline-block px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors"
          >
            Tester 401
          </router-link>
        </div>

        <!-- Test Network -->
        <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/20">
          <h3 class="text-xl font-bold text-white mb-4">Erreur Réseau</h3>
          <p class="text-gray-300 mb-4">Problème de connexion</p>
          <router-link 
            to="/error/network" 
            class="inline-block px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors"
          >
            Tester Réseau
          </router-link>
        </div>

        <!-- Test Générique -->
        <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/20">
          <h3 class="text-xl font-bold text-white mb-4">Erreur Générique</h3>
          <p class="text-gray-300 mb-4">Erreur inconnue</p>
          <router-link 
            to="/error?code=TEST_ERROR&message=Ceci est un test d'erreur générique" 
            class="inline-block px-4 py-2 bg-purple-500 text-white rounded-lg hover:bg-purple-600 transition-colors"
          >
            Tester Générique
          </router-link>
        </div>
      </div>

      <!-- Test des notifications -->
      <div class="mt-12 bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/20">
        <h3 class="text-xl font-bold text-white mb-4">Test des Notifications</h3>
        <div class="flex flex-wrap gap-4">
          <button 
            @click="showErrorNotification" 
            class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition-colors"
          >
            Notification d'erreur
          </button>
          <button 
            @click="showSuccessNotification" 
            class="px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition-colors"
          >
            Notification de succès
          </button>
        </div>
      </div>

      <!-- Retour à l'accueil -->
      <div class="mt-8 text-center">
        <router-link 
          to="/" 
          class="inline-block px-6 py-3 bg-gradient-to-r from-orange-500 to-red-500 text-white rounded-full font-semibold hover:from-orange-600 hover:to-red-600 transition-all duration-300"
        >
          Retour à l'accueil
        </router-link>
      </div>
    </div>
  </div>
</template>

<script setup>
import errorHandler from '@/utils/errorHandler';

const showErrorNotification = () => {
  errorHandler.showErrorNotification('Ceci est un test de notification d\'erreur !');
};

const showSuccessNotification = () => {
  errorHandler.showSuccessNotification('Ceci est un test de notification de succès !');
};
</script>

<style scoped>
.backdrop-blur-sm {
  backdrop-filter: blur(8px);
}
</style>

