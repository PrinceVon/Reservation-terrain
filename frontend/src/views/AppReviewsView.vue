<template>
  <div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-4xl mx-auto px-4">
      <!-- En-tête -->
      <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Avis sur l'Application</h1>
        <p class="text-gray-600">Partagez votre expérience avec notre application de réservation de terrains</p>
      </div>

      <!-- Statistiques -->
      <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
          <div class="text-center">
            <div class="text-3xl font-bold text-blue-600">{{ stats.total }}</div>
            <div class="text-gray-600">Avis totaux</div>
          </div>
          <div class="text-center">
            <div class="text-3xl font-bold text-green-600">{{ (stats.average_rating || 0).toFixed(1) }}</div>
            <div class="text-gray-600">Note moyenne</div>
          </div>
          <div class="text-center">
            <div class="flex justify-center items-center space-x-1">
              <div v-for="star in 5" :key="star" class="text-2xl">
                <span v-if="star <= Math.round(stats.average_rating || 0)" class="text-yellow-400">★</span>
                <span v-else class="text-gray-300">★</span>
              </div>
            </div>
            <div class="text-gray-600">Note globale</div>
          </div>
        </div>
      </div>

      <!-- Formulaire d'avis (si l'utilisateur n'a pas encore laissé d'avis) -->
      <div v-if="!hasUserReviewed && user" class="bg-white rounded-lg shadow-md p-6 mb-8">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">Laisser un avis</h2>
        <form @submit.prevent="submitReview" class="space-y-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Note</label>
            <div class="flex space-x-2">
              <button
                v-for="star in 5"
                :key="star"
                type="button"
                @click="setRating(star)"
                @mouseenter="hoverRating = star"
                @mouseleave="hoverRating = 0"
                class="text-3xl transition-colors cursor-pointer"
                :style="{
                  color: (hoverRating >= star || newReview.rating >= star) ? '#fbbf24' : '#9ca3af',
                  'font-size': '2rem',
                  'line-height': '1'
                }"
                :title="`Star ${star}, Rating: ${newReview.rating}, Hover: ${hoverRating}`"
              >
                ★
              </button>
            </div>
            <p class="text-sm text-gray-500 mt-1">Cliquez sur les étoiles pour noter</p>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Commentaire (optionnel)</label>
            <textarea
              v-model="newReview.comment"
              rows="4"
              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
              placeholder="Partagez votre expérience avec l'application..."
              maxlength="1000"
            ></textarea>
            <p class="text-sm text-gray-500 mt-1">{{ newReview.comment.length }}/1000 caractères</p>
          </div>

          <div class="flex justify-end">
            <button
              type="submit"
              :disabled="!newReview.rating || isSubmitting"
              class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed"
            >
              {{ isSubmitting ? 'Envoi...' : 'Publier l\'avis' }}
            </button>
          </div>
        </form>
      </div>

      <!-- Message si l'utilisateur a déjà laissé un avis récemment -->
      <div v-if="hasUserReviewed && user" class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-8">
        <div class="flex items-center">
          <div class="flex-shrink-0">
            <svg class="h-5 w-5 text-blue-400" viewBox="0 0 20 20" fill="currentColor">
              <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
            </svg>
          </div>
          <div class="ml-3">
            <p class="text-sm text-blue-700">
              Vous avez déjà laissé un avis récemment. Vous pourrez en laisser un autre dans 30 jours.
            </p>
          </div>
        </div>
      </div>

      <!-- Liste des avis -->
      <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">Tous les avis</h2>
        
        <div v-if="loading" class="text-center py-8">
          <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600 mx-auto"></div>
          <p class="text-gray-600 mt-2">Chargement des avis...</p>
        </div>

        <div v-else-if="reviews.length === 0" class="text-center py-8">
          <p class="text-gray-600">Aucun avis pour le moment.</p>
        </div>

        <div v-else class="space-y-6">
          <div
            v-for="review in reviews"
            :key="review.id"
            class="border-b border-gray-200 pb-6 last:border-b-0"
          >
            <div class="flex items-start justify-between">
              <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center">
                  <span class="text-white font-semibold">
                    {{ review.user?.name?.charAt(0).toUpperCase() || 'U' }}
                  </span>
                </div>
                <div>
                  <h3 class="font-semibold text-gray-900">{{ review.user?.name || 'Utilisateur' }}</h3>
                  <p class="text-sm text-gray-500">{{ formatDate(review.created_at) }}</p>
                </div>
              </div>
              <div class="flex items-center space-x-1">
                <span v-for="star in 5" :key="star" class="text-lg">
                  <span v-if="star <= review.rating" class="text-yellow-400">★</span>
                  <span v-else class="text-gray-300">★</span>
                </span>
              </div>
            </div>

            <div v-if="review.comment" class="mt-3">
              <p class="text-gray-700">{{ review.comment }}</p>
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