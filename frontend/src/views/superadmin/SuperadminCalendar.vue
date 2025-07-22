<template>
  <div class="p-4 md:p-8">
    <h1 class="text-2xl font-bold text-green-700 mb-6">Calendrier des réservations (tous terrains)</h1>
    <div class="mb-4 flex flex-wrap gap-2 items-center">
      <label class="font-semibold">Filtrer par terrain :</label>
      <select v-model="selectedTerrain" class="border rounded px-2 py-1">
        <option value="">Tous</option>
        <option v-for="t in terrains" :key="t.id" :value="t.id">{{ t.name }}</option>
      </select>
    </div>
    <FullCalendar
      :options="calendarOptions"
      class="bg-white rounded shadow p-2"
    />
    <!-- Modal moderne -->
    <div v-if="showEventModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-40">
      <div class="bg-white rounded-lg shadow-lg p-6 w-full max-w-md relative animate-fade-in">
        <button @click="showEventModal = false" class="absolute top-2 right-2 text-gray-500 hover:text-red-600 text-2xl">&times;</button>
        <h2 class="text-xl font-bold mb-4 text-green-700">Détail de la réservation</h2>
        <div class="mb-2"><span class="font-semibold">Terrain :</span> {{ eventDetails.terrain }}</div>
        <div class="mb-2"><span class="font-semibold">Client :</span> {{ eventDetails.client }}</div>
        <div class="mb-2"><span class="font-semibold">Statut :</span> <span :class="statusClass(eventDetails.statut)">{{ eventDetails.statut }}</span></div>
        <div class="mb-2"><span class="font-semibold">Début :</span> {{ formatDate(eventDetails.debut) }}</div>
        <div class="mb-2"><span class="font-semibold">Fin :</span> {{ formatDate(eventDetails.fin) }}</div>
        <div class="flex justify-end mt-6">
          <button @click="showEventModal = false" class="px-4 py-2 rounded bg-green-600 text-white font-bold hover:bg-green-700">Fermer</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import FullCalendar from '@fullcalendar/vue3';
import dayGridPlugin from '@fullcalendar/daygrid';
import timeGridPlugin from '@fullcalendar/timegrid';
import interactionPlugin from '@fullcalendar/interaction';
import frLocale from '@fullcalendar/core/locales/fr';
import api from '@/plugins/axios';

const events = ref([]);
const terrains = ref([]);
const selectedTerrain = ref('');

const showEventModal = ref(false);
const eventDetails = ref({});

const calendarOptions = computed(() => ({
  plugins: [dayGridPlugin, timeGridPlugin, interactionPlugin],
  initialView: 'dayGridMonth',
  locale: 'fr',
  locales: [frLocale],
  headerToolbar: {
    left: 'prev,next today',
    center: 'title',
    right: 'dayGridMonth,timeGridWeek,timeGridDay'
  },
  events: filteredEvents.value,
  eventColor: '#22c55e',
  eventDisplay: 'block',
  eventClick: info => {
    eventDetails.value = {
      terrain: info.event.extendedProps.terrain,
      client: info.event.extendedProps.client,
      statut: info.event.extendedProps.status,
      debut: info.event.start,
      fin: info.event.end,
    };
    showEventModal.value = true;
  },
}));

const filteredEvents = computed(() => {
  if (!selectedTerrain.value) return events.value;
  return events.value.filter(e => e.terrain_id == selectedTerrain.value);
});

onMounted(async () => {
  const res = await api.get('/dashboard/superadmin/calendar');
  events.value = res.data;
  // Extraire la liste des terrains pour le filtre
  const terrainMap = {};
  events.value.forEach(e => {
    if (!terrainMap[e.terrain_id]) terrainMap[e.terrain_id] = e.terrain;
  });
  terrains.value = Object.entries(terrainMap).map(([id, name]) => ({ id, name }));
});

function formatDate(date) {
  if (!date) return '-';
  return new Date(date).toLocaleString('fr-FR', { dateStyle: 'medium', timeStyle: 'short' });
}
function statusClass(status) {
  if (!status) return '';
  if (status === 'approuvée' || status === 'payée' || status === 'terminée') return 'text-green-700 font-semibold';
  if (status === 'en attente') return 'text-yellow-600 font-semibold';
  if (status === 'rejetée') return 'text-red-600 font-semibold';
  return 'text-gray-700';
}
</script>

<style>
@keyframes fade-in {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}
.animate-fade-in {
  animation: fade-in 0.3s;
}
</style> 