<template>
  <div class="w-full py-10 px-0">
    <div v-if="loading" class="text-center py-10 text-gray-900 text-lg font-semibold">Chargement...</div>
    <div v-else-if="!terrain" class="text-center py-10 text-gray-500 text-lg font-semibold">Terrain introuvable.</div>
    <div v-else>
      <div class="flex flex-col md:flex-row gap-8 mb-8">
        <img 
          :src="terrain.images_urls?.[0] || defaultImage" 
          alt="Photo du terrain" 
          class="rounded-lg shadow w-full md:w-80 h-60 object-cover"
          @error="handleImageError"
        />
        <div class="flex-1">
          <h1 class="text-3xl font-bold mb-2 text-green-800">{{ terrain.name }}</h1>
          <div class="text-gray-700 mb-1 text-lg font-semibold">{{ terrain.location?.name }}</div>
          <div class="text-gray-900 mb-4 text-base">{{ terrain.description }}</div>
          <div class="mb-2 text-gray-900 text-base">
            <span class="font-bold">Prix jour :</span> {{ terrain.day_price }} FCFA<br />
            <span class="font-bold">Prix nuit :</span> {{ terrain.night_price }} FCFA
          </div>
        </div>
      </div>
      <ReservationForm :terrain="terrain" />
      <div class="mt-10">
        <h2 class="text-xl font-bold mb-4 text-green-800">Avis des clients</h2>
        
        <!-- Statistiques des avis -->
        <div v-if="reviews.length > 0" class="bg-white rounded-lg shadow-md p-6 mb-6">
          <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="text-center">
              <div class="text-3xl font-bold text-blue-600">{{ reviews.length }}</div>
              <div class="text-gray-600">Avis totaux</div>
            </div>
            <div class="text-center">
              <div class="text-3xl font-bold text-green-600">{{ averageRating.toFixed(1) }}</div>
              <div class="text-gray-600">Note moyenne</div>
            </div>
            <div class="text-center">
              <div class="flex justify-center items-center space-x-1">
                <div v-for="star in 5" :key="star" class="text-2xl">
                  <span v-if="star <= Math.round(averageRating)" class="text-yellow-400">★</span>
                  <span v-else class="text-gray-300">★</span>
                </div>
              </div>
              <div class="text-gray-600">Note globale</div>
            </div>
            <div class="text-center">
              <div class="text-3xl font-bold text-purple-600">{{ ratingDistribution[5] || 0 }}</div>
              <div class="text-gray-600">5 étoiles</div>
            </div>
          </div>
        </div>

        <!-- Liste des avis -->
        <div v-if="reviews.length === 0" class="text-center py-8">
          <div class="text-gray-500 text-lg mb-2">Aucun avis pour ce terrain.</div>
          <p class="text-gray-400">Soyez le premier à laisser un avis après votre réservation !</p>
        </div>
        
        <div v-else class="space-y-4">
          <div v-for="review in reviews" :key="review.id" class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-start justify-between mb-3">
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
            
            <div v-if="review.comment" class="text-gray-700">
              <p class="italic">"{{ review.comment }}"</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import { useRoute } from 'vue-router';
import api from '@/plugins/axios';
import ReservationForm from '@/components/ReservationForm.vue';

const route = useRoute();
const terrain = ref(null);
const reviews = ref([]);
const loading = ref(true);
const defaultImage = 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=600&q=80';

// Computed properties pour les statistiques des avis
const averageRating = computed(() => {
  if (reviews.value.length === 0) return 0;
  const total = reviews.value.reduce((sum, review) => sum + review.rating, 0);
  return total / reviews.value.length;
});

const ratingDistribution = computed(() => {
  const distribution = { 1: 0, 2: 0, 3: 0, 4: 0, 5: 0 };
  reviews.value.forEach(review => {
    distribution[review.rating]++;
  });
  return distribution;
});

const formatDate = (dateString) => {
  return new Date(dateString).toLocaleDateString('fr-FR', {
    year: 'numeric',
    month: 'long',
    day: 'numeric'
  });
};

const handleImageError = (event) => {
  event.target.src = defaultImage;
};

onMounted(async () => {
  try {
    const res = await api.get(`/terrains/${route.params.id}`);
    terrain.value = res.data.data || res.data;
    // Charger les avis du terrain (seulement les approuvés)
    const resReviews = await api.get(`/reviews?terrain_id=${route.params.id}`);
    reviews.value = resReviews.data.data || resReviews.data;
  } catch (e) {
    terrain.value = null;
    reviews.value = [];
  } finally {
    loading.value = false;
  }
});
</script> 