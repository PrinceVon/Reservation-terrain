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
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import FullCalendar from '@fullcalendar/vue3';
import dayGridPlugin from '@fullcalendar/daygrid';
import timeGridPlugin from '@fullcalendar/timegrid';
import interactionPlugin from '@fullcalendar/interaction';
import api from '@/plugins/axios';

const events = ref([]);
const terrains = ref([]);
const selectedTerrain = ref('');

const calendarOptions = computed(() => ({
  plugins: [dayGridPlugin, timeGridPlugin, interactionPlugin],
  initialView: 'dayGridMonth',
  headerToolbar: {
    left: 'prev,next today',
    center: 'title',
    right: 'dayGridMonth,timeGridWeek,timeGridDay'
  },
  events: filteredEvents.value,
  eventColor: '#22c55e',
  eventDisplay: 'block',
  eventClick: info => {
    alert(
      `Réservation\nTerrain: ${info.event.extendedProps.terrain}\nClient: ${info.event.extendedProps.client}\nStatut: ${info.event.extendedProps.status}\nDébut: ${info.event.start.toLocaleString()}\nFin: ${info.event.end.toLocaleString()}`
    );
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
</script>

<style>
@import '@fullcalendar/core/main.css';
@import '@fullcalendar/daygrid/main.css';
@import '@fullcalendar/timegrid/main.css';
</style> 