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
            Dashboard <span class="bg-gradient-to-r from-orange-300 to-red-300 bg-clip-text text-transparent">Admin Local</span>
          </h1>
          <p class="text-xl text-gray-300 max-w-2xl mx-auto leading-relaxed">
            Gérez votre localité et suivez les performances de vos terrains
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
              <div class="text-4xl font-bold text-purple-400 mb-2">{{ stats.reservations_negociation }}</div>
              <div class="text-gray-300 font-semibold">En négociation</div>
            </div>
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-6 border border-white/20 shadow-2xl text-center hover:bg-white/20 transition-all duration-300">
              <div class="text-4xl font-bold text-gray-300 mb-2">{{ stats.reservations_terminees }}</div>
              <div class="text-gray-300 font-semibold">Terminées</div>
            </div>
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-6 border border-white/20 shadow-2xl text-center hover:bg-white/20 transition-all duration-300">
              <div class="text-4xl font-bold text-orange-400 mb-2">{{ stats.reservations_annulees }}</div>
              <div class="text-gray-300 font-semibold">Annulées</div>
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

          <!-- Taux d'acceptation et refus -->
          <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-8 border border-white/20 shadow-2xl">
              <h2 class="text-2xl font-bold text-white mb-6">Taux d'acceptation des négociations</h2>
              <div class="bg-white/5 rounded-xl p-4">
                <apexchart type="radialBar" height="250" :options="acceptOptions" :series="[stats.taux_acceptation]" />
              </div>
            </div>
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-8 border border-white/20 shadow-2xl">
              <h2 class="text-2xl font-bold text-white mb-6">Taux de refus des négociations</h2>
              <div class="bg-white/5 rounded-xl p-4">
                <apexchart type="radialBar" height="250" :options="refusOptions" :series="[stats.taux_refus]" />
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Section des réservations (composant existant) -->
    <div class="relative z-10 px-4 pb-20">
      <div class="max-w-7xl mx-auto">
        <AdminReservations />
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import AdminReservations from './AdminReservations.vue';
import ApexCharts from 'apexcharts';
import VueApexCharts from 'vue3-apexcharts';
import api from '@/plugins/axios';

const stats = ref({
  total_reservations: 0,
  total_ca: 0,
  ca_paye: 0,
  ca_approuve: 0,
  by_terrain: [],
  by_month: [],
  taux_acceptation: 0,
  taux_refus: 0,
  reservations_en_attente: 0,
  reservations_approuvees: 0,
  reservations_payees: 0,
  reservations_rejetees: 0,
  reservations_negociation: 0,
  reservations_terminees: 0,
  reservations_annulees: 0,
  stats_by_status: {},
});
const loading = ref(true);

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

onMounted(async () => {
  loading.value = true;
  try {
    const res = await api.get('/dashboard/admin/stats');
    stats.value = res.data;
    // Bar chart (par mois)
    barOptions.value.xaxis.categories = stats.value.by_month.map(m => m.month);
    barSeries.value[0].data = stats.value.by_month.map(m => m.count);
    // Donut (top terrains)
    donutOptions.value.labels = stats.value.by_terrain.map(t => t.name);
    donutSeries.value = stats.value.by_terrain.map(t => t.reservations_count);
    
  } catch (e) {
    console.error('Erreur stats admin:', e);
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

.z-50 {
  z-index: 50;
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