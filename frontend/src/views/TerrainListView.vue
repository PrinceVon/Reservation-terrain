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
      <div class="max-w-7xl mx-auto">
        <!-- Header spectaculaire -->
        <div class="text-center mb-16 animate-fade-in-up">
          <h1 class="text-5xl md:text-6xl font-black text-white mb-6 drop-shadow-2xl">
            Découvrez nos <span class="bg-gradient-to-r from-orange-300 to-red-300 bg-clip-text text-transparent">terrains</span>
          </h1>
          <p class="text-xl text-gray-300 max-w-2xl mx-auto leading-relaxed">
            Explorez notre sélection de terrains premium pour tous vos besoins sportifs
          </p>
        </div>

        <!-- Loading state avec skeleton optimisé -->
        <div v-if="loading" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
          <div v-for="i in 6" :key="i" class="bg-white/10 backdrop-blur-md rounded-2xl border border-white/20 shadow-2xl overflow-hidden">
            <!-- Skeleton pour l'image avec animation progressive -->
            <div class="h-64 bg-gradient-to-r from-gray-600 to-gray-700 relative overflow-hidden">
              <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/10 to-transparent animate-shimmer"></div>
            </div>
            
            <!-- Skeleton pour le contenu avec animations décalées -->
            <div class="p-6">
              <div class="flex items-center justify-between mb-3">
                <div class="h-6 bg-gradient-to-r from-gray-600 to-gray-700 rounded w-3/4 animate-pulse" :style="{ animationDelay: `${i * 0.1}s` }"></div>
                <div class="h-4 bg-gradient-to-r from-gray-600 to-gray-700 rounded w-1/4 animate-pulse" :style="{ animationDelay: `${i * 0.1 + 0.1}s` }"></div>
              </div>
              
              <div class="flex items-center mb-3">
                <div class="h-4 bg-gradient-to-r from-gray-600 to-gray-700 rounded w-1/2 animate-pulse" :style="{ animationDelay: `${i * 0.1 + 0.2}s` }"></div>
              </div>
              
              <div class="h-4 bg-gradient-to-r from-gray-600 to-gray-700 rounded w-full mb-2 animate-pulse" :style="{ animationDelay: `${i * 0.1 + 0.3}s` }"></div>
              <div class="h-4 bg-gradient-to-r from-gray-600 to-gray-700 rounded w-2/3 mb-4 animate-pulse" :style="{ animationDelay: `${i * 0.1 + 0.4}s` }"></div>
              
              <!-- Skeleton pour les prix -->
              <div class="bg-gradient-to-r from-gray-600/20 to-gray-700/20 p-4 rounded-xl mb-4">
                <div class="flex justify-between items-center">
                  <div class="h-4 bg-gradient-to-r from-gray-600 to-gray-700 rounded w-1/3 animate-pulse" :style="{ animationDelay: `${i * 0.1 + 0.5}s` }"></div>
                  <div class="h-4 bg-gradient-to-r from-gray-600 to-gray-700 rounded w-1/3 animate-pulse" :style="{ animationDelay: `${i * 0.1 + 0.6}s` }"></div>
                </div>
              </div>
              
              <!-- Skeleton pour le bouton -->
              <div class="h-12 bg-gradient-to-r from-gray-600 to-gray-700 rounded-xl animate-pulse" :style="{ animationDelay: `${i * 0.1 + 0.7}s` }"></div>
            </div>
          </div>
        </div>

        <!-- Empty state -->
        <div v-else-if="terrains.length === 0" class="text-center py-20">
          <div class="text-gray-400 text-8xl mb-6">🏟️</div>
          <h3 class="text-2xl font-bold text-white mb-4">Aucun terrain disponible</h3>
          <p class="text-gray-400 text-lg">Nous travaillons pour ajouter de nouveaux terrains bientôt.</p>
        </div>

        <!-- Grille des terrains -->
        <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
          <div 
            v-for="terrain in terrains" 
            :key="terrain.id" 
            class="group bg-white/10 backdrop-blur-md rounded-2xl border border-white/20 shadow-2xl hover:shadow-orange-500/25 transition-all duration-500 transform hover:-translate-y-2 overflow-hidden animate-fade-in-up"
          >
            <!-- Image avec overlay -->
            <div class="relative overflow-hidden h-64">
              <Carousel 
                v-if="terrain.images_urls && terrain.images_urls.length" 
                :items-to-show="1" 
                :wrap-around="true" 
                :mouse-drag="true" 
                class="h-full"
              >
          <Slide v-for="(photo, idx) in terrain.images_urls" :key="idx">
                  <img 
                    :src="photo" 
                    :alt="'Photo du terrain ' + terrain.name" 
                    class="w-full h-full object-cover cursor-pointer transition-transform duration-500 group-hover:scale-110" 
                    loading="lazy" 
                    decoding="async"
                    fetchpriority="high"
                    @click="openLightbox(terrain.images_urls, idx)"
                    @error="handleImageError"
                    @load="handleImageLoad"
                  />
          </Slide>
                <template #addons>
                  <Navigation class="opacity-0 group-hover:opacity-100 transition-opacity duration-300" />
                  <Pagination class="opacity-0 group-hover:opacity-100 transition-opacity duration-300" />
                </template>
        </Carousel>
              <img 
                v-else 
                :src="defaultImage" 
                alt="Aucune image" 
                class="w-full h-full object-cover opacity-70" 
                loading="lazy" 
              />
              
              <!-- Badge de statut -->
              <div class="absolute top-4 right-4 bg-gradient-to-r from-orange-500 to-red-500 text-white px-3 py-1 rounded-full text-sm font-semibold shadow-lg">
                Disponible
              </div>
              
              <!-- Overlay au hover -->
              <div class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition-all duration-300"></div>
            </div>
            
            <!-- Contenu de la carte -->
            <div class="p-6">
              <div class="flex items-center justify-between mb-3">
                <h2 class="text-xl font-bold text-white group-hover:text-orange-400 transition-colors duration-300">
                  {{ terrain.name }}
                </h2>
                <div class="text-sm text-gray-400">
                  {{ terrain.images_urls?.length || 0 }} photos
                </div>
              </div>
              
              <div class="flex items-center text-gray-300 mb-3">
                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd" />
                </svg>
                <span class="font-medium">{{ terrain.location?.name }}</span>
              </div>
              
              <p class="text-gray-300 mb-4 line-clamp-2">{{ terrain.description }}</p>
              
              <!-- Prix avec design moderne -->
              <div class="bg-gradient-to-r from-orange-500/20 to-red-500/20 p-4 rounded-xl mb-4">
                <div class="flex justify-between items-center">
                  <div>
                    <div class="text-sm text-gray-400">Jour</div>
                    <div class="font-bold text-white">{{ terrain.day_price }} FCFA</div>
                  </div>
                  <div>
                    <div class="text-sm text-gray-400">Nuit</div>
                    <div class="font-bold text-white">{{ terrain.night_price }} FCFA</div>
                  </div>
                </div>
              </div>
              
              <!-- Bouton d'action -->
              <router-link 
                :to="`/terrains/${terrain.id}`" 
                class="block w-full bg-gradient-to-r from-orange-500 to-red-500 text-white text-center py-3 rounded-xl font-semibold hover:from-orange-600 hover:to-red-600 transition-all duration-300 transform hover:scale-105 shadow-lg"
              >
                Réserver maintenant
              </router-link>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Lightbox moderne -->
    <div v-if="showLightbox" class="fixed inset-0 z-50 flex items-center justify-center bg-black/90 backdrop-blur-sm">
      <button @click="closeLightbox" class="absolute top-6 right-6 text-white text-4xl font-bold hover:text-orange-500 transition-colors duration-300 z-10">
        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
      </button>
      <button @click="prevImage" class="absolute left-6 top-1/2 -translate-y-1/2 text-white hover:text-orange-500 transition-colors duration-300 z-10">
        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
        </svg>
      </button>
      <img :src="lightboxImages[lightboxIndex]" class="max-h-[85vh] max-w-[90vw] rounded-2xl shadow-2xl border-4 border-white/20" />
      <button @click="nextImage" class="absolute right-6 top-1/2 -translate-y-1/2 text-white hover:text-orange-500 transition-colors duration-300 z-10">
        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
      </button>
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

// Gestion des erreurs d'images
function handleImageError(event) {
  event.target.src = defaultImage;
}

// Gestion du chargement d'images
function handleImageLoad(event) {
  event.target.classList.add('loaded');
}

// Cache pour les terrains
const terrainsCache = new Map();

onMounted(async () => {
  // Vérifier le cache d'abord
  const cachedData = localStorage.getItem('terrains_cache');
  const cacheTimestamp = localStorage.getItem('terrains_cache_timestamp');
  const now = Date.now();
  
  // Cache valide pendant 5 minutes
  if (cachedData && cacheTimestamp && (now - parseInt(cacheTimestamp)) < 300000) {
    try {
      terrains.value = JSON.parse(cachedData);
      loading.value = false;
      // Preload des images en arrière-plan
      preloadImages();
      return;
    } catch (e) {
      // Cache corrompu, on recharge
    }
  }
  
  // Chargement avec timeout pour éviter les blocages
  const timeoutPromise = new Promise((_, reject) => {
    setTimeout(() => reject(new Error('Timeout')), 8000); // Réduit à 8s
  });
  
  try {
    const res = await Promise.race([
      api.get('/terrains', { params: { onlyAvailable: true } }),
      timeoutPromise
    ]);
    
    terrains.value = res.data;
    
    // Mettre en cache
    localStorage.setItem('terrains_cache', JSON.stringify(res.data));
    localStorage.setItem('terrains_cache_timestamp', now.toString());
    
    // Preload des images en arrière-plan
    preloadImages();
    
  } catch (e) {
    console.error('Erreur de chargement des terrains:', e);
    terrains.value = [];
  } finally {
    loading.value = false;
  }
});

// Fonction pour preloader les images
function preloadImages() {
  terrains.value.forEach(terrain => {
    if (terrain.images_urls && terrain.images_urls.length > 0) {
      terrain.images_urls.forEach(url => {
        const img = new Image();
        img.src = url;
      });
    }
  });
}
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

/* Animation shimmer pour le skeleton loading */
@keyframes shimmer {
  0% {
    transform: translateX(-100%);
  }
  100% {
    transform: translateX(100%);
  }
}

.animate-shimmer {
  animation: shimmer 1.5s infinite;
}

/* Classes d'animation */
.animate-fade-in-up {
  animation: fadeInUp 0.4s ease-out forwards;
}

/* Glassmorphism */
.backdrop-blur-md {
  backdrop-filter: blur(12px);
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

.hover\:shadow-orange-500\/25:hover {
  box-shadow: 0 25px 50px -12px rgba(249, 115, 22, 0.25);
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

.hover\:-translate-y-2:hover {
  transform: translateY(-8px);
}

.hover\:from-orange-600:hover {
  background: linear-gradient(135deg, #ea580c 0%, #dc2626 100%);
}

.hover\:to-red-600:hover {
  background: linear-gradient(135deg, #ea580c 0%, #dc2626 100%);
}

/* Line clamp pour la description */
.line-clamp-2 {
  display: -webkit-box;
  /* -webkit-line-clamp: 2; */
  -webkit-box-orient: vertical;
  overflow: hidden;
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

.group:hover * {
  will-change: transform, opacity;
}

/* Animations d'entrée pour les cartes */
.animate-fade-in-up:nth-child(1) { animation-delay: 0.1s; }
.animate-fade-in-up:nth-child(2) { animation-delay: 0.2s; }
.animate-fade-in-up:nth-child(3) { animation-delay: 0.3s; }
.animate-fade-in-up:nth-child(4) { animation-delay: 0.4s; }
.animate-fade-in-up:nth-child(5) { animation-delay: 0.5s; }
.animate-fade-in-up:nth-child(6) { animation-delay: 0.6s; }
</style> 