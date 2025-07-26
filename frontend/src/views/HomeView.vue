<script setup>
import { ref, onMounted } from 'vue';
import api from '@/plugins/axios';
import { Carousel, Slide, Pagination, Navigation } from 'vue3-carousel';
import 'vue3-carousel/dist/carousel.css';

const terrains = ref([]);
const loading = ref(true);
const appReviews = ref([]);
const appReviewsLoading = ref(true);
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

const formatDate = (dateString) => {
  return new Date(dateString).toLocaleDateString('fr-FR', {
    year: 'numeric',
    month: 'long',
    day: 'numeric'
  });
};

onMounted(async () => {
  try {
    const [terrainsRes, reviewsRes] = await Promise.all([
      api.get('/terrains'),
      api.get('/app-reviews')
    ]);
    terrains.value = terrainsRes.data.data || terrainsRes.data;
    appReviews.value = reviewsRes.data.data || reviewsRes.data;
  } catch (e) {
    terrains.value = [];
    appReviews.value = [];
  } finally {
    loading.value = false;
    appReviewsLoading.value = false;
  }
});
</script>

<template>
  <div class="bg-gradient-to-br from-blue-600 via-green-400 to-blue-100 min-h-screen flex flex-col">
    <!-- Hero Section -->
    <section class="relative flex flex-col items-center justify-center text-center py-20 w-full px-0">
      <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1200&q=80')] bg-cover bg-center opacity-30 blur-sm w-full h-full"></div>
      <div class="relative z-10 w-full px-4 md:px-12">
        <h1 class="text-4xl md:text-6xl font-extrabold text-green-800 drop-shadow mb-4">FIVE CITY SPORTS</h1>
        <p class="text-lg md:text-2xl text-gray-900 font-semibold mb-8 drop-shadow">La plateforme n°1 de réservation de terrains de sport au Togo</p>
        <router-link to="/terrains" class="inline-block px-10 py-4 bg-green-600 text-white font-semibold rounded-lg shadow hover:bg-green-700 transition text-lg">Réservez votre terrain</router-link>
      </div>
    </section>

    <!-- Terrains Section -->
    <section class="w-full px-0 py-12 bg-white">
      <div class="max-w-6xl mx-auto px-4">
        <h2 class="text-2xl font-bold mb-8 text-green-800">Terrains disponibles</h2>
        <div v-if="loading" class="text-center py-10 text-gray-700 text-lg">Chargement...</div>
        <div v-else-if="terrains.length === 0" class="text-center py-10 text-gray-500 text-lg">Aucun terrain trouvé.</div>
        <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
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
            <h3 class="text-xl font-bold mb-2 text-gray-900">{{ terrain.name }}</h3>
            <div class="text-gray-700 mb-1 font-semibold">{{ terrain.location?.name }}</div>
            <div class="text-gray-800 mb-2">{{ terrain.description }}</div>
            <div class="mb-2 text-gray-900">
              <span class="font-semibold">Prix jour :</span> {{ terrain.day_price }} FCFA<br />
              <span class="font-semibold">Prix nuit :</span> {{ terrain.night_price }} FCFA
            </div>
            <router-link :to="`/terrains/${terrain.id}`" class="mt-auto inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">Voir détail</router-link>
          </div>
        </div>
      </div>
    </section>

    <!-- Lightbox -->
    <div v-if="showLightbox" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-80">
      <button @click="closeLightbox" class="absolute top-4 right-4 text-white text-3xl font-bold">&times;</button>
      <button @click="prevImage" class="absolute left-4 top-1/2 -translate-y-1/2 text-white text-4xl font-bold bg-black bg-opacity-30 rounded-full w-12 h-12 flex items-center justify-center hover:bg-opacity-60">&#8592;</button>
      <img :src="lightboxImages[lightboxIndex]" class="max-h-[80vh] max-w-[90vw] rounded shadow-lg border-4 border-white" />
      <button @click="nextImage" class="absolute right-4 top-1/2 -translate-y-1/2 text-white text-4xl font-bold bg-black bg-opacity-30 rounded-full w-12 h-12 flex items-center justify-center hover:bg-opacity-60">&#8594;</button>
    </div>

    <!-- Comment ça marche -->
    <section class="bg-white py-12 w-full px-0">
      <h2 class="text-2xl font-bold text-center mb-10 text-green-800">Comment ça marche ?</h2>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-8 w-full px-4 md:px-12">
        <div class="flex flex-col items-center">
          <div class="bg-blue-100 rounded-full p-4 mb-4">
            <svg class="w-10 h-10 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
          </div>
          <h3 class="font-bold mb-2 text-gray-900 text-lg">1. Recherchez</h3>
          <p class="text-gray-700 text-center text-base">Trouvez un terrain près de chez vous selon le sport, la localité ou la date.</p>
        </div>
        <div class="flex flex-col items-center">
          <div class="bg-green-100 rounded-full p-4 mb-4">
            <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
          </div>
          <h3 class="font-bold mb-2 text-gray-900 text-lg">2. Réservez</h3>
          <p class="text-gray-700 text-center text-base">Choisissez votre créneau, négociez si besoin, et réservez en ligne.</p>
        </div>
        <div class="flex flex-col items-center">
          <div class="bg-yellow-100 rounded-full p-4 mb-4">
            <svg class="w-10 h-10 text-yellow-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2h5" /></svg>
          </div>
          <h3 class="font-bold mb-2 text-gray-900 text-lg">3. Jouez !</h3>
          <p class="text-gray-700 text-center text-base">Rendez-vous sur place, profitez de votre match et laissez un avis.</p>
        </div>
      </div>
    </section>

    <!-- Témoignages -->
    <section class="bg-white py-12 w-full px-0">
      <h2 class="text-2xl font-bold text-center mb-10 text-gray-800">Ils nous font confiance</h2>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-8 w-full px-4 md:px-12">
        <div class="bg-blue-50 rounded-lg p-6 shadow flex flex-col items-center">
          <p class="text-gray-700 italic mb-4">“Super pratique, j’ai réservé un terrain de foot en 2 minutes !”</p>
          <span class="font-semibold text-blue-700">— Kossi, Lomé</span>
        </div>
        <div class="bg-green-50 rounded-lg p-6 shadow flex flex-col items-center">
          <p class="text-gray-700 italic mb-4">“Tarifs clairs, paiement facile, je recommande à tous les sportifs.”</p>
          <span class="font-semibold text-green-700">— Afi, Kara</span>
        </div>
      </div>
    </section>

    <!-- Avis sur l'application -->
    <section class="bg-gray-50 py-12 w-full px-0">
      <div class="max-w-6xl mx-auto px-4">
        <h2 class="text-2xl font-bold text-center mb-10 text-gray-800">Avis de nos utilisateurs</h2>
        
        <div v-if="appReviewsLoading" class="text-center py-8">
          <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600 mx-auto"></div>
          <p class="text-gray-600 mt-2">Chargement des avis...</p>
        </div>
        
        <div v-else-if="appReviews.length === 0" class="text-center py-8">
          <p class="text-gray-600">Aucun avis pour le moment.</p>
          <router-link to="/reviews" class="inline-block mt-4 px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
            Soyez le premier à laisser un avis
          </router-link>
        </div>
        
        <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          <div v-for="review in appReviews.slice(0, 6)" :key="review.id" class="bg-white rounded-lg shadow-md p-6">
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
            </div>
            
            <div class="flex items-center space-x-1 mb-3">
              <span v-for="star in 5" :key="star" class="text-lg">
                <span v-if="star <= review.rating" class="text-yellow-400">★</span>
                <span v-else class="text-gray-300">★</span>
              </span>
            </div>
            
            <div v-if="review.comment" class="text-gray-700">
              <p class="italic">"{{ review.comment }}"</p>
            </div>
          </div>
        </div>
        
        <div v-if="appReviews.length > 6" class="text-center mt-8">
          <router-link to="/reviews" class="inline-block px-6 py-2 bg-green-600 text-white rounded hover:bg-green-700 transition">
            Voir tous les avis
          </router-link>
        </div>
      </div>
    </section>

    <!-- Footer -->
    <footer class="py-6 text-center text-gray-600 bg-gradient-to-r from-blue-50 to-green-100 mt-auto w-full">
      © 2025 FIVE CITY SPORTS — Réservation de terrains au Togo
    </footer>
  </div>
</template>

<style scoped>
.fixed {
  z-index: 1000;
}
</style>
