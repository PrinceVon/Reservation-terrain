<template>
  <div class="min-h-screen bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900">
    <!-- Background animé -->
    <div class="absolute inset-0 pointer-events-none">
      <div class="absolute inset-0 bg-gradient-to-r from-orange-500/10 to-red-500/10"></div>
      <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?auto=format&fit=crop&w=1200&q=80')] bg-cover bg-center opacity-10"></div>
      <div class="absolute inset-0 bg-black/20"></div>
    </div>

    <!-- Contenu principal -->
    <div class="relative z-20 py-20 px-4">
      <div class="max-w-7xl mx-auto">
        <!-- Header spectaculaire -->
        <div class="text-center mb-16 animate-fade-in-up">
          <h1 class="text-5xl md:text-6xl font-black text-white mb-6 drop-shadow-2xl">
            Dashboard <span class="bg-gradient-to-r from-orange-300 to-red-300 bg-clip-text text-transparent">Superadmin</span>
          </h1>
          <p class="text-xl text-gray-300 max-w-2xl mx-auto leading-relaxed">
            Gérez l'ensemble de la plateforme et suivez les performances globales
          </p>
        </div>

        <!-- Loading state -->
        <div v-if="loading" class="text-center py-20">
          <div class="inline-block animate-spin rounded-full h-16 w-16 border-b-2 border-orange-500 mb-4"></div>
          <p class="text-gray-300 text-lg font-medium">Chargement des statistiques...</p>
        </div>

        <!-- Contenu du dashboard -->
        <div v-else class="animate-fade-in-up dashboard-content">
          <!-- Statistiques principales -->
          <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6 mb-12">
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-6 border border-white/20 shadow-2xl text-center hover:bg-white/20 transition-all duration-300">
              <div class="text-4xl font-bold text-orange-400 mb-2">{{ stats.total_reservations }}</div>
              <div class="text-gray-300 font-semibold">Réservations totales</div>
            </div>
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-6 border border-white/20 shadow-2xl text-center hover:bg-white/20 transition-all duration-300">
              <div class="text-4xl font-bold text-green-400 mb-2">{{ stats.total_ca?.toLocaleString() }} FCFA</div>
              <div class="text-gray-300 font-semibold">CA Total (sauf rejetées)</div>
            </div>
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-6 border border-white/20 shadow-2xl text-center hover:bg-white/20 transition-all duration-300">
              <div class="text-4xl font-bold text-blue-400 mb-2">{{ stats.ca_paye?.toLocaleString() }} FCFA</div>
              <div class="text-gray-300 font-semibold">CA Payé</div>
            </div>
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-6 border border-white/20 shadow-2xl text-center hover:bg-white/20 transition-all duration-300">
              <div class="text-4xl font-bold text-purple-400 mb-2">{{ stats.ca_approuve?.toLocaleString() }} FCFA</div>
              <div class="text-gray-300 font-semibold">CA Approuvé</div>
            </div>
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-6 border border-white/20 shadow-2xl text-center hover:bg-white/20 transition-all duration-300">
              <div class="text-4xl font-bold text-yellow-400 mb-2">{{ stats.clients }}</div>
              <div class="text-gray-300 font-semibold">Clients</div>
            </div>
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-6 border border-white/20 shadow-2xl text-center hover:bg-white/20 transition-all duration-300">
              <div class="text-4xl font-bold text-pink-400 mb-2">{{ stats.admins }}</div>
              <div class="text-gray-300 font-semibold">Admins</div>
            </div>
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-6 border border-white/20 shadow-2xl text-center hover:bg-white/20 transition-all duration-300">
              <div class="text-4xl font-bold text-purple-400 mb-2">{{ stats.superadmins }}</div>
              <div class="text-gray-300 font-semibold">Superadmins</div>
            </div>
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-6 border border-white/20 shadow-2xl text-center hover:bg-white/20 transition-all duration-300">
              <div class="text-4xl font-bold text-green-400 mb-2">{{ stats.terrains }}</div>
              <div class="text-gray-300 font-semibold">Terrains</div>
            </div>
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-6 border border-white/20 shadow-2xl text-center hover:bg-white/20 transition-all duration-300">
              <div class="text-4xl font-bold text-blue-400 mb-2">{{ stats.locations }}</div>
              <div class="text-gray-300 font-semibold">Localités</div>
            </div>
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-6 border border-white/20 shadow-2xl text-center hover:bg-white/20 transition-all duration-300">
              <div class="text-4xl font-bold text-yellow-400 mb-2">{{ stats.reservations_en_attente }}</div>
              <div class="text-gray-300 font-semibold">En attente</div>
            </div>
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-6 border border-white/20 shadow-2xl text-center hover:bg-white/20 transition-all duration-300">
              <div class="text-4xl font-bold text-blue-400 mb-2">{{ stats.reservations_approuvees }}</div>
              <div class="text-gray-300 font-semibold">Approuvées</div>
            </div>
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-6 border border-white/20 shadow-2xl text-center hover:bg-white/20 transition-all duration-300">
              <div class="text-4xl font-bold text-green-400 mb-2">{{ stats.reservations_payees }}</div>
              <div class="text-gray-300 font-semibold">Payées</div>
            </div>
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-6 border border-white/20 shadow-2xl text-center hover:bg-white/20 transition-all duration-300">
              <div class="text-4xl font-bold text-red-400 mb-2">{{ stats.reservations_rejetees }}</div>
              <div class="text-gray-300 font-semibold">Rejetées</div>
            </div>
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-6 border border-white/20 shadow-2xl text-center hover:bg-white/20 transition-all duration-300">
              <div class="text-4xl font-bold text-purple-400 mb-2">{{ stats.reservations_terminees }}</div>
              <div class="text-gray-300 font-semibold">Terminées</div>
            </div>
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-6 border border-white/20 shadow-2xl text-center hover:bg-white/20 transition-all duration-300">
              <div class="text-4xl font-bold text-orange-400 mb-2">{{ stats.reservations_negociation }}</div>
              <div class="text-gray-300 font-semibold">En négociation</div>
            </div>
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-6 border border-white/20 shadow-2xl text-center hover:bg-white/20 transition-all duration-300">
              <div class="text-4xl font-bold text-red-500 mb-2">{{ stats.reservations_annulees }}</div>
              <div class="text-gray-300 font-semibold">Annulées</div>
            </div>
          </div>
          
          <!-- Section des taux -->
          <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-8 border border-white/20 shadow-2xl text-center hover:bg-white/20 transition-all duration-300">
              <div class="text-5xl font-bold text-green-400 mb-4">{{ stats.taux_acceptation }}%</div>
              <div class="text-gray-300 font-semibold text-lg">Taux d'acceptation</div>
            </div>
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-8 border border-white/20 shadow-2xl text-center hover:bg-white/20 transition-all duration-300">
              <div class="text-5xl font-bold text-red-400 mb-4">{{ stats.taux_refus }}%</div>
              <div class="text-gray-300 font-semibold text-lg">Taux de refus</div>
            </div>
          </div>
          
          <!-- Graphiques -->
          <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-8 border border-white/20 shadow-2xl">
              <h2 class="text-2xl font-bold text-white mb-6">Réservations par mois</h2>
              <div class="bg-white/5 rounded-xl p-4">
                <apexchart type="bar" height="300" :options="barOptions" :series="barSeries" />
              </div>
            </div>
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-8 border border-white/20 shadow-2xl">
              <h2 class="text-2xl font-bold text-white mb-6">Top terrains réservés</h2>
              <div class="bg-white/5 rounded-xl p-4">
                <apexchart type="donut" height="300" :options="donutOptions" :series="donutSeries" />
              </div>
            </div>
          </div>
          
          <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-8 border border-white/20 shadow-2xl">
              <h2 class="text-2xl font-bold text-white mb-6">Top localités (nombre de terrains)</h2>
              <div class="bg-white/5 rounded-xl p-4">
                <apexchart type="donut" height="300" :options="donutLocOptions" :series="donutLocSeries" />
              </div>
            </div>
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-8 border border-white/20 shadow-2xl">
              <h2 class="text-2xl font-bold text-white mb-6">Réservations par statut</h2>
              <div class="bg-white/5 rounded-xl p-4">
                <apexchart type="pie" height="300" :options="pieStatusOptions" :series="pieStatusSeries" />
              </div>
            </div>
          </div>
          
          <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-8 border border-white/20 shadow-2xl">
              <h2 class="text-2xl font-bold text-white mb-6">Taux d'acceptation des réservations</h2>
              <div class="bg-white/5 rounded-xl p-4">
                <apexchart type="radialBar" height="250" :options="acceptOptions" :series="[stats.taux_acceptation]" />
              </div>
            </div>
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-8 border border-white/20 shadow-2xl">
              <h2 class="text-2xl font-bold text-white mb-6">Taux de refus des réservations</h2>
              <div class="bg-white/5 rounded-xl p-4">
                <apexchart type="radialBar" height="250" :options="refusOptions" :series="[stats.taux_refus]" />
              </div>
            </div>
          </div>

          <!-- Nouvelle section : Utilisateurs avec réservations annulées -->
          <div class="mt-12">
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-8 border border-white/20 shadow-2xl">
              <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold text-white">Utilisateurs avec le plus de réservations annulées</h2>
                <button 
                  @click="refreshCancelledUsers" 
                  :disabled="loadingCancelledUsers"
                  class="px-4 py-2 bg-orange-500 hover:bg-orange-600 disabled:bg-orange-400 text-white rounded-lg transition-colors duration-200 flex items-center gap-2"
                >
                  <svg v-if="loadingCancelledUsers" class="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                  </svg>
                  <svg v-else class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                  </svg>
                  Actualiser
                </button>
              </div>
              
              <div v-if="loadingCancelledUsers" class="text-center py-8">
                <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-orange-500 mb-4"></div>
                <p class="text-gray-300">Chargement des données...</p>
              </div>
              
              <div v-else-if="cancelledUsers.length === 0" class="text-center py-8">
                <p class="text-gray-300">Aucun utilisateur avec des réservations annulées trouvé.</p>
              </div>
              
              <div v-else class="overflow-x-auto">
                <table class="w-full text-left">
                  <thead>
                    <tr class="border-b border-white/20">
                      <th class="pb-3 text-white/80 font-semibold">#</th>
                      <th class="pb-3 text-white/80 font-semibold">Utilisateur</th>
                      <th class="pb-3 text-white/80 font-semibold">Rôle</th>
                      <th class="pb-3 text-white/80 font-semibold">Réservations annulées</th>
                      <th class="pb-3 text-white/80 font-semibold">Montant total annulé</th>
                      <th class="pb-3 text-white/80 font-semibold">Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="(user, index) in cancelledUsers" :key="user.id" class="border-b border-white/10 hover:bg-white/5 transition-colors">
                      <td class="py-3 text-white/70">{{ index + 1 }}</td>
                      <td class="py-3">
                        <div>
                          <div class="text-white font-medium">{{ user.name }}</div>
                          <div class="text-white/60 text-sm">{{ user.email }}</div>
                        </div>
                      </td>
                      <td class="py-3">
                        <span class="px-2 py-1 rounded-full text-xs font-medium capitalize"
                              :class="{
                                'bg-blue-500/20 text-blue-300': user.role === 'client',
                                'bg-green-500/20 text-green-300': user.role === 'admin',
                                'bg-purple-500/20 text-purple-300': user.role === 'superadmin'
                              }">
                          {{ user.role }}
                        </span>
                      </td>
                      <td class="py-3 text-white font-semibold">{{ user.cancelled_count }}</td>
                      <td class="py-3 text-white font-semibold">{{ user.total_cancelled_amount?.toLocaleString() }} FCFA</td>
                      <td class="py-3">
                        <button 
                          @click="viewUserDetails(user)"
                          class="px-3 py-1 bg-blue-500/20 hover:bg-blue-500/30 text-blue-300 rounded-lg transition-colors text-sm"
                        >
                          Voir détails
                        </button>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Modale détails utilisateur -->
  <div v-if="showUserModal" class="fixed inset-0 z-50 flex items-center justify-center">
    <div class="absolute inset-0 bg-black/60" @click="closeUserModal"></div>
    <div class="relative bg-white/10 backdrop-blur-xl border border-white/20 rounded-2xl w-full max-w-3xl mx-4 p-6 shadow-2xl animate-fade-in-up max-h-[85vh] overflow-y-auto">
      <div class="flex items-start justify-between mb-4">
        <div class="flex items-center gap-3">
          <div class="h-12 w-12 rounded-full bg-gradient-to-r from-orange-400 to-red-400 flex items-center justify-center text-white font-bold text-xl">
            {{ selectedUserInitials }}
          </div>
          <div>
            <div class="text-white font-semibold text-lg">{{ selectedUser?.name }}</div>
            <div class="text-white/70 text-sm">{{ selectedUser?.email }}</div>
          </div>
        </div>
        <button @click="closeUserModal" class="text-white/70 hover:text-white">✕</button>
      </div>

      <div v-if="loadingUserDetails" class="text-center py-10">
        <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-orange-500 mb-4"></div>
        <p class="text-gray-300">Chargement des détails...</p>
      </div>

      <div v-else>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
          <div class="bg-white/10 rounded-xl p-4 border border-white/20 text-center">
            <div class="text-sm text-white/70">CA payé</div>
            <div class="text-2xl font-bold text-green-400">{{ userStats?.totals?.ca_paye?.toLocaleString() }} FCFA</div>
          </div>
          <div class="bg-white/10 rounded-xl p-4 border border-white/20 text-center">
            <div class="text-sm text-white/70">Annulées</div>
            <div class="text-2xl font-bold text-red-400">{{ userStats?.totals?.cancelled_count }}</div>
            <div class="text-xs text-white/60">Montant: {{ userStats?.totals?.cancelled_amount?.toLocaleString() }} FCFA</div>
          </div>
          <div class="bg-white/10 rounded-xl p-4 border border-white/20 text-center">
            <div class="text-sm text-white/70">Total réservations</div>
            <div class="text-2xl font-bold text-blue-400">{{ userStats?.totals?.reservations }}</div>
          </div>
        </div>

        <div class="mb-6">
          <h3 class="text-white font-semibold mb-3">Réservations par statut</h3>
          <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
            <div v-for="(row, status) in userStats?.by_status" :key="status" class="bg-white/10 rounded-xl p-3 border border-white/20">
              <div class="text-xs text-white/60 capitalize">{{ status }}</div>
              <div class="text-white font-semibold">{{ row.count }} • {{ row.amount?.toLocaleString() }} FCFA</div>
            </div>
          </div>
        </div>

        <div class="mb-4" v-if="selectedUser && (selectedUser.deactivation_reason || selectedUser.is_active === false)">
          <div class="bg-red-500/10 border border-red-400/30 rounded-xl p-4">
            <div class="text-sm text-red-300 font-semibold">Compte désactivé</div>
            <div class="text-white/80 text-sm">Motif: {{ selectedUser.deactivation_reason || 'Non renseigné' }}</div>
          </div>
        </div>

        <div>
          <h3 class="text-white font-semibold mb-3">10 dernières réservations</h3>
          <div class="bg-white/5 rounded-xl overflow-hidden border border-white/10">
            <table class="w-full text-left">
              <thead>
                <tr class="border-b border-white/10">
                  <th class="px-4 py-2 text-white/70 text-sm">Date</th>
                  <th class="px-4 py-2 text-white/70 text-sm">Créneau</th>
                  <th class="px-4 py-2 text-white/70 text-sm">Terrain</th>
                  <th class="px-4 py-2 text-white/70 text-sm">Statut</th>
                  <th class="px-4 py-2 text-white/70 text-sm">Prix</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="r in userStats?.recent_reservations || []" :key="r.id" class="border-b border-white/5">
                  <td class="px-4 py-2 text-white/90">{{ r.date }}</td>
                  <td class="px-4 py-2 text-white/70">{{ r.start_time }} - {{ r.end_time }}</td>
                  <td class="px-4 py-2 text-white/80">{{ r.terrain?.name || '—' }}</td>
                  <td class="px-4 py-2">
                    <span class="px-2 py-1 rounded-full text-xs font-medium capitalize"
                      :class="{
                        'bg-green-500/20 text-green-300': r.status === 'payée' || r.status === 'terminée',
                        'bg-blue-500/20 text-blue-300': r.status === 'approuvée',
                        'bg-yellow-500/20 text-yellow-300': r.status === 'en attente' || r.status === 'en négociation',
                        'bg-red-500/20 text-red-300': r.status === 'rejetée' || r.status === 'annulée'
                      }">
                      {{ r.status }}
                    </span>
                  </td>
                  <td class="px-4 py-2 text-white/90">{{ r.price?.toLocaleString() }} FCFA</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import api from '@/plugins/axios';
import VueApexCharts from 'vue3-apexcharts';

const stats = ref({
  total_reservations: 0,
  total_ca: 0,
  ca_paye: 0,
  ca_approuve: 0,
  clients: 0,
  admins: 0,
  superadmins: 0,
  terrains: 0,
  locations: 0,
  reservations_en_attente: 0,
  reservations_approuvees: 0,
  reservations_payees: 0,
  reservations_rejetees: 0,
  reservations_negociation: 0,
  reservations_terminees: 0,
  reservations_annulees: 0,
  taux_acceptation: 0,
  taux_refus: 0,
  reservations_by_status: {},
  reservations_by_month: [],
  top_terrains: [],
  top_locations: [],
});
const loading = ref(true);

// Nouvelles variables pour les utilisateurs avec réservations annulées
const cancelledUsers = ref([]);
const loadingCancelledUsers = ref(false);

const showUserModal = ref(false);
const selectedUser = ref(null);
const userStats = ref(null);
const loadingUserDetails = ref(false);

const selectedUserInitials = computed(() => {
  const name = selectedUser.value?.name || '';
  return name.split(' ').slice(0,2).map(p => p[0]).join('').toUpperCase() || 'U';
});

async function openUserModal(user) {
  selectedUser.value = user;
  showUserModal.value = true;
  loadingUserDetails.value = true;
  try {
    const { data } = await api.get(`/users/${user.id}/stats`);
    userStats.value = data;
    // enrich selectedUser with possible updated fields from payload
    if (data?.user) {
      selectedUser.value = { ...selectedUser.value, ...data.user };
    }
  } catch (e) {
    // noop toast optional
  } finally {
    loadingUserDetails.value = false;
  }
}

function closeUserModal() {
  showUserModal.value = false;
  selectedUser.value = null;
  userStats.value = null;
}

const barOptions = ref({
  chart: { id: 'reservations-bar', toolbar: { show: false } },
  xaxis: { categories: [] },
  colors: ['#22c55e'],
  dataLabels: { enabled: false },
  grid: { borderColor: '#e5e7eb' },
});
const barSeries = ref([{ name: 'Réservations', data: [] }]);

const donutOptions = ref({
  labels: [],
  legend: { position: 'bottom' },
  colors: ['#22c55e', '#3b82f6', '#f59e42', '#eab308', '#ef4444'],
});
const donutSeries = ref([]);

const donutLocOptions = ref({
  labels: [],
  legend: { position: 'bottom' },
  colors: ['#0ea5e9', '#a21caf', '#f43f5e', '#14b8a6', '#facc15'],
});
const donutLocSeries = ref([]);

const pieStatusOptions = ref({
  labels: [],
  legend: { position: 'bottom' },
  colors: ['#22c55e', '#3b82f6', '#f59e42', '#eab308', '#ef4444', '#a21caf'],
});
const pieStatusSeries = ref([]);

const acceptOptions = ref({
  chart: { toolbar: { show: false } },
  plotOptions: { radialBar: { hollow: { size: '60%' }, dataLabels: { value: { fontSize: '22px' } } } },
  labels: ['Acceptation %'],
  colors: ['#22c55e'],
});
const refusOptions = ref({
  chart: { toolbar: { show: false } },
  plotOptions: { radialBar: { hollow: { size: '60%' }, dataLabels: { value: { fontSize: '22px' } } } },
  labels: ['Refus %'],
  colors: ['#ef4444'],
});

// Fonctions pour gérer les utilisateurs avec des réservations annulées
const fetchCancelledUsers = async () => {
  loadingCancelledUsers.value = true;
  try {
    const response = await api.get('/users/cancelled-reservations');
    cancelledUsers.value = response.data;
  } catch (error) {
    console.error('Erreur lors de la récupération des utilisateurs avec réservations annulées:', error);
  } finally {
    loadingCancelledUsers.value = false;
  }
};

const refreshCancelledUsers = () => {
  fetchCancelledUsers();
};

const viewUserDetails = (user) => {
  openUserModal(user);
};

onMounted(async () => {
  loading.value = true;
  try {
    const res = await api.get('/dashboard/superadmin/stats');
    stats.value = res.data;
    // Bar chart (par mois)
    barOptions.value.xaxis.categories = stats.value.reservations_by_month.map(m => m.month);
    barSeries.value[0].data = stats.value.reservations_by_month.map(m => m.count);
    // Donut (top terrains)
    donutOptions.value.labels = stats.value.top_terrains.map(t => t.name);
    donutSeries.value = stats.value.top_terrains.map(t => t.reservations_count);
    // Donut (top localités)
    donutLocOptions.value.labels = stats.value.top_locations.map(l => l.name);
    donutLocSeries.value = stats.value.top_locations.map(l => l.terrains_count);
    // Pie (statuts)
    pieStatusOptions.value.labels = Object.keys(stats.value.reservations_by_status);
    pieStatusSeries.value = Object.values(stats.value.reservations_by_status);
    
    // Charger les utilisateurs avec des réservations annulées
    await fetchCancelledUsers();
  } catch (e) {
    // Optionnel : gestion d'erreur
  } finally {
    loading.value = false;
  }
});
</script>

<script>
import VueApexCharts from 'vue3-apexcharts';
export default {
  components: { apexchart: VueApexCharts }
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

/* Ombres personnalisées */
.shadow-2xl {
  box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
}

/* Transitions fluides */
.transition-all {
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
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
.hover\:bg-white\/20:hover {
  background-color: rgba(255, 255, 255, 0.2);
}

/* Background effects */
.bg-white\/10 {
  background-color: rgba(255, 255, 255, 0.1);
}

.bg-white\/5 {
  background-color: rgba(255, 255, 255, 0.05);
}

.bg-black\/20 {
  background-color: rgba(0, 0, 0, 0.2);
}

/* Border effects */
.border-white\/20 {
  border-color: rgba(255, 255, 255, 0.2);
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

.z-20 {
  z-index: 20;
}

.z-70 {
  z-index: 70;
}

/* Pointer events pour les éléments interactifs */
.dashboard-content * {
  pointer-events: auto;
}

/* Assurer que les liens et boutons sont cliquables */
a, button, [role="button"], [tabindex] {
  pointer-events: auto !important;
  cursor: pointer !important;
  position: relative;
  z-index: 30;
}

/* Optimisations de performance - plus spécifiques */
.dashboard-content * {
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