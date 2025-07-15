<template>
  <div class="p-8">
    <h1 class="text-2xl font-bold mb-6 text-green-700">Mes réservations</h1>
    <div v-if="loading" class="text-center py-8 text-gray-900 text-lg font-semibold">Chargement...</div>
    <div v-else-if="reservations.length === 0" class="text-gray-700 text-lg font-semibold">Aucune réservation trouvée.</div>
    <table v-else class="min-w-full bg-white rounded shadow overflow-hidden">
      <thead>
        <tr class="bg-green-100">
          <th class="py-3 px-4 text-left text-gray-900 font-bold text-lg">Terrain</th>
          <th class="py-3 px-4 text-left text-gray-900 font-bold text-lg">Date</th>
          <th class="py-3 px-4 text-left text-gray-900 font-bold text-lg">Heure</th>
          <th class="py-3 px-4 text-center text-gray-900 font-bold text-lg">Statut</th>
        </tr>
      </thead>
      <tbody>
        <tr
          v-for="(r, i) in reservations"
          :key="r.id"
          :class="i % 2 === 0 ? 'bg-white' : 'bg-gray-50'"
          class="border-b border-gray-300 text-gray-900 text-lg"
        >
          <td class="py-3 px-4 text-gray-900">{{ r.terrain?.name || '-' }}</td>
          <td class="py-3 px-4 text-gray-900">{{ formatDate(r.date) }}</td>
          <td class="py-3 px-4 text-gray-900">{{ formatTime(r.start_time) }} - {{ formatTime(r.end_time) }}</td>
          <td class="py-3 px-4 text-center">
            <span :class="statusClass(r.status)"> {{ r.status }} </span>
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import api from '@/plugins/axios';

const reservations = ref([]);
const loading = ref(true);

onMounted(async () => {
  loading.value = true;
  try {
    const res = await api.get('/reservations');
    reservations.value = res.data;
  } catch (e) {
    reservations.value = [];
  } finally {
    loading.value = false;
  }
});

function formatDate(dateStr) {
  if (!dateStr) return '-';
  const d = new Date(dateStr);
  return d.toLocaleDateString('fr-FR');
}
function formatTime(timeStr) {
  if (!timeStr) return '-';
  return timeStr.slice(0, 5);
}
function statusClass(status) {
  if (!status) return 'text-gray-500';
  if (status === 'approuvée' || status === 'confirmée' || status === 'à venir') return 'text-green-700 font-semibold';
  if (status === 'en attente') return 'text-yellow-600 font-semibold';
  if (status === 'rejetée' || status === 'annulée') return 'text-red-600 font-semibold';
  if (status === 'terminée') return 'text-gray-500 font-semibold';
  return 'text-gray-700';
}
</script> 