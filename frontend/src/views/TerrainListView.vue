<template>
  <div class="bg-white min-h-screen py-10 px-4">
    <h1 class="text-3xl font-bold mb-8 text-green-700">Liste des terrains</h1>
    <div v-if="loading" class="text-center py-10 text-gray-900 text-lg font-semibold">Chargement...</div>
    <div v-else-if="terrains.length === 0" class="text-center py-10 text-gray-700 text-lg font-semibold">Aucun terrain trouvé.</div>
    <div v-else class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
      <div v-for="terrain in terrains" :key="terrain.id" class="bg-gray-50 rounded shadow p-6 flex flex-col">
        <Carousel v-if="terrain.images_urls && terrain.images_urls.length" :items-to-show="1" :wrap-around="true" :mouse-drag="true" class="mb-2" :pagination-enabled="true" :navigation-enabled="true">
          <Slide v-for="(photo, idx) in terrain.images_urls" :key="idx">
            <img :src="photo" :alt="'Photo du terrain ' + terrain.name" class="w-full h-48 object-cover rounded mb-2 cursor-pointer" loading="lazy" @click="openLightbox(terrain.images_urls, idx)" />
          </Slide>
          <template #addons>
            <Navigation />
            <Pagination />
          </template>
        </Carousel>
        <img v-else :src="defaultImage" alt="Aucune image" class="w-full h-48 object-cover rounded mb-2 opacity-70" loading="lazy" />
        <div v-if="terrain.images_urls && terrain.images_urls.length > 1" class="text-xs text-gray-500 mb-1">{{ terrain.images_urls.length }} photos</div>
        <h2 class="text-xl font-bold mb-2 text-gray-900">{{ terrain.name }}</h2>
        <div class="text-gray-700 mb-1 font-semibold">{{ terrain.location?.name }}</div>
        <div class="text-gray-500 mb-1">{{ terrain.description }}</div>
        <div class="text-sm text-gray-500 mb-1">Tarif jour : <span class="text-green-700 font-bold">{{ terrain.day_price }} FCFA</span></div>
        <div class="text-sm text-gray-500 mb-1">Tarif nuit : <span class="text-blue-700 font-bold">{{ terrain.night_price }} FCFA</span></div>
        <router-link :to="`/terrains/${terrain.id}`" class="mt-auto inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition font-bold">Voir détail</router-link>
      </div>
    </div>
    <!-- Lightbox -->
    <div v-if="showLightbox" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-80">
      <button @click="closeLightbox" class="absolute top-4 right-4 text-white text-3xl font-bold">&times;</button>
      <button @click="prevImage" class="absolute left-4 top-1/2 -translate-y-1/2 text-white text-4xl font-bold bg-black bg-opacity-30 rounded-full w-12 h-12 flex items-center justify-center hover:bg-opacity-60">&#8592;</button>
      <img :src="lightboxImages[lightboxIndex]" class="max-h-[80vh] max-w-[90vw] rounded shadow-lg border-4 border-white" />
      <button @click="nextImage" class="absolute right-4 top-1/2 -translate-y-1/2 text-white text-4xl font-bold bg-black bg-opacity-30 rounded-full w-12 h-12 flex items-center justify-center hover:bg-opacity-60">&#8594;</button>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import api from '@/plugins/axios';
import { Carousel, Slide, Pagination, Navigation } from 'vue3-carousel';
import 'vue3-carousel/dist/carousel.css';

const terrains = ref([]);
const loading = ref(true);
const defaultImage = 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=600&q=80';

// Lightbox state
const showLightbox = ref(false);
const lightboxImages = ref([]);
const lightboxIndex = ref(0);

function openLightbox(images, idx) {
  lightboxImages.value = images;
  lightboxIndex.value = idx;
  showLightbox.value = true;
}
function closeLightbox() {
  showLightbox.value = false;
}
function prevImage() {
  if (lightboxIndex.value > 0) lightboxIndex.value--;
  else lightboxIndex.value = lightboxImages.value.length - 1;
}
function nextImage() {
  if (lightboxIndex.value < lightboxImages.value.length - 1) lightboxIndex.value++;
  else lightboxIndex.value = 0;
}

onMounted(async () => {
  try {
    const res = await api.get('/terrains');
    terrains.value = res.data;
  } catch (e) {
    terrains.value = [];
  } finally {
    loading.value = false;
  }
});
</script>

<style scoped>
.fixed {
  z-index: 1000;
}
</style> 