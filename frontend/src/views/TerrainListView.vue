<template>
  <div class="bg-white min-h-screen py-10 px-4">
    <h1 class="text-3xl font-bold mb-8 text-green-700">Liste des terrains</h1>
    <div v-if="loading" class="text-center py-10 text-gray-900 text-lg font-semibold">Chargement...</div>
    <div v-else-if="terrains.length === 0" class="text-center py-10 text-gray-700 text-lg font-semibold">Aucun terrain trouvé.</div>
    <div v-else class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
      <div v-for="terrain in terrains" :key="terrain.id" class="bg-gray-50 rounded shadow p-6 flex flex-col">
        <Carousel v-if="terrain.images_urls && terrain.images_urls.length" :items-to-show="1" :wrap-around="true" class="mb-2">
          <Slide v-for="(photo, idx) in terrain.images_urls" :key="idx">
            <img :src="photo + '?t=' + Date.now()" class="w-full h-48 object-cover rounded mb-2" />
          </Slide>
        </Carousel>
        <h2 class="text-xl font-bold mb-2 text-gray-900">{{ terrain.name }}</h2>
        <div class="text-gray-700 mb-1 font-semibold">{{ terrain.location?.name }}</div>
        <div class="text-gray-500 mb-1">{{ terrain.description }}</div>
        <div class="text-sm text-gray-500 mb-1">Tarif jour : <span class="text-green-700 font-bold">{{ terrain.day_price }} FCFA</span></div>
        <div class="text-sm text-gray-500 mb-1">Tarif nuit : <span class="text-blue-700 font-bold">{{ terrain.night_price }} FCFA</span></div>
        <router-link :to="`/terrains/${terrain.id}`" class="mt-auto inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition font-bold">Voir détail</router-link>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import api from '@/plugins/axios';
import { Carousel, Slide } from 'vue3-carousel';
import 'vue3-carousel/dist/carousel.css';

const terrains = ref([]);
const loading = ref(true);
const defaultImage = 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=600&q=80';

onMounted(async () => {
  try {
    const res = await api.get('/terrains');
    terrains.value = res.data;
    // Associer la première image si disponible
    terrains.value.forEach(t => {
      t.image = t.images?.[0]?.path || defaultImage;
    });
  } catch (e) {
    terrains.value = [];
  } finally {
    loading.value = false;
  }
});
</script> 