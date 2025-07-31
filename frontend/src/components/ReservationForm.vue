<template>
  <div class="w-full bg-white rounded shadow p-6">
    
    <h2 class="text-2xl font-bold mb-4 text-green-800">Réserver un terrain</h2>
    <form @submit.prevent="submitReservation">
      <div v-if="!props.terrain" class="mb-4">
        <label class="block font-bold mb-1 text-gray-900 text-base">Terrain</label>
        <select v-model="selectedTerrainId" class="w-full px-3 py-2 border rounded text-gray-900 text-base bg-gray-100 focus:bg-white focus:border-green-600" required>
          <option value="" disabled class="text-gray-700">Choisir un terrain</option>
          <option v-for="t in terrains" :key="t.id" :value="t.id" class="text-gray-900">{{ t.name }} ({{ t.location?.name }})</option>
        </select>
      </div>

      <div class="mb-4">
        <label class="block font-bold mb-1 text-gray-900 text-base">Date</label>
        <input
          type="date"
          v-model="date"
          class="w-full px-3 py-2 border rounded text-gray-900 text-base bg-gray-100 focus:bg-white focus:border-green-600 placeholder-gray-700"
          :min="today"
          @change="fetchOccupiedSlots"
          placeholder="jj/mm/aaaa"
        />
      </div>

      <div class="mb-4">
        <label class="block font-bold mb-1 text-gray-900 text-base">Créneau horaire</label>
        <div class="flex gap-2 items-center">
          <input
            type="time"
            v-model="startTime"
            class="px-3 py-2 border rounded text-gray-900 text-base bg-gray-100 focus:bg-white focus:border-green-600 placeholder-gray-700"
            @change="validateSlot"
            placeholder="--:--"
          />
          <span class="text-gray-900 font-bold">à</span>
          <input
            type="time"
            v-model="endTime"
            class="px-3 py-2 border rounded text-gray-900 text-base bg-gray-100 focus:bg-white focus:border-green-600 placeholder-gray-700"
            @change="validateSlot"
            placeholder="--:--"
          />
        </div>

        <div v-if="slotConflict" class="text-red-600 text-sm mt-1 font-bold">
          Ce créneau est déjà réservé.
        </div>

        <div v-if="occupiedSlots.length > 0" class="text-xs text-gray-700 mt-2 font-semibold">
          <span class="text-gray-900">Créneaux déjà réservés ce jour :</span>
          <span v-for="slot in occupiedSlots" :key="slot.id" class="inline-block mr-2 text-gray-900">
            {{ formatTime(slot.start_time) }} - {{ formatTime(slot.end_time) }}
          </span>
        </div>
      </div>
      <button type="button" @click="showPricePreview" class="mb-4 px-4 py-2 bg-blue-600 text-white font-bold rounded hover:bg-blue-700">Aperçu du prix</button>
      <div v-if="pricePreview !== null" class="mb-4 p-3 rounded bg-gray-100 text-gray-900 font-bold text-lg border border-blue-300">
        Prix estimé : {{ pricePreview }} FCFA
      </div>
      <div v-if="priceError" class="mb-4 p-3 rounded bg-red-100 text-red-700 font-bold border border-red-300">
        {{ priceError }}
      </div>
      <br>
      <div class="flex gap-4 mt-4">
        <button
          type="submit"
          :disabled="slotConflict || loading"
          class="bg-green-600 text-white px-6 py-2 rounded font-bold text-lg hover:bg-green-700 disabled:opacity-50"
        >
          Réserver
        </button>
        <button
          type="button"
          :disabled="slotConflict || loading"
          class="bg-yellow-500 text-white px-6 py-2 rounded font-bold text-lg hover:bg-yellow-600 disabled:opacity-50"
          @click="openNegotiationModal"
        >
          Négocier
        </button>
      </div>

      <v-dialog v-model="showNegotiationModal" max-width="500">
        <v-card>
          <v-card-title class="text-lg font-bold text-yellow-700">Négocier le prix</v-card-title>
          <v-card-text>
            <v-text-field
              label="Prix proposé (FCFA)"
              v-model="negotiationPrice"
              type="number"
              min="0"
              required
              outlined
              dense
            />
            <v-textarea
              label="Message à l'admin"
              v-model="negotiationMessage"
              required
              outlined
              dense
              class="mt-4"
            />
            <div v-if="negotiationError" class="mt-2 text-red-600 font-bold">{{ negotiationError }}</div>
            <div v-if="negotiationSuccess" class="mt-2 text-green-600 font-bold">Proposition envoyée !</div>
          </v-card-text>
          <v-card-actions>
            <v-spacer />
            <v-btn color="grey" text @click="closeNegotiationModal">Annuler</v-btn>
            <v-btn color="yellow darken-2" class="text-white font-bold" @click="submitNegotiation" :disabled="!negotiationPrice || !negotiationMessage">Envoyer</v-btn>
          </v-card-actions>
        </v-card>
      </v-dialog>

      <div v-if="success" class="mt-4 text-green-600 font-bold">Réservation enregistrée !</div>
      <div v-if="error" class="mt-4 text-red-600 font-bold">{{ error }}</div>
    </form>
  </div>
</template>

<script setup>
import { ref, watch, onMounted, computed } from 'vue';
import api from '@/plugins/axios';

const props = defineProps({
  terrainId: Number,
  terrain: Object // nouvelle prop
});

const emit = defineEmits(['reserved']);

const terrains = ref([]);
const selectedTerrainId = ref(props.terrainId || '');
const date = ref('');
const startTime = ref('');
const endTime = ref('');
const occupiedSlots = ref([]);
const slotConflict = ref(false);
const loading = ref(false);
const success = ref(false);
const error = ref('');
const calculatedPrice = ref(null);
const pricePreview = ref(null);
const priceError = ref('');

const showNegotiationModal = ref(false);
const negotiationPrice = ref(null);
const negotiationMessage = ref('');
const negotiationError = ref('');
const negotiationSuccess = ref(false);

const today = computed(() => new Date().toISOString().split('T')[0]);

onMounted(async () => {
  if (!props.terrainId) {
    const res = await api.get('/terrains');
    terrains.value = res.data;
  }
});

watch([selectedTerrainId, date, startTime, endTime], () => {
  calculatePrice();
});

watch(date, () => {
  if ((selectedTerrainId.value || props.terrainId || (props.terrain && props.terrain.id)) && date.value) {
    fetchOccupiedSlots();
  }
});

async function fetchOccupiedSlots() {
  occupiedSlots.value = [];
  slotConflict.value = false;
  const terrainIdToUse = selectedTerrainId.value || props.terrainId || (props.terrain && props.terrain.id);
  if (!terrainIdToUse || !date.value) return;
  try {
    const res = await api.get('/reservations', {
      params: {
        terrain_id: terrainIdToUse,
        date: date.value,
      },
    });

    occupiedSlots.value = res.data.filter(r =>
      r.date === date.value && (r.status === 'en attente' || r.status === 'approuvée')
    );

    validateSlot();
  } catch (e) {
    occupiedSlots.value = [];
  }
}

function validateSlot() {
  slotConflict.value = false;
  if (!startTime.value || !endTime.value) return;
  const start = startTime.value;
  const end = endTime.value;
  
  // Nouvelle logique : permettre les réservations consécutives
  // Une réservation peut commencer exactement quand une autre se termine
  slotConflict.value = occupiedSlots.value.some(slot => {
    // Vérifier si la nouvelle réservation chevauche une réservation existante
    return (
      // La nouvelle réservation commence pendant qu'une autre est en cours
      (start < slot.end_time && end > slot.start_time) ||
      // La nouvelle réservation englobe complètement une réservation existante
      (start <= slot.start_time && end >= slot.end_time)
    );
  });
}

function calculatePrice() {
  calculatedPrice.value = null;

  const terrain = terrains.value.find(t => t.id === (selectedTerrainId.value || props.terrainId));
  if (!terrain || !date.value || !startTime.value || !endTime.value) return;

  const [startH, startM] = startTime.value.split(':').map(Number);
  const [endH, endM] = endTime.value.split(':').map(Number);

  const startMinutes = startH * 60 + startM;
  const endMinutes = endH * 60 + endM;

  if (endMinutes <= startMinutes) return;

  let total = 0;

  for (let m = startMinutes; m < endMinutes; m++) {
    const hour = Math.floor(m / 60);
    if (hour >= 6 && hour < 18) {
      total += terrain.day_price / 60;
    } else {
      total += terrain.night_price / 60;
    }
  }

  calculatedPrice.value = Math.round(total);
}

function formatTime(t) {
  if (!t) return '-';
  return t.slice(0, 5);
}

function showPricePreview() {
  priceError.value = '';
  pricePreview.value = null;
  // Utiliser props.terrain si présent, sinon chercher dans la liste
  let terrain = props.terrain;
  if (!terrain) {
    const terrainIdToUse = props.terrainId || selectedTerrainId.value;
    terrain = terrains.value.find(t => t.id === terrainIdToUse);
  }
  if (!terrain) {
    priceError.value = 'Veuillez sélectionner un terrain.';
    return;
  }
  if (!date.value) {
    priceError.value = 'Veuillez sélectionner une date.';
    return;
  }
  if (!startTime.value || !endTime.value) {
    priceError.value = 'Veuillez sélectionner une heure de début et de fin.';
    return;
  }
  if (!/^\d{2}:\d{2}$/.test(startTime.value) || !/^\d{2}:\d{2}$/.test(endTime.value)) {
    priceError.value = 'Format d\'heure invalide.';
    return;
  }
  const start = parseInt(startTime.value.split(':')[0]);
  const end = parseInt(endTime.value.split(':')[0]);
  if (isNaN(start) || isNaN(end) || start >= end) {
    priceError.value = 'Veuillez choisir un créneau horaire valide.';
    return;
  }
  let total = 0;
  let current = start;
  while (current < end) {
    if (current >= 6 && current < 18) {
      total += terrain.day_price;
    } else {
      total += terrain.night_price;
    }
    current++;
  }
  pricePreview.value = total;
}

async function submitReservation() {
  error.value = '';
  success.value = false;
  if (slotConflict.value) return;
  loading.value = true;
  try {
    // Correction ici :
    const terrain_id = props.terrain ? props.terrain.id : (selectedTerrainId.value || props.terrainId);
    await api.post('/reservations', {
      terrain_id,
      date: date.value,
      start_time: startTime.value,
      end_time: endTime.value,
    });
    success.value = true;
    emit('reserved');
    // Reset form
    startTime.value = '';
    endTime.value = '';
    fetchOccupiedSlots();
  } catch (e) {
    error.value = e.response?.data?.message || 'Erreur lors de la réservation.';
  } finally {
    loading.value = false;
  }
}

function openNegotiationModal() {
  negotiationPrice.value = pricePreview.value || calculatedPrice.value || '';
  negotiationMessage.value = '';
  negotiationError.value = '';
  negotiationSuccess.value = false;
  showNegotiationModal.value = true;
}
function closeNegotiationModal() {
  showNegotiationModal.value = false;
}
async function submitNegotiation() {
  negotiationError.value = '';
  negotiationSuccess.value = false;
  const terrainIdToUse = props.terrainId || selectedTerrainId.value || (props.terrain && props.terrain.id);
  if (!terrainIdToUse || !date.value || !startTime.value || !endTime.value) {
    negotiationError.value = 'Veuillez remplir tous les champs.';
    return;
  }
  try {
    const res = await api.post('/reservations/negociate', {
      terrain_id: terrainIdToUse,
      date: date.value,
      start_time: startTime.value,
      end_time: endTime.value,
      proposed_price: negotiationPrice.value,
      message: negotiationMessage.value,
    });
    negotiationSuccess.value = true;
    // Optionnel : émettre un événement ou rediriger vers la messagerie de négociation
    setTimeout(() => {
      showNegotiationModal.value = false;
      // emit('negotiationStarted', res.data); // à utiliser si besoin
    }, 1200);
  } catch (e) {
    negotiationError.value = e.response?.data?.message || 'Erreur lors de la négociation.';
  }
}
</script>
