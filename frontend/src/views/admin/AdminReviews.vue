<template>
  <div class="p-6">
    <div class="mb-6">
      <h1 class="text-2xl font-bold text-gray-900">Gestion des Avis</h1>
      <p class="text-gray-600">Gérez les avis des terrains de votre localité</p>
    </div>

    <!-- Filtres -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
      <div class="flex flex-wrap gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Statut</label>
          <select v-model="statusFilter" class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option value="">Tous</option>
            <option value="en attente">En attente</option>
            <option value="approuvé">Approuvé</option>
            <option value="rejeté">Rejeté</option>
          </select>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Note</label>
          <select v-model="ratingFilter" class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option value="">Toutes</option>
            <option value="1">1 étoile</option>
            <option value="2">2 étoiles</option>
            <option value="3">3 étoiles</option>
            <option value="4">4 étoiles</option>
            <option value="5">5 étoiles</option>
          </select>
        </div>
        <div class="flex items-end">
          <button @click="loadReviews" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
            Filtrer
          </button>
        </div>
      </div>
    </div>

    <!-- Liste des avis -->
    <div class="bg-white rounded-lg shadow-md p-6">
      <div v-if="loading" class="text-center py-8">
        <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600 mx-auto"></div>
        <p class="text-gray-600 mt-2">Chargement des avis...</p>
      </div>

      <div v-else-if="filteredReviews.length === 0" class="text-center py-8">
        <p class="text-gray-600">Aucun avis trouvé.</p>
      </div>

      <div v-else class="space-y-6">
        <div
          v-for="review in filteredReviews"
          :key="review.id"
          class="border border-gray-200 rounded-lg p-6"
        >
          <div class="flex items-start justify-between mb-4">
            <div class="flex items-center space-x-3">
              <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center">
                <span class="text-white font-semibold">
                  {{ review.user?.name?.charAt(0).toUpperCase() || 'U' }}
                </span>
              </div>
              <div>
                <h3 class="font-semibold text-gray-900">{{ review.user?.name || 'Utilisateur' }}</h3>
                <p class="text-sm text-gray-500">{{ formatDate(review.created_at) }}</p>
                <p class="text-sm text-gray-500">Terrain: {{ review.terrain?.name }}</p>
              </div>
            </div>
            <div class="flex items-center space-x-2">
              <span class="px-2 py-1 text-xs rounded-full" :class="getStatusClass(review.status)">
                {{ review.status }}
              </span>
              <div class="flex items-center space-x-1">
                <span v-for="star in 5" :key="star" class="text-lg">
                  <span v-if="star <= review.rating" class="text-yellow-400">★</span>
                  <span v-else class="text-gray-300">★</span>
                </span>
              </div>
            </div>
          </div>

          <div v-if="review.comment" class="mb-4">
            <p class="text-gray-700">{{ review.comment }}</p>
          </div>

          <div v-if="review.status === 'en attente'" class="flex space-x-2">
            <button
              @click="approveReview(review.id)"
              :disabled="isProcessing"
              class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 disabled:opacity-50"
            >
              {{ isProcessing ? 'Traitement...' : 'Approuver' }}
            </button>
            <button
              @click="rejectReview(review.id)"
              :disabled="isProcessing"
              class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 disabled:opacity-50"
            >
              {{ isProcessing ? 'Traitement...' : 'Rejeter' }}
            </button>
          </div>

          <div class="flex justify-end">
            <button
              @click="deleteReview(review.id)"
              :disabled="isProcessing"
              class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 disabled:opacity-50"
            >
              {{ isProcessing ? 'Traitement...' : 'Supprimer' }}
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useToast } from 'vue-toastification'
import api from '@/plugins/axios'

const toast = useToast()

const reviews = ref([])
const loading = ref(false)
const isProcessing = ref(false)
const statusFilter = ref('')
const ratingFilter = ref('')

const filteredReviews = computed(() => {
  let filtered = reviews.value

  if (statusFilter.value) {
    filtered = filtered.filter(review => review.status === statusFilter.value)
  }

  if (ratingFilter.value) {
    filtered = filtered.filter(review => review.rating === parseInt(ratingFilter.value))
  }

  return filtered
})

const loadReviews = async () => {
  loading.value = true
  try {
    const response = await api.get('/reviews')
    reviews.value = response.data
  } catch (error) {
    console.error('Erreur lors du chargement des avis:', error)
    toast.error('Erreur lors du chargement des avis')
  } finally {
    loading.value = false
  }
}

const approveReview = async (reviewId) => {
  isProcessing.value = true
  try {
    await api.patch(`/reviews/${reviewId}`, { status: 'approuvé' })
    toast.success('Avis approuvé avec succès')
    await loadReviews()
  } catch (error) {
    console.error('Erreur lors de l\'approbation:', error)
    toast.error('Erreur lors de l\'approbation')
  } finally {
    isProcessing.value = false
  }
}

const rejectReview = async (reviewId) => {
  isProcessing.value = true
  try {
    await api.patch(`/reviews/${reviewId}`, { status: 'rejeté' })
    toast.success('Avis rejeté avec succès')
    await loadReviews()
  } catch (error) {
    console.error('Erreur lors du rejet:', error)
    toast.error('Erreur lors du rejet')
  } finally {
    isProcessing.value = false
  }
}

const deleteReview = async (reviewId) => {
  if (!confirm('Êtes-vous sûr de vouloir supprimer cet avis ?')) {
    return
  }

  isProcessing.value = true
  try {
    await api.delete(`/reviews/${reviewId}`)
    toast.success('Avis supprimé avec succès')
    await loadReviews()
  } catch (error) {
    console.error('Erreur lors de la suppression:', error)
    toast.error('Erreur lors de la suppression')
  } finally {
    isProcessing.value = false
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

const getStatusClass = (status) => {
  switch (status) {
    case 'en attente':
      return 'bg-yellow-100 text-yellow-800'
    case 'approuvé':
      return 'bg-green-100 text-green-800'
    case 'rejeté':
      return 'bg-red-100 text-red-800'
    default:
      return 'bg-gray-100 text-gray-800'
  }
}

onMounted(() => {
  loadReviews()
})
</script> 