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
            Dashboard <span class="bg-gradient-to-r from-orange-300 to-red-300 bg-clip-text text-transparent">Client</span>
          </h1>
          <p class="text-xl text-gray-300 max-w-2xl mx-auto leading-relaxed">
            Gérez vos réservations et suivez vos activités sportives
          </p>
        </div>

        <!-- Loading state -->
        <div v-if="loading" class="text-center py-20">
          <div class="inline-block animate-spin rounded-full h-16 w-16 border-b-2 border-orange-500 mb-4"></div>
          <p class="text-gray-300 text-lg font-medium">Chargement de votre dashboard...</p>
        </div>

        <!-- Contenu du dashboard -->
        <div v-else class="animate-fade-in-up">
          <!-- Statistiques principales -->
          <div class="grid grid-cols-1 md:grid-cols-5 gap-6 mb-12">
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-6 border border-white/20 shadow-2xl text-center hover:bg-white/20 transition-all duration-300">
              <div class="text-4xl font-bold text-orange-400 mb-2">{{ reservations.length }}</div>
              <div class="text-gray-300 font-semibold">Réservations totales</div>
            </div>
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-6 border border-white/20 shadow-2xl text-center hover:bg-white/20 transition-all duration-300">
              <div class="text-4xl font-bold text-green-400 mb-2">{{ reservationsAVenir.length }}</div>
              <div class="text-gray-300 font-semibold">À venir</div>
            </div>
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-6 border border-white/20 shadow-2xl text-center hover:bg-white/20 transition-all duration-300">
              <div class="text-4xl font-bold text-purple-400 mb-2">{{ avis.length }}</div>
              <div class="text-gray-300 font-semibold">Avis laissés</div>
            </div>
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-6 border border-white/20 shadow-2xl text-center hover:bg-white/20 transition-all duration-300">
              <div class="text-4xl font-bold text-yellow-400 mb-2">{{ annulees }}</div>
              <div class="text-gray-300 font-semibold">Annulées</div>
            </div>
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-6 border border-white/20 shadow-2xl text-center hover:bg-white/20 transition-all duration-300">
              <div class="text-4xl font-bold text-gray-300 mb-2">{{ terminees }}</div>
              <div class="text-gray-300 font-semibold">Terminées</div>
            </div>
          </div>

          <!-- Informations financières -->
          <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-8 border border-white/20 shadow-2xl">
              <h2 class="text-2xl font-bold text-white mb-4">Montant total dépensé</h2>
              <div class="text-4xl font-bold text-orange-400">{{ totalDepense }} FCFA</div>
            </div>
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-8 border border-white/20 shadow-2xl">
              <h2 class="text-2xl font-bold text-white mb-4">Messages envoyés</h2>
              <div class="text-4xl font-bold text-blue-400">{{ nbMessages }}</div>
            </div>
          </div>

          <!-- Prochaine réservation -->
          <div class="bg-white/10 backdrop-blur-md rounded-2xl p-8 border border-white/20 shadow-2xl mb-12">
            <h2 class="text-2xl font-bold text-white mb-6">Prochaine réservation</h2>
            <div v-if="!prochaine" class="text-center py-8">
              <div class="text-gray-400 text-6xl mb-4">🏟️</div>
              <p class="text-gray-300 text-lg">Aucune réservation à venir.</p>
            </div>
            <div v-else class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
              <div class="flex-1">
                <div class="text-2xl font-bold text-white mb-2">{{ prochaine.terrain?.name || '-' }}</div>
                <div class="text-gray-300 mb-2">{{ formatDate(prochaine.date) }} • {{ formatTime(prochaine.start_time) }} - {{ formatTime(prochaine.end_time) }}</div>
                <div class="text-white">
                  Statut : <span :class="statusClass(prochaine.status)">{{ prochaine.status }}</span>
                </div>
              </div>
              <div class="flex gap-3">
                <router-link v-if="prochaine.status === 'approuvée'" 
                  :to="`/client/reservations?openPay=${prochaine.id}`" 
                  class="px-6 py-3 bg-gradient-to-r from-purple-500 to-pink-500 text-white rounded-xl font-semibold hover:from-purple-600 hover:to-pink-600 transition-all duration-300">
                  Payer maintenant
                </router-link>
                <router-link v-else-if="prochaine.status === 'en négociation'" 
                  :to="`/client/reservations?openChat=${prochaine.id}`" 
                  class="px-6 py-3 bg-gradient-to-r from-blue-500 to-cyan-500 text-white rounded-xl font-semibold hover:from-blue-600 hover:to-cyan-600 transition-all duration-300">
                  Ouvrir la messagerie
                </router-link>
                <router-link v-else-if="prochaine.status === 'payée'" 
                  :to="`/client/reservations?highlight=${prochaine.id}`" 
                  class="px-6 py-3 bg-gradient-to-r from-emerald-500 to-teal-500 text-white rounded-xl font-semibold hover:from-emerald-600 hover:to-teal-600 transition-all duration-300">
                  Voir le reçu
                </router-link>
                <router-link 
                  :to="`/terrains/${prochaine.terrain?.id}`" 
                  class="px-6 py-3 bg-gradient-to-r from-orange-500 to-red-500 text-white rounded-xl font-semibold hover:from-orange-600 hover:to-red-600 transition-all duration-300">
                  Voir le terrain
                </router-link>
              </div>
            </div>
          </div>

          <!-- Dernières réservations -->
          <div class="bg-white/10 backdrop-blur-md rounded-2xl p-8 border border-white/20 shadow-2xl mb-12">
            <h2 class="text-2xl font-bold text-white mb-6">Dernières réservations</h2>
            <div v-if="reservations.length === 0" class="text-center py-8">
              <p class="text-gray-300 text-lg">Aucune réservation pour l'instant.</p>
            </div>
            <div v-else class="overflow-x-auto">
              <table class="w-full">
                <thead>
                  <tr class="border-b border-white/20">
                    <th class="py-4 px-6 text-left text-white font-bold">Terrain</th>
                    <th class="py-4 px-6 text-left text-white font-bold">Date</th>
                    <th class="py-4 px-6 text-left text-white font-bold">Statut</th>
                    <th class="py-4 px-6 text-left text-white font-bold">Prix</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="r in reservations.slice(0,5)" :key="r.id" class="border-b border-white/10 hover:bg-white/5 transition-all duration-300">
                    <td class="py-4 px-6 text-white">{{ r.terrain?.name || '-' }}</td>
                    <td class="py-4 px-6 text-gray-300">{{ formatDate(r.date) }}</td>
                    <td class="py-4 px-6">
                      <span :class="statusClass(r.status)">{{ r.status }}</span>
                    </td>
                    <td class="py-4 px-6 text-orange-400 font-semibold">{{ r.price }} FCFA</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <!-- Mes avis -->
          <div class="bg-white/10 backdrop-blur-md rounded-2xl p-8 border border-white/20 shadow-2xl mb-12">
            <h2 class="text-2xl font-bold text-white mb-6">Mes avis</h2>
            <div v-if="avis.length === 0" class="text-center py-8">
              <p class="text-gray-300 text-lg">Aucun avis laissé pour l'instant.</p>
            </div>
            <div v-else class="space-y-4">
              <div v-for="a in avis.slice(0,3)" :key="a.id" class="bg-white/10 backdrop-blur-md rounded-xl p-6 border border-white/10 hover:bg-white/20 transition-all duration-300">
                <div class="font-bold text-white text-lg mb-2">{{ a.terrain?.name || '-' }}</div>
                <div class="text-gray-400 text-sm mb-3">{{ formatDate(a.created_at) }}</div>
                <div class="text-gray-300">{{ a.comment }}</div>
              </div>
            </div>
          </div>

          <!-- Historique de paiement -->
          <div class="bg-white/10 backdrop-blur-md rounded-2xl p-8 border border-white/20 shadow-2xl mb-12">
            <h2 class="text-2xl font-bold text-white mb-6">Historique de paiement</h2>
            <div v-if="paiements.length === 0" class="text-center py-8">
              <p class="text-gray-300 text-lg">Aucun paiement enregistré.</p>
            </div>
            <div v-else class="overflow-x-auto">
              <table class="w-full">
                <thead>
                  <tr class="border-b border-white/20">
                    <th class="py-4 px-6 text-left text-white font-bold">Terrain</th>
                    <th class="py-4 px-6 text-left text-white font-bold">Date</th>
                    <th class="py-4 px-6 text-left text-white font-bold">Heure</th>
                    <th class="py-4 px-6 text-left text-white font-bold">Montant</th>
                    <th class="py-4 px-6 text-left text-white font-bold">Statut</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="p in paiements" :key="p.id" class="border-b border-white/10 hover:bg-white/5 transition-all duration-300">
                    <td class="py-4 px-6 text-white">{{ p.terrain?.name || '-' }}</td>
                    <td class="py-4 px-6 text-gray-300">{{ formatDate(p.date) }}</td>
                    <td class="py-4 px-6 text-gray-300">{{ formatTime(p.start_time) }} - {{ formatTime(p.end_time) }}</td>
                    <td class="py-4 px-6 text-orange-400 font-semibold">{{ p.price }} FCFA</td>
                    <td class="py-4 px-6">
                      <span :class="statusClass(p.status)">{{ p.status }}</span>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <!-- Actions rapides -->
          <div class="flex flex-wrap gap-4 justify-center">
            <router-link 
              to="/client/reservations" 
              class="px-8 py-4 bg-gradient-to-r from-blue-500 to-purple-500 text-white rounded-xl font-semibold hover:from-blue-600 hover:to-purple-600 transition-all duration-300 transform hover:scale-105"
            >
              Mes réservations
            </router-link>
            <router-link 
              to="/terrains" 
              class="px-8 py-4 bg-gradient-to-r from-green-500 to-emerald-500 text-white rounded-xl font-semibold hover:from-green-600 hover:to-emerald-600 transition-all duration-300 transform hover:scale-105"
            >
              Réserver un terrain
            </router-link>
            <router-link 
              to="/client/subscriptions" 
              class="px-8 py-4 bg-gradient-to-r from-orange-500 to-red-500 text-white rounded-xl font-semibold hover:from-orange-600 hover:to-red-600 transition-all duration-300 transform hover:scale-105"
            >
              Abonnement mensuel
            </router-link>
            <router-link 
              to="/reviews" 
              class="px-8 py-4 bg-gradient-to-r from-purple-500 to-pink-500 text-white rounded-xl font-semibold hover:from-purple-600 hover:to-pink-600 transition-all duration-300 transform hover:scale-105"
            >
              Avis Application
            </router-link>
            <router-link 
              to="/profile" 
              class="px-8 py-4 bg-gradient-to-r from-gray-600 to-gray-700 text-white rounded-xl font-semibold hover:from-gray-700 hover:to-gray-800 transition-all duration-300 transform hover:scale-105"
            >
              Profil
            </router-link>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import api from '@/plugins/axios';
import { useUserStore } from '@/store/user';

const userStore = useUserStore();
const reservations = ref([]);
const avis = ref([]);
const annulees = ref(0);
const terminees = ref(0);
const totalDepense = ref(0);
const prochaine = ref(null);
const nbMessages = ref(0);
const paiements = ref([]);
const notifications = ref([]);
const loading = ref(true);

onMounted(async () => {
  loading.value = true;
  try {
    const [dashboardRes, notifRes] = await Promise.all([
      api.get('/dashboard/client'),
      api.get('/notifications'),
    ]);
    const res = dashboardRes.data;
    reservations.value = res.reservations || [];
    avis.value = res.avis || [];
    annulees.value = res.annulees || 0;
    terminees.value = res.terminees || 0;
    totalDepense.value = res.total_depense || 0;
    prochaine.value = res.prochaine || null;
    nbMessages.value = res.nb_messages || 0;
    paiements.value = res.paiements || [];
    notifications.value = notifRes.data || [];
  } catch (e) {
    reservations.value = [];
    avis.value = [];
    annulees.value = 0;
    terminees.value = 0;
    totalDepense.value = 0;
    prochaine.value = null;
    nbMessages.value = 0;
    paiements.value = [];
    notifications.value = [];
  } finally {
    loading.value = false;
  }
});

const reservationsAVenir = computed(() =>
  reservations.value.filter(r => {
    const now = new Date();
    const date = new Date(r.date);
    return date >= now && ['approuvée', 'payée'].includes(r.status || '');
  })
);

function formatDate(dateStr) {
  if (!dateStr) return '-';
  const d = new Date(dateStr);
  return d.toLocaleDateString('fr-FR', { year: 'numeric', month: 'short', day: 'numeric' });
}

function formatTime(timeStr) {
  if (!timeStr) return '-';
  // Format HH:mm:ss or HH:mm
  return timeStr.slice(0, 5);
}

function statusClass(status) {
  if (!status) return 'text-gray-500';
  if (status === 'approuvée' || status === 'payée') return 'text-green-400 font-semibold';
  if (status === 'en attente') return 'text-yellow-400 font-semibold';
  if (status === 'en négociation') return 'text-blue-400 font-semibold';
  if (status === 'annulée') return 'text-red-400 font-semibold';
  if (status === 'terminée') return 'text-purple-400 font-semibold';
  return 'text-gray-300';
}

async function deleteNotification(id) {
  try {
    await api.delete(`/notifications/${id}`);
    notifications.value = notifications.value.filter(n => n.id !== id);
  } catch (e) {
    // Optionnel : afficher une erreur
  }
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

/* Classes d'animation */
.animate-fade-in-up {
  animation: fadeInUp 0.4s ease-out forwards;
}

/* Glassmorphism */
.backdrop-blur-md {
  backdrop-filter: blur(12px);
  -webkit-backdrop-filter: blur(12px);
}

/* Gradients personnalisés */
.bg-gradient-to-r.from-orange-500.to-red-500 {
  background: linear-gradient(135deg, #f97316 0%, #ef4444 100%);
}

.bg-gradient-to-r.from-orange-400.to-red-400 {
  background: linear-gradient(135deg, #fb923c 0%, #f87171 100%);
}

.bg-gradient-to-r.from-blue-500.to-purple-500 {
  background: linear-gradient(135deg, #3b82f6 0%, #a855f7 100%);
}

.bg-gradient-to-r.from-green-500.to-emerald-500 {
  background: linear-gradient(135deg, #10b981 0%, #059669 100%);
}

.bg-gradient-to-r.from-purple-500.to-pink-500 {
  background: linear-gradient(135deg, #a855f7 0%, #ec4899 100%);
}

/* Ombres personnalisées */
.shadow-2xl {
  box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
}

/* Transitions fluides */
.transition-all {
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.transition-transform {
  transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

/* Effets de texte */
.bg-clip-text {
  -webkit-background-clip: text;
  background-clip: text;
}

.drop-shadow-2xl {
  filter: drop-shadow(0 25px 25px rgba(0, 0, 0, 0.15));
}

/* Hover effects */
.hover\:scale-105:hover {
  transform: scale(1.05);
}

.hover\:bg-white\/20:hover {
  background-color: rgba(255, 255, 255, 0.2);
}

.hover\:bg-white\/5:hover {
  background-color: rgba(255, 255, 255, 0.05);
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

/* Border effects */
.border-white\/20 {
  border-color: rgba(255, 255, 255, 0.2);
}

.border-white\/10 {
  border-color: rgba(255, 255, 255, 0.1);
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

/* Responsive design */
@media (max-width: 768px) {
  .text-5xl {
    font-size: 3rem;
  }
  
  .text-6xl {
    font-size: 3.5rem;
  }
}

/* Z-index management */
.z-10 {
  z-index: 10;
}

.z-50 {
  z-index: 50;
}

/* Optimisations de performance */
* {
  will-change: auto;
}

.hover\:bg-white\/20:hover {
  will-change: background-color;
}

/* Animations d'entrée pour les sections */
.animate-fade-in-up:nth-child(1) { animation-delay: 0.1s; }
.animate-fade-in-up:nth-child(2) { animation-delay: 0.2s; }
.animate-fade-in-up:nth-child(3) { animation-delay: 0.3s; }
</style> 