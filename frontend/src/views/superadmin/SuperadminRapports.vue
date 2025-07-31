<template>
  <div class="p-8 max-w-4xl mx-auto">
    <h1 class="text-2xl font-bold text-purple-700 mb-8">Rapports & Statistiques</h1>
    <form class="flex flex-col md:flex-row gap-4 mb-8 items-end" @submit.prevent="fetchRapport">
      <div>
        <label class="block text-sm font-semibold mb-1">Mois</label>
        <input type="month" v-model="mois" class="border rounded px-3 py-2 w-48" />
      </div>
      <div>
        <label class="block text-sm font-semibold mb-1">Localité</label>
        <select v-model="location_id" class="border rounded px-3 py-2 w-48">
          <option value="">Toutes</option>
          <option v-for="loc in locations" :key="loc.id" :value="loc.id">{{ loc.name }}</option>
        </select>
      </div>
      <button type="submit" class="bg-purple-700 text-white px-6 py-2 rounded font-semibold hover:bg-purple-800 transition">Afficher</button>
      <button v-if="rapport" type="button" @click="exportCSV" class="bg-green-600 text-white px-6 py-2 rounded font-semibold hover:bg-green-700 transition">Exporter CSV</button>
      <button v-if="rapport" type="button" @click="exportPDF" class="bg-red-600 text-white px-6 py-2 rounded font-semibold hover:bg-red-700 transition">Exporter PDF</button>
    </form>
    
    <div v-if="loading" class="text-center py-8 text-lg text-gray-700">Chargement du rapport...</div>
    
    <div v-else-if="rapport" class="space-y-6">
      <!-- Informations de la période -->
      <div class="bg-white rounded shadow p-6">
        <h2 class="text-lg font-bold mb-4 text-gray-900">
          Rapport du {{ moisLabel }} 
          <span v-if="rapport.periode.localite">- {{ rapport.periode.localite.name }}</span>
        </h2>
      </div>

      <!-- Statistiques générales -->
      <div class="bg-white rounded shadow p-6">
        <h3 class="text-lg font-bold mb-4 text-gray-900">Statistiques générales</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
          <div class="bg-blue-50 p-4 rounded">
            <div class="text-2xl font-bold text-blue-600">{{ rapport.statistiques_generales.total_reservations }}</div>
            <div class="text-sm text-gray-600">Total réservations</div>
          </div>
          <div class="bg-green-50 p-4 rounded">
            <div class="text-2xl font-bold text-green-600">{{ rapport.statistiques_generales.revenus_total.toLocaleString() }} FCFA</div>
            <div class="text-sm text-gray-600">Revenus total</div>
          </div>
          <div class="bg-yellow-50 p-4 rounded">
            <div class="text-2xl font-bold text-yellow-600">{{ rapport.statistiques_generales.revenus_payes.toLocaleString() }} FCFA</div>
            <div class="text-sm text-gray-600">Revenus payés</div>
          </div>
          <div class="bg-purple-50 p-4 rounded">
            <div class="text-2xl font-bold text-purple-600">{{ rapport.statistiques_generales.total_terrains }}</div>
            <div class="text-sm text-gray-600">Total terrains</div>
          </div>
          <div class="bg-indigo-50 p-4 rounded">
            <div class="text-2xl font-bold text-indigo-600">{{ rapport.statistiques_generales.terrains_utilises }}</div>
            <div class="text-sm text-gray-600">Terrains utilisés</div>
          </div>
        </div>
      </div>

      <!-- Réservations par statut -->
      <div class="bg-white rounded shadow p-6">
        <h3 class="text-lg font-bold mb-4 text-gray-900">Réservations par statut</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
          <div class="bg-yellow-50 p-4 rounded">
            <div class="text-2xl font-bold text-yellow-600">{{ rapport.reservations_par_statut.en_attente }}</div>
            <div class="text-sm text-gray-600">En attente</div>
          </div>
          <div class="bg-blue-50 p-4 rounded">
            <div class="text-2xl font-bold text-blue-600">{{ rapport.reservations_par_statut.approuvees }}</div>
            <div class="text-sm text-gray-600">Approuvées</div>
          </div>
          <div class="bg-green-50 p-4 rounded">
            <div class="text-2xl font-bold text-green-600">{{ rapport.reservations_par_statut.payees }}</div>
            <div class="text-sm text-gray-600">Payées</div>
          </div>
          <div class="bg-purple-50 p-4 rounded">
            <div class="text-2xl font-bold text-purple-600">{{ rapport.reservations_par_statut.terminees }}</div>
            <div class="text-sm text-gray-600">Terminées</div>
          </div>
        </div>
      </div>

      <!-- Top terrains -->
      <div class="bg-white rounded shadow p-6">
        <h3 class="text-lg font-bold mb-4 text-gray-900">Top 5 des terrains par revenus</h3>
        <div class="space-y-2">
          <div v-for="terrain in rapport.top_terrains" :key="terrain.id" class="flex justify-between items-center p-3 bg-gray-50 rounded">
            <span class="font-semibold">{{ terrain.name }}</span>
            <span class="text-green-600 font-bold">{{ terrain.reservations_sum_price?.toLocaleString() || 0 }} FCFA</span>
          </div>
        </div>
      </div>

      <!-- Statistiques par localité -->
      <div class="bg-white rounded shadow p-6">
        <h3 class="text-lg font-bold mb-4 text-gray-900">Statistiques par localité</h3>
        <div class="space-y-2">
          <div v-for="loc in rapport.statistiques_par_localite" :key="loc.id" class="flex justify-between items-center p-3 bg-gray-50 rounded">
            <div>
              <span class="font-semibold">{{ loc.name }}</span>
              <span class="text-sm text-gray-500 ml-2">({{ loc.terrains_count }} terrains)</span>
            </div>
            <span class="text-green-600 font-bold">{{ loc.revenus?.toLocaleString() || 0 }} FCFA</span>
          </div>
        </div>
      </div>
    </div>
    
    <div v-else-if="error" class="text-red-600 mt-4">{{ error }}</div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import api from '@/plugins/axios';
import jsPDF from 'jspdf';

const mois = ref('');
const location_id = ref('');
const locations = ref([]);
const rapport = ref(null);
const loading = ref(false);
const error = ref('');

const moisLabel = computed(() => {
  if (!mois.value) return 'tous les mois';
  const [y, m] = mois.value.split('-');
  return `${m}/${y}`;
});

const fetchLocations = async () => {
  const res = await api.get('/locations');
  locations.value = res.data;
};

const fetchRapport = async () => {
  loading.value = true;
  error.value = '';
  rapport.value = null;
  try {
    const params = {};
    if (mois.value) params.mois = mois.value;
    if (location_id.value) params.location_id = location_id.value;
    const res = await api.get('/rapports', { params });
    rapport.value = res.data;
  } catch (e) {
    error.value = e.response?.data?.message || "Erreur lors du chargement du rapport.";
  } finally {
    loading.value = false;
  }
};

const exportCSV = () => {
  if (!rapport.value) return;
  
  const rows = [
    ['Mois', 'Localité', 'Total Réservations', 'Revenus Total', 'Revenus Payés', 'Terrains Total', 'Terrains Utilisés'],
    [
      moisLabel.value,
      rapport.value.periode.localite ? rapport.value.periode.localite.name : 'Toutes',
      rapport.value.statistiques_generales.total_reservations,
      rapport.value.statistiques_generales.revenus_total,
      rapport.value.statistiques_generales.revenus_payes,
      rapport.value.statistiques_generales.total_terrains,
      rapport.value.statistiques_generales.terrains_utilises
    ]
  ];
  
  // Ajouter les réservations par statut
  rows.push([]);
  rows.push(['Réservations par statut']);
  rows.push(['En attente', rapport.value.reservations_par_statut.en_attente]);
  rows.push(['Approuvées', rapport.value.reservations_par_statut.approuvees]);
  rows.push(['Payées', rapport.value.reservations_par_statut.payees]);
  rows.push(['Terminées', rapport.value.reservations_par_statut.terminees]);
  
  // Ajouter les top terrains
  rows.push([]);
  rows.push(['Top terrains par revenus']);
  rapport.value.top_terrains.forEach(terrain => {
    rows.push([terrain.name, terrain.reservations_sum_price || 0]);
  });
  
  // Ajouter les statistiques par localité
  rows.push([]);
  rows.push(['Statistiques par localité']);
  rapport.value.statistiques_par_localite.forEach(loc => {
    rows.push([loc.name, loc.terrains_count, loc.revenus || 0]);
  });
  
  const csvContent = rows.map(e => e.join(",")).join("\n");
  const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
  const link = document.createElement('a');
  link.href = URL.createObjectURL(blob);
  link.setAttribute('download', 'rapport_five_city_sports.csv');
  document.body.appendChild(link);
  link.click();
  document.body.removeChild(link);
};

const exportPDF = () => {
  if (!rapport.value) return;
  const doc = new jsPDF();
  
  doc.setFontSize(16);
  doc.text('Rapport FIVE CITY SPORTS', 14, 18);
  doc.setFontSize(12);
  doc.text(`Mois : ${moisLabel.value}`, 14, 30);
  doc.text(`Localité : ${rapport.value.periode.localite ? rapport.value.periode.localite.name : 'Toutes'}`, 14, 38);
  
  doc.text('Statistiques générales:', 14, 50);
  doc.text(`Total réservations : ${rapport.value.statistiques_generales.total_reservations}`, 14, 58);
  doc.text(`Revenus total : ${rapport.value.statistiques_generales.revenus_total.toLocaleString()} FCFA`, 14, 66);
  doc.text(`Revenus payés : ${rapport.value.statistiques_generales.revenus_payes.toLocaleString()} FCFA`, 14, 74);
  doc.text(`Total terrains : ${rapport.value.statistiques_generales.total_terrains}`, 14, 82);
  doc.text(`Terrains utilisés : ${rapport.value.statistiques_generales.terrains_utilises}`, 14, 90);
  
  doc.text('Réservations par statut:', 14, 102);
  doc.text(`En attente : ${rapport.value.reservations_par_statut.en_attente}`, 14, 110);
  doc.text(`Approuvées : ${rapport.value.reservations_par_statut.approuvees}`, 14, 118);
  doc.text(`Payées : ${rapport.value.reservations_par_statut.payees}`, 14, 126);
  doc.text(`Terminées : ${rapport.value.reservations_par_statut.terminees}`, 14, 134);
  
  doc.save('rapport_five_city_sports.pdf');
};

onMounted(fetchLocations);
</script> 