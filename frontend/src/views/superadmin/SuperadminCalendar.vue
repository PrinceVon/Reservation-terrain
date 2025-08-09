<template>
  <div class="p-4 md:p-8">
    <h1 class="text-2xl font-bold text-green-700 mb-6">Calendrier des réservations (tous terrains)</h1>
    <div class="mb-4 flex flex-wrap gap-4 items-center">
      <div class="flex items-center gap-2">
        <label class="font-semibold">Filtrer par terrain :</label>
        <select v-model="selectedTerrain" class="border-2 border-green-500 bg-green-100 text-green-900 font-bold rounded px-3 py-2 focus:ring-2 focus:ring-green-400 focus:border-green-600 transition-all duration-200 shadow">
          <option value="" class="bg-white text-green-900">Tous</option>
          <option v-for="t in terrains" :key="t.id" :value="t.id" class="bg-white text-green-900">{{ t.name }}</option>
        </select>
      </div>
      
      <div class="flex items-center gap-2">
        <label class="font-semibold">Filtrer par statut :</label>
        <select v-model="selectedStatus" class="border-2 border-blue-500 bg-blue-100 text-blue-900 font-bold rounded px-3 py-2 focus:ring-2 focus:ring-blue-400 focus:border-blue-600 transition-all duration-200 shadow">
          <option value="" class="bg-white text-blue-900">Tous</option>
          <option value="en attente" class="bg-white text-blue-900">En attente</option>
          <option value="approuvée" class="bg-white text-blue-900">Approuvée</option>
          <option value="payée" class="bg-white text-blue-900">Payée</option>
        </select>
      </div>
      
      <div class="flex items-center gap-2">
        <label class="font-semibold">Filtrer par localité :</label>
        <select v-model="selectedLocation" class="border-2 border-purple-500 bg-purple-100 text-purple-900 font-bold rounded px-3 py-2 focus:ring-2 focus:ring-purple-400 focus:border-purple-600 transition-all duration-200 shadow">
          <option value="" class="bg-white text-purple-900">Toutes</option>
          <option v-for="loc in locations" :key="loc.id" :value="loc.id" class="bg-white text-purple-900">{{ loc.name }}</option>
        </select>
      </div>
      
      <button @click="refreshCalendar" class="px-3 py-1 bg-green-600 text-white rounded hover:bg-green-700">
        Actualiser
      </button>
    </div>
    <FullCalendar
      :options="calendarOptions"
      class="bg-white rounded shadow p-2"
    />
    <!-- Modal moderne -->
    <div v-if="showEventModal" class="fixed inset-0 z-70 flex items-center justify-center bg-transparent backdrop-blur-sm" @click.self="showEventModal = false">
      <div class="bg-white rounded-lg shadow-lg p-6 w-full max-w-md relative animate-fade-in">
        <button @click="showEventModal = false" class="absolute top-2 right-2 text-gray-500 hover:text-red-600 text-2xl">&times;</button>
        <h2 class="text-xl font-bold mb-4 text-green-700">Détail de la réservation</h2>
        <div class="mb-2"><span class="font-semibold">Terrain :</span> {{ eventDetails.terrain }}</div>
        <div class="mb-2"><span class="font-semibold">Client :</span> {{ eventDetails.client }}</div>
        <div class="mb-2"><span class="font-semibold">Statut :</span> <span :class="statusClass(eventDetails.statut)">{{ eventDetails.statut }}</span></div>
        <div class="mb-2"><span class="font-semibold">Début :</span> {{ formatDate(eventDetails.debut) }}</div>
        <div class="mb-2"><span class="font-semibold">Fin :</span> {{ formatDate(eventDetails.fin) }}</div>
        <div v-if="eventDetails.count > 1" class="mb-2">
          <span class="font-semibold text-orange-600">⚠️ {{ eventDetails.count }} réservations identiques détectées</span>
        </div>
        <div class="flex justify-end mt-6">
          <button @click="showEventModal = false" class="px-4 py-2 rounded bg-green-600 text-white font-bold hover:bg-green-700">Fermer</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed, watch } from 'vue';
import FullCalendar from '@fullcalendar/vue3';
import dayGridPlugin from '@fullcalendar/daygrid';
import timeGridPlugin from '@fullcalendar/timegrid';
import interactionPlugin from '@fullcalendar/interaction';
import frLocale from '@fullcalendar/core/locales/fr';
import api from '@/plugins/axios';

const events = ref([]);
const terrains = ref([]);
const locations = ref([]);
const selectedTerrain = ref('');
const selectedStatus = ref('');
const selectedLocation = ref('');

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
  eventOverlap: false,
  slotEventOverlap: false,
  eventClick: info => {
    eventDetails.value = {
      terrain: info.event.extendedProps.terrain,
      client: info.event.extendedProps.client,
      statut: info.event.extendedProps.status,
      debut: info.event.start,
      fin: info.event.end,
      count: info.event.extendedProps.count || 1,
    };
    showEventModal.value = true;
  },
  eventDidMount: function(info) {
    // Ajouter des informations supplémentaires à l'événement
    info.el.title = `${info.event.extendedProps.terrain} - ${info.event.extendedProps.client} (${info.event.extendedProps.status})`;
  },
}));

const filteredEvents = computed(() => {
  let filtered = events.value;
  
  if (selectedTerrain.value) {
    filtered = filtered.filter(e => e.terrain_id == selectedTerrain.value);
  }
  
  return filtered;
});

async function loadCalendarData() {
  try {
    const params = {};
    if (selectedStatus.value) params.status = selectedStatus.value;
    if (selectedLocation.value) params.location_id = selectedLocation.value;
    
    const res = await api.get('/dashboard/superadmin/calendar', { params });
    
    // Dédupliquer les événements côté frontend
    const uniqueEvents = [];
    const seenEvents = new Set();
    
    res.data.forEach(event => {
      const eventKey = `${event.terrain_id}-${event.start}-${event.end}`;
      if (!seenEvents.has(eventKey)) {
        seenEvents.add(eventKey);
        uniqueEvents.push(event);
      }
    });
    
    events.value = uniqueEvents;
    
  // Extraire la liste des terrains pour le filtre
  const terrainMap = {};
  events.value.forEach(e => {
    if (!terrainMap[e.terrain_id]) terrainMap[e.terrain_id] = e.terrain;
  });
  terrains.value = Object.entries(terrainMap).map(([id, name]) => ({ id, name }));
  } catch (error) {
    console.error('Erreur lors du chargement du calendrier:', error);
  }
}

async function loadLocations() {
  try {
    const res = await api.get('/locations');
    locations.value = res.data;
  } catch (error) {
    console.error('Erreur lors du chargement des localités:', error);
  }
}

async function refreshCalendar() {
  await loadCalendarData();
}

onMounted(async () => {
  await Promise.all([loadCalendarData(), loadLocations()]);
});

// Watchers pour recharger les données quand les filtres changent
watch([selectedStatus, selectedLocation], async () => {
  await loadCalendarData();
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