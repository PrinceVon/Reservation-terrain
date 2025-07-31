<template>
  <div class="p-4 md:p-8">
    <h1 class="text-2xl font-bold text-purple-700 mb-6">Dashboard Superadmin</h1>
    <div v-if="loading" class="text-center py-8 text-gray-900 text-lg font-semibold">Chargement des statistiques...</div>
    <div v-else>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded shadow p-6 flex flex-col items-center">
          <div class="text-3xl font-bold text-green-700">{{ stats.total_reservations }}</div>
          <div class="text-gray-700 mt-2">Réservations totales</div>
        </div>
        <div class="bg-white rounded shadow p-6 flex flex-col items-center">
          <div class="text-3xl font-bold text-blue-700">{{ stats.total_ca?.toLocaleString() }} FCFA</div>
          <div class="text-gray-700 mt-2">CA Total (sauf rejetées)</div>
        </div>
        <div class="bg-white rounded shadow p-6 flex flex-col items-center">
          <div class="text-3xl font-bold text-green-600">{{ stats.ca_paye?.toLocaleString() }} FCFA</div>
          <div class="text-gray-700 mt-2">CA Payé</div>
        </div>
        <div class="bg-white rounded shadow p-6 flex flex-col items-center">
          <div class="text-3xl font-bold text-blue-600">{{ stats.ca_approuve?.toLocaleString() }} FCFA</div>
          <div class="text-gray-700 mt-2">CA Approuvé</div>
        </div>
        <div class="bg-white rounded shadow p-6 flex flex-col items-center">
          <div class="text-3xl font-bold text-yellow-600">{{ stats.clients }}</div>
          <div class="text-gray-700 mt-2">Clients</div>
        </div>
        <div class="bg-white rounded shadow p-6 flex flex-col items-center">
          <div class="text-3xl font-bold text-pink-600">{{ stats.admins }}</div>
          <div class="text-gray-700 mt-2">Admins</div>
        </div>
        <div class="bg-white rounded shadow p-6 flex flex-col items-center">
          <div class="text-3xl font-bold text-purple-700">{{ stats.superadmins }}</div>
          <div class="text-gray-700 mt-2">Superadmins</div>
        </div>
        <div class="bg-white rounded shadow p-6 flex flex-col items-center">
          <div class="text-3xl font-bold text-green-800">{{ stats.terrains }}</div>
          <div class="text-gray-700 mt-2">Terrains</div>
        </div>
        <div class="bg-white rounded shadow p-6 flex flex-col items-center">
          <div class="text-3xl font-bold text-blue-800">{{ stats.locations }}</div>
          <div class="text-gray-700 mt-2">Localités</div>
        </div>
        <div class="bg-white rounded shadow p-6 flex flex-col items-center">
          <div class="text-3xl font-bold text-yellow-500">{{ stats.reservations_en_attente }}</div>
          <div class="text-gray-700 mt-2">En attente</div>
        </div>
        <div class="bg-white rounded shadow p-6 flex flex-col items-center">
          <div class="text-3xl font-bold text-blue-500">{{ stats.reservations_approuvees }}</div>
          <div class="text-gray-700 mt-2">Approuvées</div>
        </div>
        <div class="bg-white rounded shadow p-6 flex flex-col items-center">
          <div class="text-3xl font-bold text-green-500">{{ stats.reservations_payees }}</div>
          <div class="text-gray-700 mt-2">Payées</div>
        </div>
        <div class="bg-white rounded shadow p-6 flex flex-col items-center">
          <div class="text-3xl font-bold text-red-500">{{ stats.reservations_rejetees }}</div>
          <div class="text-gray-700 mt-2">Rejetées</div>
        </div>
        <div class="bg-white rounded shadow p-6 flex flex-col items-center">
          <div class="text-3xl font-bold text-purple-500">{{ stats.reservations_terminees }}</div>
          <div class="text-gray-700 mt-2">Terminées</div>
        </div>
        <div class="bg-white rounded shadow p-6 flex flex-col items-center">
          <div class="text-3xl font-bold text-orange-500">{{ stats.reservations_negociation }}</div>
          <div class="text-gray-700 mt-2">En négociation</div>
        </div>
      </div>
      
      <!-- Section des taux -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <div class="bg-white rounded shadow p-6 flex flex-col items-center">
          <div class="text-3xl font-bold text-green-600">{{ stats.taux_acceptation }}%</div>
          <div class="text-gray-700 mt-2">Taux d'acceptation</div>
        </div>
        <div class="bg-white rounded shadow p-6 flex flex-col items-center">
          <div class="text-3xl font-bold text-red-600">{{ stats.taux_refus }}%</div>
          <div class="text-gray-700 mt-2">Taux de refus</div>
        </div>
      </div>
      
      <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
        <div class="bg-white rounded shadow p-6">
          <h2 class="text-lg font-bold mb-2 text-gray-900">Réservations par mois</h2>
          <apexchart type="bar" height="300" :options="barOptions" :series="barSeries" />
        </div>
        <div class="bg-white rounded shadow p-6">
          <h2 class="text-lg font-bold mb-2 text-gray-900">Top terrains réservés</h2>
          <apexchart type="donut" height="300" :options="donutOptions" :series="donutSeries" />
        </div>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
        <div class="bg-white rounded shadow p-6">
          <h2 class="text-lg font-bold mb-2 text-gray-900">Top localités (nombre de terrains)</h2>
          <apexchart type="donut" height="300" :options="donutLocOptions" :series="donutLocSeries" />
        </div>
        <div class="bg-white rounded shadow p-6">
          <h2 class="text-lg font-bold mb-2 text-gray-900">Réservations par statut</h2>
          <apexchart type="pie" height="300" :options="pieStatusOptions" :series="pieStatusSeries" />
        </div>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="bg-white rounded shadow p-6">
          <h2 class="text-lg font-bold mb-2 text-gray-900">Taux d'acceptation des réservations</h2>
          <apexchart type="radialBar" height="250" :options="acceptOptions" :series="[stats.taux_acceptation]" />
        </div>
        <div class="bg-white rounded shadow p-6">
          <h2 class="text-lg font-bold mb-2 text-gray-900">Taux de refus des réservations</h2>
          <apexchart type="radialBar" height="250" :options="refusOptions" :series="[stats.taux_refus]" />
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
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
  taux_acceptation: 0,
  taux_refus: 0,
  reservations_by_status: {},
  reservations_by_month: [],
  top_terrains: [],
  top_locations: [],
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