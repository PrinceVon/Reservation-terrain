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
  <div class="min-h-screen bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900">
    <!-- Hero Section Moderne -->
    <section class="relative min-h-screen flex items-center justify-center overflow-hidden">
      <!-- Background animé -->
              <div class="absolute inset-0">
          <div class="absolute inset-0 bg-gradient-to-r from-orange-500/20 to-red-500/20"></div>
          <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1200&q=80')] bg-cover bg-center opacity-20"></div>
          <div class="absolute inset-0 bg-black/60"></div>
        </div>
      
      <!-- Contenu Hero -->
      <div class="relative z-10 text-center px-4 max-w-4xl mx-auto">
        <!-- Logo flottant -->
        <div class="mb-8 animate-float">
          <img src="/src/assets/images/Five_city_logo-modified_2.png" alt="Five City Sports" class="w-32 h-32 mx-auto drop-shadow-2xl" />
        </div>
        
        <h1 class="text-5xl md:text-7xl font-black text-white mb-6 tracking-tight drop-shadow-2xl">
          <span class="bg-gradient-to-r from-orange-400 to-red-400 bg-clip-text text-transparent">FIVE CITY SPORTS</span>
        </h1>
        
        <p class="text-xl md:text-2xl text-gray-200 mb-8 font-light leading-relaxed">
          L'excellence sportive à portée de main
        </p>
        
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
          <router-link 
            to="/terrains" 
            class="group relative px-8 py-4 bg-gradient-to-r from-orange-500 to-red-500 text-white font-bold rounded-full text-lg shadow-2xl hover:shadow-orange-500/25 transition-all duration-300 transform hover:scale-105"
          >
            <span class="relative z-10">Découvrir nos terrains</span>
            <div class="absolute inset-0 bg-gradient-to-r from-orange-600 to-red-600 rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
          </router-link>
          
          <router-link 
            to="/reviews" 
            class="px-8 py-4 border-2 border-white/30 text-white font-semibold rounded-full text-lg hover:bg-white/10 transition-all duration-300 backdrop-blur-sm"
          >
            Voir les avis
          </router-link>
        </div>
      </div>
      
      <!-- Scroll indicator -->
      <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce">
        <div class="w-6 h-10 border-2 border-white/50 rounded-full flex justify-center">
          <div class="w-1 h-3 bg-white/70 rounded-full mt-2 animate-pulse"></div>
        </div>
      </div>
    </section>

    <!-- Terrains Section -->
    <section class="py-20 bg-purple-900/95 backdrop-blur-sm">
      <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-16">
          <h2 class="text-4xl md:text-5xl font-black text-gray-900 mb-4">
            Terrains <span class="bg-gradient-to-r from-orange-400 to-red-400 bg-clip-text text-transparent">Premium</span>
          </h2>
          <p class="text-xl text-white-600 max-w-2xl mx-auto">
            Découvrez notre sélection de terrains de qualité pour tous vos besoins sportifs
          </p>
        </div>
        
        <div v-if="loading" class="text-center py-20">
          <div class="inline-block animate-spin rounded-full h-12 w-12 border-b-2 border-orange-500"></div>
          <p class="text-gray-600 mt-4 text-lg">Chargement des terrains...</p>
        </div>
        
        <div v-else-if="terrains.length === 0" class="text-center py-20">
          <div class="text-gray-400 text-6xl mb-4">🏟️</div>
          <p class="text-gray-600 text-lg">Aucun terrain disponible pour le moment.</p>
        </div>
        
        <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
          <div 
            v-for="terrain in terrains" 
            :key="terrain.id" 
            class="group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 overflow-hidden border border-gray-100"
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
                    @click="openLightbox(terrain.images_urls, idx)" 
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
              <div class="absolute top-4 right-4 bg-orange-500 text-white px-3 py-1 rounded-full text-sm font-semibold shadow-lg">
                Disponible
              </div>
            </div>
            
            <!-- Contenu de la carte -->
            <div class="p-6">
              <div class="flex items-center justify-between mb-3">
                <h3 class="text-xl font-bold text-gray-900 group-hover:text-orange-600 transition-colors duration-300">
                  {{ terrain.name }}
                </h3>
                <div class="text-sm text-gray-500">
                  {{ terrain.images_urls?.length || 0 }} photos
                </div>
              </div>
              
              <div class="flex items-center text-gray-600 mb-3">
                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd" />
                </svg>
                <span class="font-medium">{{ terrain.location?.name }}</span>
              </div>
              
              <p class="text-gray-600 mb-4 line-clamp-2">{{ terrain.description }}</p>
              
              <div class="bg-gradient-to-r from-orange-50 to-red-50 p-4 rounded-xl mb-4">
                <div class="flex justify-between items-center">
                  <div>
                    <div class="text-sm text-gray-600">Jour</div>
                    <div class="font-bold text-gray-900">{{ terrain.day_price }} FCFA</div>
                  </div>
                  <div>
                    <div class="text-sm text-gray-600">Nuit</div>
                    <div class="font-bold text-gray-900">{{ terrain.night_price }} FCFA</div>
                  </div>
                </div>
              </div>
              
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
    </section>

    <!-- Comment ça marche -->
    <section class="py-20 bg-gradient-to-br from-gray-50 to-white">
      <div class="max-w-6xl mx-auto px-4">
        <div class="text-center mb-16">
          <h2 class="text-4xl md:text-5xl font-black text-gray-900 mb-4">
            Comment ça <span class="bg-gradient-to-r from-orange-400 to-red-400 bg-clip-text text-transparent">marche</span> ?
          </h2>
          <p class="text-xl text-gray-600 max-w-2xl mx-auto">
            Trois étapes simples pour réserver votre terrain de sport
          </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
          <div class="group text-center p-8 rounded-2xl bg-white shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2">
            <div class="relative mb-6">
              <div class="w-20 h-20 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center mx-auto group-hover:scale-110 transition-transform duration-300">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
              </div>
              <div class="absolute -top-2 -right-2 w-8 h-8 bg-orange-500 text-white rounded-full flex items-center justify-center text-sm font-bold">1</div>
            </div>
            <h3 class="text-xl font-bold text-gray-900 mb-4">Recherchez</h3>
            <p class="text-gray-600 leading-relaxed">Trouvez le terrain parfait selon votre sport, localité ou disponibilité</p>
          </div>
          
          <div class="group text-center p-8 rounded-2xl bg-white shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2">
            <div class="relative mb-6">
              <div class="w-20 h-20 bg-gradient-to-br from-green-500 to-green-600 rounded-full flex items-center justify-center mx-auto group-hover:scale-110 transition-transform duration-300">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
              </div>
              <div class="absolute -top-2 -right-2 w-8 h-8 bg-orange-500 text-white rounded-full flex items-center justify-center text-sm font-bold">2</div>
        </div>
            <h3 class="text-xl font-bold text-gray-900 mb-4">Réservez</h3>
            <p class="text-gray-600 leading-relaxed">Choisissez votre créneau et réservez en quelques clics</p>
          </div>
          
          <div class="group text-center p-8 rounded-2xl bg-white shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2">
            <div class="relative mb-6">
              <div class="w-20 h-20 bg-gradient-to-br from-orange-500 to-red-500 rounded-full flex items-center justify-center mx-auto group-hover:scale-110 transition-transform duration-300">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
              </div>
              <div class="absolute -top-2 -right-2 w-8 h-8 bg-orange-500 text-white rounded-full flex items-center justify-center text-sm font-bold">3</div>
        </div>
            <h3 class="text-xl font-bold text-gray-900 mb-4">Jouez !</h3>
            <p class="text-gray-600 leading-relaxed">Profitez de votre match et partagez votre expérience</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Avis sur l'application -->
    <section class="py-20 bg-gradient-to-br from-gray-900 to-slate-800">
      <div class="max-w-6xl mx-auto px-4">
        <div class="text-center mb-16">
          <h2 class="text-4xl md:text-5xl font-black text-white mb-4">
            Avis de nos <span class="bg-gradient-to-r from-orange-400 to-red-400 bg-clip-text text-transparent">utilisateurs</span>
          </h2>
          <p class="text-xl text-gray-300 max-w-2xl mx-auto">
            Découvrez ce que disent nos clients satisfaits
          </p>
        </div>
        
        <div v-if="appReviewsLoading" class="text-center py-20">
          <div class="inline-block animate-spin rounded-full h-12 w-12 border-b-2 border-orange-500"></div>
          <p class="text-gray-400 mt-4 text-lg">Chargement des avis...</p>
        </div>
        
        <div v-else-if="appReviews.length === 0" class="text-center py-20">
          <div class="text-gray-500 text-6xl mb-4">⭐</div>
          <p class="text-gray-400 text-lg mb-6">Aucun avis pour le moment.</p>
          <router-link 
            to="/reviews" 
            class="inline-block px-8 py-3 bg-gradient-to-r from-orange-500 to-red-500 text-white rounded-full font-semibold hover:from-orange-600 hover:to-red-600 transition-all duration-300 transform hover:scale-105"
          >
            Soyez le premier à laisser un avis
          </router-link>
        </div>
        
        <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
          <div 
            v-for="review in appReviews.slice(0, 6)" 
            :key="review.id" 
            class="group bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/20 hover:bg-white/20 transition-all duration-500 transform hover:-translate-y-2"
          >
            <div class="flex items-center space-x-4 mb-4">
              <div class="w-12 h-12 bg-gradient-to-br from-orange-500 to-red-500 rounded-full flex items-center justify-center">
                <span class="text-white font-bold text-lg">
                  {{ review.user?.name?.charAt(0).toUpperCase() || 'U' }}
                </span>
              </div>
              <div>
                <h3 class="font-bold text-white">{{ review.user?.name || 'Utilisateur' }}</h3>
                <p class="text-sm text-gray-400">{{ formatDate(review.created_at) }}</p>
        </div>
      </div>
            
            <div class="flex items-center space-x-1 mb-4">
              <span v-for="star in 5" :key="star" class="text-xl">
                <span v-if="star <= review.rating" class="text-yellow-400">★</span>
                <span v-else class="text-gray-600">★</span>
              </span>
            </div>
            
            <div v-if="review.comment" class="text-gray-300 leading-relaxed">
              <p class="italic">"{{ review.comment }}"</p>
            </div>
          </div>
        </div>
        
        <div v-if="appReviews.length > 6" class="text-center mt-12">
          <router-link 
            to="/reviews" 
            class="inline-block px-8 py-3 border-2 border-orange-500 text-orange-400 rounded-full font-semibold hover:bg-orange-500 hover:text-white transition-all duration-300"
          >
            Voir tous les avis
          </router-link>
        </div>
      </div>
    </section>

    <!-- Footer -->
    <footer class="py-12 bg-black text-center">
      <div class="max-w-4xl mx-auto px-4">
        <div class="mb-6">
          <img src="/src/assets/images/Five_city_logo-modified_2.png" alt="Five City Sports" class="w-16 h-16 mx-auto mb-4" />
        </div>
        <p class="text-gray-400 text-lg">
          © {{ new Date().getFullYear() }}
          <span class="text-orange-500 font-semibold">FIVE CITY SPORTS</span> —
          L'excellence sportive au Togo
        </p>
      </div>
    </footer>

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

<style scoped>
/* Animations personnalisées */
@keyframes float {
  0%, 100% { transform: translateY(0px); }
  50% { transform: translateY(-20px); }
}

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

@keyframes slideInLeft {
  from {
    opacity: 0;
    transform: translateX(-50px);
  }
  to {
    opacity: 1;
    transform: translateX(0);
  }
}

@keyframes slideInRight {
  from {
    opacity: 0;
    transform: translateX(50px);
  }
  to {
    opacity: 1;
    transform: translateX(0);
  }
}

/* Classes d'animation */
.animate-float {
  animation: float 6s ease-in-out infinite;
}

.animate-fade-in-up {
  animation: fadeInUp 0.4s ease-out;
}

.animate-slide-in-left {
  animation: slideInLeft 0.8s ease-out;
}

.animate-slide-in-right {
  animation: slideInRight 0.8s ease-out;
}

/* Effets de hover avancés */
.group:hover .group-hover\:scale-110 {
  transform: scale(1.1);
}

.group:hover .group-hover\:opacity-100 {
  opacity: 1;
}

/* Glassmorphism */
.backdrop-blur-sm {
  backdrop-filter: blur(8px);
}

/* Gradients personnalisés */
.bg-gradient-to-r.from-orange-500.to-red-500 {
  background: linear-gradient(135deg, #f97316 0%, #ef4444 100%);
}

.bg-gradient-to-r.from-orange-400.to-red-500 {
  background: linear-gradient(135deg, #fb923c 0%, #ef4444 100%);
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

.duration-300 {
  transition-duration: 300ms;
}

.duration-500 {
  transition-duration: 500ms;
}

/* Effets de texte */
.bg-clip-text {
  -webkit-background-clip: text;
  background-clip: text;
}

/* Responsive design amélioré */
@media (max-width: 768px) {
  .text-5xl {
    font-size: 3rem;
  }
  
  .text-7xl {
    font-size: 4rem;
  }
}

/* Lightbox amélioré */
.fixed {
  z-index: 1000;
}

/* Scrollbar personnalisée */
::-webkit-scrollbar {
  width: 8px;
}

::-webkit-scrollbar-track {
  background: #1f2937;
}

::-webkit-scrollbar-thumb {
  background: linear-gradient(135deg, #f97316, #ef4444);
  border-radius: 4px;
}

::-webkit-scrollbar-thumb:hover {
  background: linear-gradient(135deg, #ea580c, #dc2626);
}

/* Effets de focus pour l'accessibilité */
button:focus,
a:focus {
  outline: 2px solid #f97316;
  outline-offset: 2px;
}

/* Animations d'entrée pour les sections */
section {
  opacity: 0;
  animation: fadeInUp 0.5s ease-out forwards;
}

section:nth-child(2) {
  animation-delay: 0.2s;
}

section:nth-child(3) {
  animation-delay: 0.4s;
}

section:nth-child(4) {
  animation-delay: 0.6s;
}

/* Effets de parallax subtils */
.parallax-bg {
  transform: translateZ(0);
  will-change: transform;
}

/* Optimisations de performance */
* {
  will-change: auto;
}

.group:hover * {
  will-change: transform, opacity;
}

/* Effets de loading */
.loading-shimmer {
  background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
  background-size: 200% 100%;
  animation: shimmer 1.5s infinite;
}

@keyframes shimmer {
  0% { background-position: -200% 0; }
  100% { background-position: 200% 0; }
}
</style>
