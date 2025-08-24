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
    <div v-if="showEventModal" class="fixed inset-0 z-50 flex items-center justify-center bg-transparent backdrop-blur-sm" @click.self="showEventModal = false">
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
        <div class="flex justify-end mt-6 gap-2">
          <button 
            v-if="eventDetails.reservation_id && canCancelReservation(eventDetails)"
            @click="openCancelConfirmation(eventDetails.reservation_id)"
            class="px-4 py-2 rounded bg-red-600 text-white font-bold hover:bg-red-700 transition-colors duration-200"
          >
            ❌ Annuler
          </button>
          <button @click="showEventModal = false" class="px-4 py-2 rounded bg-green-600 text-white font-bold hover:bg-green-700">Fermer</button>
        </div>
      </div>
    </div>
    
    <!-- Modal de confirmation d'annulation moderne -->
    <div v-if="showCancelConfirmation" class="fixed inset-0 z-[9999] flex items-center justify-center p-4">
      <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" @click="closeCancelConfirmation"></div>
      <div class="relative bg-gradient-to-b from-red-50 via-white to-red-50 rounded-3xl border-2 border-red-200 shadow-2xl max-w-md w-full transform transition-all duration-300 animate-fade-in">
        <!-- Header avec icône -->
        <div class="text-center p-6 border-b border-red-200">
          <div class="w-20 h-20 bg-gradient-to-r from-red-500 to-red-600 rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg">
            <span class="text-3xl">⚠️</span>
          </div>
          <h3 class="text-2xl font-bold text-red-700 mb-2">Confirmer l'annulation</h3>
          <p class="text-gray-600">Cette action est irréversible</p>
        </div>
        
        <!-- Contenu -->
        <div class="p-6">
          <div class="bg-red-50 border-2 border-red-200 rounded-2xl p-4 mb-6">
            <div class="flex items-start gap-3">
              <span class="text-red-600 text-xl mt-1">ℹ️</span>
              <div>
                <p class="text-red-800 font-semibold mb-2">Réservation à annuler</p>
                <div class="space-y-2 text-sm text-red-700">
                  <p><span class="font-semibold">Terrain :</span> {{ eventDetails.terrain }}</p>
                  <p><span class="font-semibold">Client :</span> {{ eventDetails.client }}</p>
                  <p><span class="font-semibold">Date :</span> {{ formatDate(eventDetails.debut) }}</p>
                  <p><span class="font-semibold">Statut :</span> <span :class="statusClass(eventDetails.statut)">{{ eventDetails.statut }}</span></p>
                </div>
              </div>
            </div>
          </div>
          
          <div class="bg-yellow-50 border-2 border-yellow-200 rounded-2xl p-4 mb-6">
            <div class="flex items-start gap-3">
              <span class="text-yellow-600 text-xl mt-1">⚠️</span>
              <div>
                <p class="text-yellow-800 font-semibold">Attention</p>
                <p class="text-yellow-700 text-sm mt-1">
                  L'annulation de cette réservation libérera le créneau pour d'autres clients. 
                  Cette action ne peut pas être annulée.
                </p>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Boutons d'action -->
        <div class="flex gap-3 p-6 pt-0">
          <button 
            @click="closeCancelConfirmation"
            class="flex-1 px-6 py-4 bg-gray-500 text-white font-bold rounded-2xl hover:bg-gray-600 transition-all duration-300 shadow-lg transform hover:scale-105"
          >
            Annuler
          </button>
          <button 
            @click="confirmCancelReservation"
            class="flex-1 px-6 py-4 bg-gradient-to-r from-red-500 to-red-600 text-white font-bold rounded-2xl hover:from-red-600 hover:to-red-700 transition-all duration-300 shadow-lg transform hover:scale-105"
          >
            Confirmer l'annulation
          </button>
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
import { useToast } from 'vue-toastification';

const toast = useToast();
const events = ref([]);
const terrains = ref([]);
const locations = ref([]);
const selectedTerrain = ref('');
const selectedStatus = ref('');
const selectedLocation = ref('');

const showEventModal = ref(false);
const eventDetails = ref({});
const showCancelConfirmation = ref(false);
const reservationToCancel = ref(null);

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
      reservation_id: info.event.id,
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

function canCancelReservation(eventDetails) {
  // Les superadmins peuvent annuler toutes les réservations sauf celles terminées
  return !['terminée'].includes(eventDetails.statut);
}

function openCancelConfirmation(reservationId) {
  reservationToCancel.value = reservationId;
  showEventModal.value = false; // Fermer le modal des détails
  showCancelConfirmation.value = true; // Ouvrir le modal de confirmation
}

function closeCancelConfirmation() {
  showCancelConfirmation.value = false;
  reservationToCancel.value = null;
}

async function confirmCancelReservation() {
  if (!reservationToCancel.value) return;
  
  try {
    await api.delete(`/reservations/${reservationToCancel.value}`);
    toast.success('Réservation annulée avec succès !');
    closeCancelConfirmation();
    await loadCalendarData(); // Recharger les données
  } catch (error) {
    toast.error(error.response?.data?.message || 'Erreur lors de l\'annulation de la réservation.');
  }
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