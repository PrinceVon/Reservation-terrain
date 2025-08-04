<template>
  <div class="min-h-screen bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900">
    <!-- Background animé -->
    <div class="absolute inset-0">
      <div class="absolute inset-0 bg-gradient-to-r from-orange-500/10 to-red-500/10"></div>
      <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?auto=format&fit=crop&w=1200&q=80')] bg-cover bg-center opacity-10"></div>
      <div class="absolute inset-0 bg-black/20"></div>
    </div>

    <!-- Contenu principal -->
    <div class="relative z-10 py-20 px-4">
      <div class="max-w-6xl mx-auto">
        <!-- En-tête spectaculaire -->
        <div class="text-center mb-16 animate-fade-in-up">
          <h1 class="text-5xl md:text-6xl font-black text-white mb-6 drop-shadow-2xl">
            Avis sur <span class="bg-gradient-to-r from-orange-300 to-red-300 bg-clip-text text-transparent">l'Application</span>
          </h1>
          <p class="text-xl text-gray-300 max-w-2xl mx-auto leading-relaxed">
            Partagez votre expérience avec notre application de réservation de terrains
          </p>
        </div>

        <!-- Statistiques avec design moderne -->
        <div class="bg-white/10 backdrop-blur-md rounded-2xl p-8 border border-white/20 shadow-2xl mb-12 animate-fade-in-up">
          <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="text-center">
              <div class="text-4xl font-bold text-orange-400 mb-2">{{ stats.total }}</div>
              <div class="text-gray-300 text-lg">Avis totaux</div>
            </div>
            <div class="text-center">
              <div class="text-4xl font-bold text-orange-400 mb-2">{{ (stats.average_rating || 0).toFixed(1) }}</div>
              <div class="text-gray-300 text-lg">Note moyenne</div>
            </div>
            <div class="text-center">
              <div class="flex justify-center items-center space-x-1 mb-2">
                <div v-for="star in 5" :key="star" class="text-2xl">
                  <span v-if="star <= Math.round(stats.average_rating || 0)" class="text-yellow-400">★</span>
                  <span v-else class="text-gray-500">★</span>
                </div>
              </div>
              <div class="text-gray-300 text-lg">Note globale</div>
            </div>
          </div>
        </div>

        <!-- Formulaire d'avis avec design moderne -->
        <div v-if="!hasUserReviewed && user" class="bg-white/10 backdrop-blur-md rounded-2xl p-8 border border-white/20 shadow-2xl mb-12 animate-fade-in-up">
          <h2 class="text-2xl font-bold text-white mb-6">Laisser un avis</h2>
          <form @submit.prevent="submitReview" class="space-y-6">
            <div>
              <label class="block text-lg font-semibold text-white mb-4">Note</label>
              <div class="flex space-x-3">
                <button
                  v-for="star in 5"
                  :key="star"
                  type="button"
                  @click="setRating(star)"
                  @mouseenter="hoverRating = star"
                  @mouseleave="hoverRating = 0"
                  class="text-4xl transition-all duration-300 transform hover:scale-110"
                  :style="{
                    color: (hoverRating >= star || newReview.rating >= star) ? '#fbbf24' : '#6b7280',
                    'text-shadow': (hoverRating >= star || newReview.rating >= star) ? '0 0 10px rgba(251, 191, 36, 0.5)' : 'none'
                  }"
                >
                  ★
                </button>
              </div>
              <p class="text-gray-400 mt-2">Cliquez sur les étoiles pour noter</p>
            </div>

            <div>
              <label class="block text-lg font-semibold text-white mb-4">Commentaire (optionnel)</label>
              <textarea
                v-model="newReview.comment"
                rows="4"
                class="w-full px-4 py-3 bg-white/20 border border-white/30 rounded-xl text-white placeholder-gray-300 focus:bg-white/30 focus:border-orange-500 focus:outline-none transition-all duration-300"
                placeholder="Partagez votre expérience avec l'application..."
                maxlength="1000"
              ></textarea>
              <p class="text-gray-400 mt-2">{{ newReview.comment.length }}/1000 caractères</p>
            </div>

            <div class="flex justify-end">
              <button
                type="submit"
                :disabled="!newReview.rating || isSubmitting"
                class="px-8 py-3 bg-gradient-to-r from-orange-500 to-red-500 text-white rounded-xl font-semibold hover:from-orange-600 hover:to-red-600 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-300 transform hover:scale-105"
              >
                {{ isSubmitting ? 'Envoi...' : 'Publier l\'avis' }}
              </button>
            </div>
          </form>
        </div>

        <!-- Message si l'utilisateur a déjà laissé un avis récemment -->
        <div v-if="hasUserReviewed && user" class="bg-gradient-to-r from-orange-500/20 to-red-500/20 border border-orange-500/30 rounded-2xl p-6 mb-12 animate-fade-in-up">
          <div class="flex items-center">
            <div class="flex-shrink-0">
              <svg class="h-6 w-6 text-orange-400" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
              </svg>
            </div>
            <div class="ml-4">
              <p class="text-white font-medium">
                Vous avez déjà laissé un avis récemment. Vous pourrez en laisser un autre dans 30 jours.
              </p>
            </div>
          </div>
        </div>

        <!-- Liste des avis avec design moderne -->
        <div class="bg-white/10 backdrop-blur-md rounded-2xl p-8 border border-white/20 shadow-2xl animate-fade-in-up">
          <h2 class="text-2xl font-bold text-white mb-8">Tous les avis</h2>
          
          <div v-if="loading" class="text-center py-12">
            <div class="inline-block animate-spin rounded-full h-12 w-12 border-b-2 border-orange-500 mb-4"></div>
            <p class="text-gray-300 text-lg">Chargement des avis...</p>
          </div>

          <div v-else-if="reviews.length === 0" class="text-center py-12">
            <div class="text-gray-400 text-6xl mb-4">⭐</div>
            <h3 class="text-xl font-bold text-white mb-2">Aucun avis pour le moment</h3>
            <p class="text-gray-400">Soyez le premier à partager votre expérience !</p>
          </div>

          <div v-else class="space-y-6">
            <div
              v-for="review in reviews"
              :key="review.id"
              class="bg-white/10 backdrop-blur-md rounded-xl p-6 border border-white/10 hover:bg-white/20 transition-all duration-300"
            >
              <div class="flex items-start justify-between">
                <div class="flex items-center space-x-4">
                  <div class="w-12 h-12 bg-gradient-to-r from-orange-500 to-red-500 rounded-full flex items-center justify-center">
                    <span class="text-white font-bold text-lg">
                      {{ review.user?.name?.charAt(0).toUpperCase() || 'U' }}
                    </span>
                  </div>
                  <div>
                    <h3 class="font-bold text-white text-lg">{{ review.user?.name || 'Utilisateur' }}</h3>
                    <p class="text-gray-400">{{ formatDate(review.created_at) }}</p>
                  </div>
                </div>
                <div class="flex items-center space-x-1">
                  <span v-for="star in 5" :key="star" class="text-xl">
                    <span v-if="star <= review.rating" class="text-yellow-400">★</span>
                    <span v-else class="text-gray-500">★</span>
                  </span>
                </div>
              </div>

              <div v-if="review.comment" class="mt-4">
                <p class="text-gray-300 leading-relaxed italic">"{{ review.comment }}"</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useToast } from 'vue-toastification'
import { useUserStore } from '@/store/user'
import api from '@/plugins/axios'

const toast = useToast()
const userStore = useUserStore()

const reviews = ref([])
const stats = ref({
  total: 0,
  average_rating: 0,
  rating_distribution: {}
})
const loading = ref(false)
const isSubmitting = ref(false)
const hasUserReviewed = ref(false)

const user = computed(() => userStore.user)

const newReview = ref({
  rating: 0,
  comment: ''
})

const hoverRating = ref(0)

const setRating = (rating) => {
  newReview.value.rating = rating
  console.log('Rating updated to:', rating)
}

const loadData = async () => {
  loading.value = true
  try {
    const [reviewsResponse, statsResponse] = await Promise.all([
      api.get('/app-reviews'),
      api.get('/app-reviews/stats')
    ])
    
    reviews.value = reviewsResponse.data.data || reviewsResponse.data
    stats.value = statsResponse.data.data || statsResponse.data
    
    // Vérifier si l'utilisateur a déjà laissé un avis récemment (dans les 30 derniers jours)
    if (user.value) {
      const thirtyDaysAgo = new Date()
      thirtyDaysAgo.setDate(thirtyDaysAgo.getDate() - 30)
      
      hasUserReviewed.value = reviews.value.some(review => 
        review.user_id === user.value.id && 
        new Date(review.created_at) >= thirtyDaysAgo
      )
    }
  } catch (error) {
    console.error('Erreur lors du chargement des données:', error)
    toast.error('Erreur lors du chargement des données')
  } finally {
    loading.value = false
  }
}

const submitReview = async () => {
  if (!newReview.value.rating) {
    toast.error('Veuillez sélectionner une note')
    return
  }

  isSubmitting.value = true
  try {
    await api.post('/app-reviews', newReview.value)
    toast.success('Avis soumis avec succès ! Il sera visible après approbation.')
    
    // Réinitialiser le formulaire
    newReview.value = { rating: 0, comment: '' }
    hasUserReviewed.value = true
    
    // Recharger les données
    await loadData()
  } catch (error) {
    console.error('Erreur lors de la soumission:', error)
    if (error.response?.data?.message) {
      toast.error(error.response.data.message)
    } else {
      toast.error('Erreur lors de la soumission de l\'avis')
    }
  } finally {
    isSubmitting.value = false
  }
}

const formatDate = (dateString) => {
  if (!dateString) return 'Date inconnue'
  const date = new Date(dateString)
  return date.toLocaleDateString('fr-FR', {
    year: 'numeric',
    month: 'long',
    day: 'numeric'
  })
}

onMounted(() => {
  loadData()
})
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

/* Classes d'animation */
.animate-fade-in-up {
  animation: fadeInUp 0.4s ease-out forwards;
}

/* Glassmorphism */
.backdrop-blur-md {
  backdrop-filter: blur(12px);
  -webkit-backdrop-filter: blur(12px);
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

/* Transitions optimisées */
.transition-all {
  transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
}

/* Hover effects */
.hover\:scale-105:hover {
  transform: scale(1.05);
}

.hover\:scale-110:hover {
  transform: scale(1.1);
}

/* Background effects */
.bg-white\/10 {
  background-color: rgba(255, 255, 255, 0.1);
}

.bg-white\/20 {
  background-color: rgba(255, 255, 255, 0.2);
}

/* Animations pour les étoiles */
.text-yellow-400 {
  animation: starGlow 2s ease-in-out infinite alternate;
}

@keyframes starGlow {
  from {
    text-shadow: 0 0 5px rgba(251, 191, 36, 0.5);
  }
  to {
    text-shadow: 0 0 15px rgba(251, 191, 36, 0.8);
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
</style>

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

/* Classes d'animation */
.animate-fade-in-up {
  animation: fadeInUp 0.4s ease-out forwards;
}

/* Glassmorphism */
.backdrop-blur-md {
  backdrop-filter: blur(12px);
  -webkit-backdrop-filter: blur(12px);
}

/* Gradients personnalisés */
.bg-gradient-to-r.from-orange-500.to-red-500 {
  background: linear-gradient(135deg, #f97316 0%, #ef4444 100%);
}

.bg-gradient-to-r.from-orange-400.to-red-400 {
  background: linear-gradient(135deg, #fb923c 0%, #f87171 100%);
}

.bg-gradient-to-r.from-orange-500\/20.to-red-500\/20 {
  background: linear-gradient(135deg, rgba(249, 115, 22, 0.2) 0%, rgba(239, 68, 68, 0.2) 100%);
}

/* Ombres personnalisées */
.shadow-2xl {
  box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
}

/* Transitions fluides */
.transition-all {
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.transition-colors {
  transition: color 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.transition-transform {
  transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.transition-opacity {
  transition: opacity 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

/* Effets de texte */
.bg-clip-text {
  -webkit-background-clip: text;
  background-clip: text;
}

.drop-shadow-2xl {
  filter: drop-shadow(0 25px 25px rgba(0, 0, 0, 0.15));
}

/* Responsive design */
@media (max-width: 768px) {
  .text-5xl {
    font-size: 3rem;
  }
  
  .text-6xl {
    font-size: 3.5rem;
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

.hover\:scale-110:hover {
  transform: scale(1.1);
}

.hover\:from-orange-600:hover {
  background: linear-gradient(135deg, #ea580c 0%, #dc2626 100%);
}

.hover\:to-red-600:hover {
  background: linear-gradient(135deg, #ea580c 0%, #dc2626 100%);
}

/* Z-index management */
.z-10 {
  z-index: 10;
}

.z-50 {
  z-index: 50;
}

/* Background effects */
.bg-white\/10 {
  background-color: rgba(255, 255, 255, 0.1);
}

.bg-white\/20 {
  background-color: rgba(255, 255, 255, 0.2);
}

.bg-black\/20 {
  background-color: rgba(0, 0, 0, 0.2);
}

.bg-black\/90 {
  background-color: rgba(0, 0, 0, 0.9);
}

/* Border effects */
.border-white\/20 {
  border-color: rgba(255, 255, 255, 0.2);
}

.border-white\/10 {
  border-color: rgba(255, 255, 255, 0.1);
}

.border-orange-500\/30 {
  border-color: rgba(249, 115, 22, 0.3);
}

/* Focus states pour l'accessibilité */
button:focus,
a:focus {
  outline: 2px solid #f97316;
  outline-offset: 2px;
}

/* Optimisations de performance */
* {
  will-change: auto;
}

.hover\:bg-white\/20:hover {
  background-color: rgba(255, 255, 255, 0.2);
}

/* Animations d'entrée pour les sections */
.animate-fade-in-up:nth-child(1) { animation-delay: 0.1s; }
.animate-fade-in-up:nth-child(2) { animation-delay: 0.2s; }
.animate-fade-in-up:nth-child(3) { animation-delay: 0.3s; }

/* Animations pour les étoiles */
.text-yellow-400 {
  animation: starGlow 2s ease-in-out infinite alternate;
}

@keyframes starGlow {
  from {
    text-shadow: 0 0 5px rgba(251, 191, 36, 0.5);
  }
  to {
    text-shadow: 0 0 15px rgba(251, 191, 36, 0.8);
  }
}

/* Effets de survol pour les cartes d'avis */
.hover\:bg-white\/20:hover {
  background-color: rgba(255, 255, 255, 0.2);
}

/* Responsive pour les grilles */
@media (max-width: 640px) {
  .grid-cols-1 {
    grid-template-columns: repeat(1, minmax(0, 1fr));
  }
  
  .md\:grid-cols-3 {
    grid-template-columns: repeat(1, minmax(0, 1fr));
  }
}

/* Effets de parallaxe subtils */
.relative {
  transform: translateZ(0);
}

/* Optimisations pour les images */
img {
  image-rendering: -webkit-optimize-contrast;
  image-rendering: crisp-edges;
}

/* Effets de focus améliorés */
.focus\:outline-none:focus {
  outline: none;
}

.focus\:ring-2:focus {
  box-shadow: 0 0 0 2px rgba(249, 115, 22, 0.5);
}

/* Animations de chargement */
@keyframes pulse {
  0%, 100% {
    opacity: 1;
  }
  50% {
    opacity: 0.5;
  }
}

.animate-pulse {
  animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}

/* Effets de texte améliorés */
.text-shadow {
  text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

/* Transitions pour les étoiles interactives */
button[type="button"] {
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

button[type="button"]:hover {
  transform: scale(1.1);
}

/* Effets de glassmorphism avancés */
.backdrop-blur-md {
  backdrop-filter: blur(12px);
  -webkit-backdrop-filter: blur(12px);
}

/* Gradients pour les badges et boutons */
.bg-gradient-to-r.from-orange-500.to-red-500 {
  background: linear-gradient(135deg, #f97316 0%, #ef4444 100%);
}

/* Effets de survol pour les formulaires */
textarea:focus {
  box-shadow: 0 0 0 3px rgba(249, 115, 22, 0.1);
}

/* Animations pour les messages d'état */
@keyframes slideInUp {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.animate-slide-in-up {
  animation: slideInUp 0.5s ease-out forwards;
}

/* Responsive design pour les étoiles */
@media (max-width: 480px) {
  .text-4xl {
    font-size: 2rem;
  }
  
  .space-x-3 > * + * {
    margin-left: 0.5rem;
  }
}

/* Effets de profondeur */
.depth-shadow {
  box-shadow: 
    0 10px 25px rgba(0, 0, 0, 0.1),
    0 4px 10px rgba(0, 0, 0, 0.05);
}

/* Transitions pour les éléments interactifs */
.interactive {
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.interactive:hover {
  transform: translateY(-2px);
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
}
</style> 