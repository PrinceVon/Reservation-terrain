<template>
  <div class="p-8 max-w-2xl mx-auto">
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
    <div v-else-if="rapport" class="bg-white rounded shadow p-6">
      <h2 class="text-lg font-bold mb-4 text-gray-900">Rapport du {{ moisLabel }} <span v-if="rapport.localite">- {{ rapport.localite.name }}</span></h2>
      <ul class="space-y-2">
        <li><span class="font-semibold">Revenus :</span> {{ rapport.revenus.toLocaleString() }} FCFA</li>
        <li><span class="font-semibold">Nombre de réservations :</span> {{ rapport.reservations }}</li>
        <li><span class="font-semibold">Nombre de terrains :</span> {{ rapport.terrains }}</li>
      </ul>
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
    ['Mois', 'Localité', 'Revenus', 'Réservations', 'Terrains'],
    [
      moisLabel.value,
      rapport.value.localite ? rapport.value.localite.name : 'Toutes',
      rapport.value.revenus,
      rapport.value.reservations,
      rapport.value.terrains
    ]
  ];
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
  doc.text(`Localité : ${rapport.value.localite ? rapport.value.localite.name : 'Toutes'}`, 14, 38);
  doc.text(`Revenus : ${rapport.value.revenus.toLocaleString()} FCFA`, 14, 50);
  doc.text(`Nombre de réservations : ${rapport.value.reservations}`, 14, 58);
  doc.text(`Nombre de terrains : ${rapport.value.terrains}`, 14, 66);
  doc.save('rapport_five_city_sports.pdf');
};

onMounted(fetchLocations);
</script> 