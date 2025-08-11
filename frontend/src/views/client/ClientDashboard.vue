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
          <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-6 border border-white/20 shadow-2xl text-center hover:bg-white/20 transition-all duration-300">
              <div class="text-4xl font-bold text-orange-400 mb-2">{{ totalReservations }}</div>
              <div class="text-gray-300 font-semibold">Total</div>
            </div>
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-6 border border-white/20 shadow-2xl text-center hover:bg-white/20 transition-all duration-300">
              <div class="text-4xl font-bold text-green-400 mb-2">{{ aVenir }}</div>
              <div class="text-gray-300 font-semibold">À venir</div>
            </div>
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-6 border border-white/20 shadow-2xl text-center hover:bg-white/20 transition-all duration-300">
              <div class="text-4xl font-bold text-purple-400 mb-2">{{ terminees }}</div>
              <div class="text-gray-300 font-semibold">Terminées</div>
            </div>
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-6 border border-white/20 shadow-2xl text-center hover:bg-white/20 transition-all duration-300">
              <div class="text-4xl font-bold text-blue-400 mb-2">{{ tauxReussite }}%</div>
              <div class="text-gray-300 font-semibold">Taux réussite</div>
            </div>
          </div>

          <!-- Statistiques détaillées par statut -->
          <div class="grid grid-cols-1 md:grid-cols-7 gap-4 mb-8">
            <div class="bg-white/5 backdrop-blur-md rounded-xl p-4 border border-white/10 text-center hover:bg-white/10 transition-all duration-300">
              <div class="text-2xl font-bold text-yellow-400 mb-1">{{ enAttente }}</div>
              <div class="text-gray-400 text-sm">En attente</div>
            </div>
            <div class="bg-white/5 backdrop-blur-md rounded-xl p-4 border border-white/10 text-center hover:bg-white/10 transition-all duration-300">
              <div class="text-2xl font-bold text-blue-400 mb-1">{{ approuvees }}</div>
              <div class="text-gray-400 text-sm">Approuvées</div>
            </div>
            <div class="bg-white/5 backdrop-blur-md rounded-xl p-4 border border-white/10 text-center hover:bg-white/10 transition-all duration-300">
              <div class="text-2xl font-bold text-emerald-400 mb-1">{{ payees }}</div>
              <div class="text-gray-400 text-sm">Payées</div>
            </div>
            <div class="bg-white/5 backdrop-blur-md rounded-xl p-4 border border-white/10 text-center hover:bg-white/10 transition-all duration-300">
              <div class="text-2xl font-bold text-purple-400 mb-1">{{ terminees }}</div>
              <div class="text-gray-400 text-sm">Terminées</div>
            </div>
            <div class="bg-white/5 backdrop-blur-md rounded-xl p-4 border border-white/10 text-center hover:bg-white/10 transition-all duration-300">
              <div class="text-2xl font-bold text-cyan-400 mb-1">{{ enNegociation }}</div>
              <div class="text-gray-400 text-sm">Négociation</div>
            </div>
            <div class="bg-white/5 backdrop-blur-md rounded-xl p-4 border border-white/10 text-center hover:bg-white/10 transition-all duration-300">
              <div class="text-2xl font-bold text-red-400 mb-1">{{ rejetees }}</div>
              <div class="text-gray-400 text-sm">Rejetées</div>
            </div>
            <div class="bg-white/5 backdrop-blur-md rounded-xl p-4 border border-white/10 text-center hover:bg-white/10 transition-all duration-300">
              <div class="text-2xl font-bold text-gray-400 mb-1">{{ annulees }}</div>
              <div class="text-gray-400 text-sm">Annulées</div>
            </div>
          </div>

          <!-- Informations financières -->
          <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-6 border border-white/20 shadow-2xl">
              <h3 class="text-lg font-bold text-white mb-2">Total dépensé</h3>
              <div class="text-3xl font-bold text-orange-400">{{ totalDepensePayee }} FCFA</div>
              <div class="text-gray-400 text-sm mt-1">Réservations terminées et payées</div>
            </div>
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-6 border border-white/20 shadow-2xl">
              <h3 class="text-lg font-bold text-white mb-2">En cours</h3>
              <div class="text-3xl font-bold text-blue-400">{{ totalDepenseEnCours }} FCFA</div>
              <div class="text-gray-400 text-sm mt-1">Approuvées et en négociation</div>
            </div>
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-6 border border-white/20 shadow-2xl">
              <h3 class="text-lg font-bold text-white mb-2">Moyenne</h3>
              <div class="text-3xl font-bold text-emerald-400">{{ moyenneParReservation }} FCFA</div>
              <div class="text-gray-400 text-sm mt-1">Par réservation</div>
            </div>
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-6 border border-white/20 shadow-2xl">
              <h3 class="text-lg font-bold text-white mb-2">Messages</h3>
              <div class="text-3xl font-bold text-purple-400">{{ nbMessages }}</div>
              <div class="text-gray-400 text-sm mt-1">Envoyés</div>
            </div>
          </div>

          <!-- Prochaine réservation -->
          <div class="bg-white/10 backdrop-blur-md rounded-2xl p-8 border border-white/20 shadow-2xl mb-8">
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

          <!-- Statistiques avancées -->
          <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-gradient-to-br from-orange-500/20 to-red-500/20 backdrop-blur-md rounded-2xl p-6 border border-orange-500/30">
              <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-white">Réservations en cours</h3>
                <div class="text-2xl font-bold text-orange-400">{{ enAttente + approuvees + enNegociation }}</div>
              </div>
              <div class="space-y-2 text-sm text-gray-300">
                <div class="flex justify-between">
                  <span>En attente</span>
                  <span class="text-yellow-400">{{ enAttente }}</span>
                </div>
                <div class="flex justify-between">
                  <span>Approuvées</span>
                  <span class="text-blue-400">{{ approuvees }}</span>
                </div>
                <div class="flex justify-between">
                  <span>En négociation</span>
                  <span class="text-cyan-400">{{ enNegociation }}</span>
                </div>
              </div>
            </div>
            
            <div class="bg-gradient-to-br from-green-500/20 to-emerald-500/20 backdrop-blur-md rounded-2xl p-6 border border-green-500/30">
              <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-white">Réservations finalisées</h3>
                <div class="text-2xl font-bold text-green-400">{{ terminees + payees }}</div>
              </div>
              <div class="space-y-2 text-sm text-gray-300">
                <div class="flex justify-between">
                  <span>Payées</span>
                  <span class="text-emerald-400">{{ payees }}</span>
                </div>
                <div class="flex justify-between">
                  <span>Terminées</span>
                  <span class="text-purple-400">{{ terminees }}</span>
                </div>
              </div>
            </div>
            
            <div class="bg-gradient-to-br from-red-500/20 to-pink-500/20 backdrop-blur-md rounded-2xl p-6 border border-red-500/30">
              <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-white">Réservations annulées</h3>
                <div class="text-2xl font-bold text-red-400">{{ rejetees + annulees }}</div>
              </div>
              <div class="space-y-2 text-sm text-gray-300">
                <div class="flex justify-between">
                  <span>Rejetées</span>
                  <span class="text-red-400">{{ rejetees }}</span>
                </div>
                <div class="flex justify-between">
                  <span>Annulées</span>
                  <span class="text-pink-400">{{ annulees }}</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Dernières réservations -->
          <div class="bg-white/10 backdrop-blur-md rounded-2xl p-8 border border-white/20 shadow-2xl mb-12">
            <div class="flex items-center justify-between mb-6">
              <h2 class="text-2xl font-bold text-white">Dernières réservations</h2>
              <div class="text-gray-400 text-lg">{{ reservations.length }} réservations au total</div>
            </div>
            <div v-if="reservations.length === 0" class="text-center py-8">
              <p class="text-gray-300 text-lg">Aucune réservation pour l'instant.</p>
            </div>
            <div v-else class="overflow-x-auto">
              <table class="w-full">
                <thead>
                  <tr class="border-b border-white/20">
                    <th class="py-4 px-6 text-left text-white font-bold">Terrain</th>
                    <th class="py-4 px-6 text-left text-white font-bold">Date</th>
                    <th class="py-4 px-6 text-left text-white font-bold">Heure</th>
                    <th class="py-4 px-6 text-left text-white font-bold">Statut</th>
                    <th class="py-4 px-6 text-left text-white font-bold">Prix</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="r in reservations.slice(0,5)" :key="r.id" class="border-b border-white/10 hover:bg-white/5 transition-all duration-300">
                    <td class="py-4 px-6 text-white">{{ r.terrain?.name || '-' }}</td>
                    <td class="py-4 px-6 text-gray-300">{{ formatDate(r.date) }}</td>
                    <td class="py-4 px-6 text-gray-300">{{ formatTime(r.start_time) }} - {{ formatTime(r.end_time) }}</td>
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
            <div class="flex items-center justify-between mb-6">
              <h2 class="text-2xl font-bold text-white">Mes avis</h2>
              <div class="text-gray-400 text-lg">{{ avis.length }} avis laissés</div>
            </div>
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

          <!-- Historique des réservations terminées et payées -->
          <div class="bg-white/10 backdrop-blur-md rounded-2xl p-8 border border-white/20 shadow-2xl mb-12">
            <div class="flex items-center justify-between mb-6">
              <h2 class="text-2xl font-bold text-white">Historique des réservations terminées et payées</h2>
              <div class="text-gray-400 text-lg">{{ totalPaiements }} réservations au total</div>
            </div>
            
            <div v-if="paiements.length === 0" class="text-center py-8">
              <p class="text-gray-300 text-lg">Aucune réservation terminée ou payée pour l'instant.</p>
            </div>
            
            <div v-else>
              <!-- Tableau des réservations paginées -->
              <div class="overflow-x-auto mb-6">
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
                    <tr v-for="p in paiementsPagination" :key="p.id" class="border-b border-white/10 hover:bg-white/5 transition-all duration-300">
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
              
              <!-- Pagination -->
              <div v-if="paiementsPages > 1" class="flex items-center justify-center gap-4">
                <button 
                  @click="prevPaiementsPage" 
                  :disabled="currentPaiementsPage === 1"
                  class="px-4 py-2 bg-white/10 text-white rounded-lg hover:bg-white/20 transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed">
                  ← Précédent
                </button>
                
                <div class="text-gray-300">
                  Page {{ currentPaiementsPage }} sur {{ paiementsPages }}
                </div>
                
                <button 
                  @click="nextPaiementsPage" 
                  :disabled="currentPaiementsPage === paiementsPages"
                  class="px-4 py-2 bg-white/10 text-white rounded-lg hover:bg-white/20 transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed">
                  Suivant →
                </button>
              </div>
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
const totalReservations = ref(0);
const enAttente = ref(0);
const approuvees = ref(0);
const payees = ref(0);
const terminees = ref(0);
const enNegociation = ref(0);
const rejetees = ref(0);
const annulees = ref(0);
const totalDepensePayee = ref(0);
const totalDepenseEnCours = ref(0);
const moyenneParReservation = ref(0);
const prochaine = ref(null);
const aVenir = ref(0);
const tauxReussite = ref(0);
const nbMessages = ref(0);
const paiements = ref([]);
const totalPaiements = ref(0);
const paiementsPages = ref(0);
const currentPaiementsPage = ref(1);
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
    totalReservations.value = res.total_reservations || 0;
    enAttente.value = res.en_attente || 0;
    approuvees.value = res.approuvees || 0;
    payees.value = res.payees || 0;
    terminees.value = res.terminees || 0;
    enNegociation.value = res.en_negociation || 0;
    rejetees.value = res.rejetees || 0;
    annulees.value = res.annulees || 0;
    totalDepensePayee.value = res.total_depense_payee || 0;
    totalDepenseEnCours.value = res.total_depense_en_cours || 0;
    moyenneParReservation.value = res.moyenne_par_reservation || 0;
    prochaine.value = res.prochaine || null;
    aVenir.value = res.a_venir || 0;
    tauxReussite.value = res.taux_reussite || 0;
    nbMessages.value = res.nb_messages || 0;
    paiements.value = res.paiements || [];
    totalPaiements.value = res.total_paiements || 0;
    paiementsPages.value = res.paiements_pages || 0;
    currentPaiementsPage.value = 1; // Reset à la première page
    notifications.value = notifRes.data || [];
  } catch (e) {
    reservations.value = [];
    avis.value = [];
    totalReservations.value = 0;
    enAttente.value = 0;
    approuvees.value = 0;
    payees.value = 0;
    terminees.value = 0;
    enNegociation.value = 0;
    rejetees.value = 0;
    annulees.value = 0;
    totalDepensePayee.value = 0;
    totalDepenseEnCours.value = 0;
    moyenneParReservation.value = 0;
    prochaine.value = null;
    aVenir.value = 0;
    tauxReussite.value = 0;
    nbMessages.value = 0;
    paiements.value = [];
    totalPaiements.value = 0;
    paiementsPages.value = 0;
    currentPaiementsPage.value = 1;
    notifications.value = [];
  } finally {
    loading.value = false;
  }
});

const reservationsAVenir = computed(() => aVenir.value);

// Fonctions de pagination pour l'historique des paiements
function nextPaiementsPage() {
  if (currentPaiementsPage.value < paiementsPages.value) {
    currentPaiementsPage.value++;
  }
}

function prevPaiementsPage() {
  if (currentPaiementsPage.value > 1) {
    currentPaiementsPage.value--;
  }
}

// Réservations paginées pour l'historique
const paiementsPagination = computed(() => {
  const start = (currentPaiementsPage.value - 1) * 5;
  const end = start + 5;
  return paiements.value.slice(start, end);
});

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