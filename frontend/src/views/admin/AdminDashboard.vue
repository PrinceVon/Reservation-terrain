<template>
  <h1 class="text-2xl font-bold mb-4 text-red-800">Dashboard Admin Local</h1>
  <p>Bienvenue sur votre espace administrateur local.</p>
  <div class="p-8">
    <h1 class="text-2xl font-bold mb-6 text-green-700">Statistiques de la localité</h1>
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
          <div class="text-3xl font-bold text-yellow-600">{{ stats.reservations_en_attente }}</div>
          <div class="text-gray-700 mt-2">En attente</div>
        </div>
        <div class="bg-white rounded shadow p-6 flex flex-col items-center">
          <div class="text-3xl font-bold text-blue-600">{{ stats.reservations_approuvees }}</div>
          <div class="text-gray-700 mt-2">Approuvées</div>
        </div>
        <div class="bg-white rounded shadow p-6 flex flex-col items-center">
          <div class="text-3xl font-bold text-green-600">{{ stats.reservations_payees }}</div>
          <div class="text-gray-700 mt-2">Payées</div>
        </div>
        <div class="bg-white rounded shadow p-6 flex flex-col items-center">
          <div class="text-3xl font-bold text-red-600">{{ stats.reservations_rejetees }}</div>
          <div class="text-gray-700 mt-2">Rejetées</div>
        </div>
        <div class="bg-white rounded shadow p-6 flex flex-col items-center">
          <div class="text-3xl font-bold text-purple-600">{{ stats.reservations_negociation }}</div>
          <div class="text-gray-700 mt-2">En négociation</div>
        </div>
        <div class="bg-white rounded shadow p-6 flex flex-col items-center">
          <div class="text-3xl font-bold text-gray-600">{{ stats.reservations_terminees }}</div>
          <div class="text-gray-700 mt-2">Terminées</div>
        </div>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="bg-white rounded shadow p-6">
          <h2 class="text-lg font-bold mb-2 text-gray-900">Réservations par mois</h2>
          <apexchart type="bar" height="300" :options="barOptions" :series="barSeries" />
        </div>
        <div class="bg-white rounded shadow p-6">
          <h2 class="text-lg font-bold mb-2 text-gray-900">Top terrains réservés</h2>
          <apexchart type="donut" height="300" :options="donutOptions" :series="donutSeries" />
        </div>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mt-8">
        <div class="bg-white rounded shadow p-6">
          <h2 class="text-lg font-bold mb-2 text-gray-900">Taux d'acceptation des négociations</h2>
          <apexchart type="radialBar" height="250" :options="acceptOptions" :series="[stats.taux_acceptation]" />
        </div>
        <div class="bg-white rounded shadow p-6">
          <h2 class="text-lg font-bold mb-2 text-gray-900">Taux de refus des négociations</h2>
          <apexchart type="radialBar" height="250" :options="refusOptions" :series="[stats.taux_refus]" />
        </div>
      </div>
    </div>
  </div>
  <AdminReservations />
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