<template>
  <div class="w-full p-8">
    <h1 class="text-2xl font-bold mb-6 text-green-700">Gestion des Avis sur l'Application</h1>
    
    <!-- Statistiques -->
    <div v-if="stats" class="bg-white rounded-lg shadow-md p-6 mb-6">
      <h2 class="text-xl font-semibold text-gray-900 mb-4">Aperçu des avis</h2>
      <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="text-center">
          <div class="text-3xl font-bold text-blue-600">{{ stats.total }}</div>
          <div class="text-gray-600">Avis totaux</div>
        </div>
        <div class="text-center">
          <div class="text-3xl font-bold text-green-600">{{ stats.average_rating ? stats.average_rating.toFixed(1) : '0.0' }}</div>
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
        <div class="text-center">
          <div class="text-3xl font-bold text-purple-600">{{ stats.rating_distribution[5] || 0 }}</div>
          <div class="text-gray-600">5 étoiles</div>
        </div>
      </div>
    </div>

    <!-- Filtres -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
      <h2 class="text-lg font-semibold text-gray-900 mb-4">Filtres</h2>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Statut</label>
          <select v-model="filters.status" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option value="">Tous les statuts</option>
            <option value="en attente">En attente</option>
            <option value="approuvé">Approuvé</option>
            <option value="rejeté">Rejeté</option>
          </select>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Note</label>
          <select v-model="filters.rating" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option value="">Toutes les notes</option>
            <option value="5">5 étoiles</option>
            <option value="4">4 étoiles</option>
            <option value="3">3 étoiles</option>
            <option value="2">2 étoiles</option>
            <option value="1">1 étoile</option>
          </select>
        </div>
      </div>
    </div>

    <!-- Liste des avis -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
      <div class="px-6 py-4 border-b border-gray-200">
        <h2 class="text-lg font-semibold text-gray-900">Avis sur l'application ({{ filteredReviews.length }})</h2>
      </div>
      
      <div v-if="loading" class="text-center py-8">
        <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600 mx-auto"></div>
        <p class="text-gray-600 mt-2">Chargement des avis...</p>
      </div>

      <div v-else-if="filteredReviews.length === 0" class="text-center py-8">
        <p class="text-gray-600">Aucun avis trouvé.</p>
      </div>

      <div v-else class="divide-y divide-gray-200">
        <div
          v-for="review in filteredReviews"
          :key="review.id"
          class="p-6 hover:bg-gray-50"
        >
          <div class="flex items-start justify-between">
            <div class="flex-1">
                              <div class="flex items-center space-x-3 mb-3">
                  <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center">
                    <span class="text-white font-semibold">
                      {{ review.user?.name?.charAt(0).toUpperCase() || 'U' }}
                    </span>
                  </div>
                  <div>
                    <h3 class="font-semibold text-gray-900">{{ review.user?.name || 'Utilisateur' }}</h3>
                    <p class="text-sm text-gray-500">{{ formatDate(review.created_at) }}</p>
                  </div>
                <div class="flex items-center space-x-1">
                  <span v-for="star in 5" :key="star" class="text-lg">
                    <span v-if="star <= review.rating" class="text-yellow-400">★</span>
                    <span v-else class="text-gray-300">★</span>
                  </span>
                </div>
              </div>
              
              <div v-if="review.comment" class="bg-gray-50 p-3 rounded">
                <p class="text-gray-700">{{ review.comment }}</p>
              </div>
            </div>
            
            <div class="ml-4 flex flex-col space-y-2">
              <!-- Statut -->
              <span 
                :class="{
                  'px-2 py-1 text-xs font-semibold rounded': true,
                  'bg-yellow-100 text-yellow-800': review.status === 'en attente',
                  'bg-green-100 text-green-800': review.status === 'approuvé',
                  'bg-red-100 text-red-800': review.status === 'rejeté'
                }"
              >
                {{ review.status }}
              </span>
              
              <!-- Actions -->
              <div v-if="review.status === 'en attente'" class="flex space-x-2">
                <button
                  @click="approveReview(review.id)"
                  :disabled="isProcessing"
                  class="px-3 py-1 bg-green-600 text-white text-sm rounded hover:bg-green-700 disabled:opacity-50"
                >
                  Approuver
                </button>
                <button
                  @click="rejectReview(review.id)"
                  :disabled="isProcessing"
                  class="px-3 py-1 bg-red-600 text-white text-sm rounded hover:bg-red-700 disabled:opacity-50"
                >
                  Rejeter
                </button>
              </div>
              
              <button
                @click="openDeleteModal(review)"
                :disabled="isProcessing"
                class="px-3 py-1 bg-gray-600 text-white text-sm rounded hover:bg-gray-700 disabled:opacity-50"
              >
                Supprimer
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal de confirmation de suppression -->
  <div v-if="showDeleteModal" class="fixed inset-0 z-70 flex items-center justify-center bg-transparent backdrop-blur-sm" @click.self="showDeleteModal = false">
    <div class="bg-white rounded-lg p-6 max-w-md w-full mx-4">
      <div class="flex items-center mb-4">
        <div class="flex-shrink-0">
          <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z" />
          </svg>
        </div>
        <div class="ml-3">
          <h3 class="text-lg font-medium text-gray-900">Confirmer la suppression</h3>
        </div>
      </div>
      
      <div class="mb-6">
        <p class="text-sm text-gray-500">
          Êtes-vous sûr de vouloir supprimer cet avis ? Cette action est irréversible.
        </p>
        <div v-if="reviewToDelete" class="mt-3 p-3 bg-gray-50 rounded">
          <p class="text-sm font-medium text-gray-900">{{ reviewToDelete.user?.name || 'Utilisateur' }}</p>
          <p class="text-sm text-gray-600">{{ reviewToDelete.comment || 'Aucun commentaire' }}</p>
        </div>
      </div>
      
      <div class="flex justify-end space-x-3">
        <button
          @click="closeDeleteModal"
          :disabled="isProcessing"
          class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 border border-gray-300 rounded-md hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 disabled:opacity-50"
        >
          Annuler
        </button>
        <button
          @click="confirmDelete"
          :disabled="isProcessing"
          class="px-4 py-2 text-sm font-medium text-white bg-red-600 border border-transparent rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 disabled:opacity-50"
        >
          {{ isProcessing ? 'Suppression...' : 'Supprimer' }}
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue'
import { useToast } from 'vue-toastification'
import api from '@/plugins/axios'

const toast = useToast()

// Réactive data
const reviews = ref([])
const stats = ref(null)
const loading = ref(true)
const isProcessing = ref(false)
const showDeleteModal = ref(false)
const reviewToDelete = ref(null)

const filters = ref({
  status: '',
  rating: ''
})

// Computed
const filteredReviews = computed(() => {
  let filtered = [...reviews.value]
  
  if (filters.value.status) {
    filtered = filtered.filter(review => review.status === filters.value.status)
  }
  
  if (filters.value.rating) {
    filtered = filtered.filter(review => review.rating === parseInt(filters.value.rating))
  }
  
  return filtered.sort((a, b) => new Date(b.created_at) - new Date(a.created_at))
})

// Methods
const loadReviews = async () => {
  try {
    loading.value = true
    const [reviewsResponse, statsResponse] = await Promise.all([
      api.get('/app-reviews'),
      api.get('/app-reviews/stats')
    ])
    
    reviews.value = reviewsResponse.data.data || reviewsResponse.data
    stats.value = statsResponse.data.data || statsResponse.data
  } catch (error) {
    console.error('Erreur lors du chargement des avis:', error)
    toast.error('Erreur lors du chargement des avis')
  } finally {
    loading.value = false
  }
}

const approveReview = async (reviewId) => {
  try {
    isProcessing.value = true
    await api.patch(`/app-reviews/${reviewId}`, { status: 'approuvé' })
    toast.success('Avis approuvé avec succès')
    await loadReviews()
  } catch (error) {
    console.error('Erreur lors de l\'approbation:', error)
    toast.error('Erreur lors de l\'approbation de l\'avis')
  } finally {
    isProcessing.value = false
  }
}

const rejectReview = async (reviewId) => {
  try {
    isProcessing.value = true
    await api.patch(`/app-reviews/${reviewId}`, { status: 'rejeté' })
    toast.success('Avis rejeté avec succès')
    await loadReviews()
  } catch (error) {
    console.error('Erreur lors du rejet:', error)
    toast.error('Erreur lors du rejet de l\'avis')
  } finally {
    isProcessing.value = false
  }
}

const openDeleteModal = (review) => {
  reviewToDelete.value = review
  showDeleteModal.value = true
}

const closeDeleteModal = () => {
  showDeleteModal.value = false
  reviewToDelete.value = null
}

const confirmDelete = async () => {
  if (!reviewToDelete.value) return
  
  try {
    isProcessing.value = true
    await api.delete(`/app-reviews/${reviewToDelete.value.id}`)
    toast.success('Avis supprimé avec succès')
    await loadReviews()
    closeDeleteModal()
  } catch (error) {
    console.error('Erreur lors de la suppression:', error)
    toast.error('Erreur lors de la suppression de l\'avis')
  } finally {
    isProcessing.value = false
  }
}

const formatDate = (dateString) => {
  return new Date(dateString).toLocaleDateString('fr-FR', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  })
}

// Lifecycle
onMounted(() => {
  loadReviews()
})
</script> 