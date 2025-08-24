<template>
  <div class="min-h-screen bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900">
    <!-- Background animé -->
    <div class="absolute inset-0">
      <div class="absolute inset-0 bg-gradient-to-r from-orange-500/10 to-red-500/10"></div>
      <div class="absolute inset-0 bg-cover bg-center opacity-10" :style="{ backgroundImage: `url(${imgTete})` }"></div>
      <div class="absolute inset-0 bg-black/20"></div>
    </div>

    <!-- Contenu principal -->
    <div class="relative z-10 py-20 px-4">
      <div class="max-w-7xl mx-auto">
        <!-- Loading state -->
        <div v-if="loading" class="text-center py-20">
          <div class="inline-block animate-spin rounded-full h-16 w-16 border-b-2 border-orange-500 mb-4"></div>
          <p class="text-gray-300 text-lg font-medium">Chargement du terrain...</p>
        </div>

        <!-- Error state -->
        <div v-else-if="!terrain" class="text-center py-20">
          <div class="text-gray-400 text-8xl mb-6">🏟️</div>
          <h3 class="text-2xl font-bold text-white mb-4">Terrain introuvable</h3>
          <p class="text-gray-400 text-lg">Le terrain que vous recherchez n'existe pas ou a été supprimé.</p>
          <router-link to="/terrains" class="inline-block mt-6 px-8 py-3 bg-gradient-to-r from-orange-500 to-red-500 text-white rounded-xl font-semibold hover:from-orange-600 hover:to-red-600 transition-all duration-300">
            Retour aux terrains
          </router-link>
        </div>

        <!-- Contenu du terrain -->
        <div v-else class="animate-fade-in-up">
          <!-- Header du terrain -->
          <div class="mb-12">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
              <!-- Image principale -->
              <div class="lg:col-span-1">
                <div class="relative overflow-hidden rounded-2xl shadow-2xl">
                  <img 
                    :src="terrain.images_urls?.[0] || defaultImage" 
                    alt="Photo du terrain" 
                    class="w-full h-80 lg:h-96 object-cover transition-transform duration-500 hover:scale-105"
                    @error="handleImageError"
                  />
                  <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                  
                  <!-- Badge de statut -->
                  <div class="absolute top-4 right-4 px-4 py-2 rounded-full text-sm font-semibold shadow-lg"
                       :class="terrain.is_available ? 'bg-gradient-to-r from-green-500 to-emerald-500 text-white' : 'bg-gray-300 text-gray-700'">
                    {{ terrain.is_available ? 'Disponible' : 'Indisponible' }}
                  </div>
                </div>
              </div>

              <!-- Informations du terrain -->
              <div class="lg:col-span-2 space-y-6">
                <div>
                  <h1 class="text-4xl lg:text-5xl font-black text-white mb-4 drop-shadow-2xl">
                    {{ terrain.name }}
                  </h1>
                  <div class="flex items-center text-gray-300 mb-4">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                      <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd" />
                    </svg>
                    <span class="text-lg font-semibold">{{ terrain.location?.name }}</span>
                  </div>
                  <p class="text-gray-300 text-lg leading-relaxed whitespace-pre-wrap">{{ terrain.description }}</p>
                </div>

                <!-- Prix avec design moderne -->
                <div class="bg-white/10 backdrop-blur-md rounded-2xl p-6 border border-white/20">
                  <h3 class="text-xl font-bold text-white mb-4">Tarifs</h3>
                  <div class="grid grid-cols-2 gap-4">
                    <div class="text-center p-4 bg-gradient-to-r from-orange-500/20 to-red-500/20 rounded-xl">
                      <div class="text-2xl font-bold text-orange-400">{{ terrain.day_price }}</div>
                      <div class="text-gray-300 text-sm">FCFA / Jour</div>
                    </div>
                    <div class="text-center p-4 bg-gradient-to-r from-orange-500/20 to-red-500/20 rounded-xl">
                      <div class="text-2xl font-bold text-orange-400">{{ terrain.night_price }}</div>
                      <div class="text-gray-300 text-sm">FCFA / Nuit</div>
                    </div>
                  </div>
                </div>

                <!-- Statistiques des avis -->
                <div v-if="reviews.length > 0" class="bg-white/10 backdrop-blur-md rounded-2xl p-6 border border-white/20">
                  <h3 class="text-xl font-bold text-white mb-4">Avis clients</h3>
                  <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="text-center">
                      <div class="text-2xl font-bold text-orange-400">{{ reviews.length }}</div>
                      <div class="text-gray-300 text-sm">Avis totaux</div>
                    </div>
                    <div class="text-center">
                      <div class="text-2xl font-bold text-orange-400">{{ averageRating.toFixed(1) }}</div>
                      <div class="text-gray-300 text-sm">Note moyenne</div>
                    </div>
                    <div class="text-center">
                      <div class="flex justify-center items-center space-x-1 mb-1">
                        <div v-for="star in 5" :key="star" class="text-lg">
                          <span v-if="star <= Math.round(averageRating)" class="text-yellow-400">★</span>
                          <span v-else class="text-gray-500">★</span>
                        </div>
                      </div>
                      <div class="text-gray-300 text-sm">Note globale</div>
                    </div>
                    <div class="text-center">
                      <div class="text-2xl font-bold text-orange-400">{{ ratingDistribution[5] || 0 }}</div>
                      <div class="text-gray-300 text-sm">5 étoiles</div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Formulaire de réservation -->
          <div class="mb-12" v-if="terrain.is_available">
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-8 border border-white/20 shadow-2xl">
              <h2 class="text-2xl font-bold text-white mb-6">Réserver ce terrain</h2>
              <div class="max-w-8xl">
                <ReservationForm :terrain="terrain" />
              </div>
            </div>
          </div>
          <div v-else class="mb-12">
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-8 border border-white/20 shadow-2xl text-center">
              <h2 class="text-2xl font-bold text-white mb-2">Ce terrain est momentanément indisponible</h2>
              <p class="text-gray-300">Veuillez consulter nos autres terrains disponibles.</p>
              <router-link to="/terrains" class="inline-block mt-4 px-6 py-3 bg-gradient-to-r from-orange-500 to-red-500 text-white rounded-xl font-semibold hover:from-orange-600 hover:to-red-600 transition-all duration-300">Voir tous les terrains</router-link>
            </div>
          </div>

          <!-- Section des avis -->
          <div class="bg-white/10 backdrop-blur-md rounded-2xl p-8 border border-white/20 shadow-2xl">
            <h2 class="text-2xl font-bold text-white mb-6">Avis des clients</h2>
            
            <!-- Empty state -->
            <div v-if="reviews.length === 0" class="text-center py-12">
              <div class="text-gray-400 text-6xl mb-4">⭐</div>
              <h3 class="text-xl font-bold text-white mb-2">Aucun avis pour ce terrain</h3>
              <p class="text-gray-400">Soyez le premier à laisser un avis après votre réservation !</p>
            </div>
            
            <!-- Liste des avis -->
            <div v-else class="space-y-6">
              <div 
                v-for="review in reviews" 
                :key="review.id" 
                class="bg-white/10 backdrop-blur-md rounded-xl p-6 border border-white/10 hover:bg-white/20 transition-all duration-300"
              >
                <div class="flex items-start justify-between mb-4">
                  <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-gradient-to-r from-orange-500 to-red-500 rounded-full flex items-center justify-center">
                      <span class="text-white font-bold text-lg">
                        {{ review.user?.name?.charAt(0).toUpperCase() || 'U' }}
                      </span>
                    </div>
                    <div>
                      <h3 class="font-bold text-white">{{ review.user?.name || 'Utilisateur' }}</h3>
                      <p class="text-sm text-gray-400">{{ formatDate(review.created_at) }}</p>
                    </div>
                  </div>
                  <div class="flex items-center space-x-1">
                    <span v-for="star in 5" :key="star" class="text-xl">
                      <span v-if="star <= review.rating" class="text-yellow-400">★</span>
                      <span v-else class="text-gray-500">★</span>
                    </span>
                  </div>
                </div>
                
                <div v-if="review.comment" class="text-gray-300 leading-relaxed">
                  <p class="italic">"{{ review.comment }}"</p>
          </div>
        </div>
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
import imgTete from '@/assets/images/0603889249631-web-tete.jpg';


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
@media (max-width: 1024px) {
  .text-4xl {
    font-size: 2.5rem;
  }
  
  .text-5xl {
    font-size: 3rem;
  }
}

@media (max-width: 768px) {
  .text-4xl {
    font-size: 2rem;
  }
  
  .text-5xl {
    font-size: 2.5rem;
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

.hover\:from-orange-600:hover {
  background: linear-gradient(135deg, #ea580c 0%, #dc2626 100%);
}

.hover\:to-red-600:hover {
  background: linear-gradient(135deg, #ea580c 0%, #dc2626 100%);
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

.bg-white\/20 {
  background-color: rgba(255, 255, 255, 0.2);
}

.bg-black\/20 {
  background-color: rgba(0, 0, 0, 0.2);
}

.bg-black\/50 {
  background-color: rgba(0, 0, 0, 0.5);
}

.bg-black\/90 {
  background-color: rgba(0, 0, 0, 0.9);
}

/* Border effects */
.border-white\/20 {
  border-color: rgba(255, 255, 255, 0.2);
}

.border-white\/10 {
  border-color: rgba(255, 255, 255, 0.1);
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

.hover\:bg-white\/20:hover {
  background-color: rgba(255, 255, 255, 0.2);
}

/* Animations d'entrée pour les sections */
.animate-fade-in-up > * {
  animation: fadeInUp 0.4s ease-out forwards;
}

.animate-fade-in-up > *:nth-child(1) { animation-delay: 0.1s; }
.animate-fade-in-up > *:nth-child(2) { animation-delay: 0.2s; }
.animate-fade-in-up > *:nth-child(3) { animation-delay: 0.3s; }

/* Effets de glassmorphism avancés */
.backdrop-blur-md {
  backdrop-filter: blur(12px);
  -webkit-backdrop-filter: blur(12px);
}

/* Gradients pour les prix */
.bg-gradient-to-r.from-orange-500\/20.to-red-500\/20 {
  background: linear-gradient(135deg, rgba(249, 115, 22, 0.2) 0%, rgba(239, 68, 68, 0.2) 100%);
}

/* Effets de survol pour les cartes d'avis */
.hover\:bg-white\/20:hover {
  background-color: rgba(255, 255, 255, 0.2);
}

/* Animations pour les étoiles */
.text-yellow-400 {
  animation: starGlow 2s ease-in-out infinite alternate;
}

@keyframes starGlow {
  from {
    text-shadow: 0 0 5px rgba(251, 191, 36, 0.5);
  }
  to {
    text-shadow: 0 0 15px rgba(251, 191, 36, 0.8);
  }
}

/* Responsive pour les grilles */
@media (max-width: 640px) {
  .grid-cols-2 {
    grid-template-columns: repeat(1, minmax(0, 1fr));
  }
  
  .lg\:grid-cols-4 {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
}

/* Effets de parallaxe subtils */
.relative {
  transform: translateZ(0);
}

/* Optimisations pour les images */
img {
  image-rendering: -webkit-optimize-contrast;
  image-rendering: crisp-edges;
}

/* Effets de focus améliorés */
.focus\:outline-none:focus {
  outline: none;
}

.focus\:ring-2:focus {
  box-shadow: 0 0 0 2px rgba(249, 115, 22, 0.5);
}

/* Animations de chargement */
@keyframes pulse {
  0%, 100% {
    opacity: 1;
  }
  50% {
    opacity: 0.5;
  }
}

.animate-pulse {
  animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}
</style> 