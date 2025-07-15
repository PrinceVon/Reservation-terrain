<template>
  <div class="max-w-3xl mx-auto py-10 px-4">
    <div v-if="loading" class="text-center py-10 text-gray-900 text-lg font-semibold">Chargement...</div>
    <div v-else-if="!terrain" class="text-center py-10 text-gray-500 text-lg font-semibold">Terrain introuvable.</div>
    <div v-else>
      <div class="flex flex-col md:flex-row gap-8 mb-8">
        <img :src="terrain.images?.[0]?.path || defaultImage" alt="Photo du terrain" class="rounded-lg shadow w-full md:w-80 h-60 object-cover" />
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
        <h2 class="text-xl font-bold mb-4 text-green-800">Avis</h2>
        <div v-if="reviews.length === 0" class="text-gray-500 text-base">Aucun avis pour ce terrain.</div>
        <div v-else class="space-y-4">
          <div v-for="review in reviews" :key="review.id" class="bg-gray-50 rounded p-4 shadow">
            <div class="font-bold text-gray-900">{{ review.user?.name || 'Utilisateur' }}</div>
            <div class="text-yellow-500 mb-1 text-lg">{{ '★'.repeat(review.rating) }}{{ '☆'.repeat(5 - review.rating) }}</div>
            <div class="text-gray-800 text-base">{{ review.comment }}</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useRoute } from 'vue-router';
import api from '@/plugins/axios';
import ReservationForm from '@/components/ReservationForm.vue';

const route = useRoute();
const terrain = ref(null);
const reviews = ref([]);
const loading = ref(true);
const defaultImage = 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=600&q=80';

onMounted(async () => {
  try {
    const res = await api.get(`/terrains/${route.params.id}`);
    terrain.value = res.data.data || res.data;
    // Charger les avis du terrain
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