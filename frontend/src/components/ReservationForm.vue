<template>
  <div class="max-w-lg mx-auto bg-white rounded shadow p-6">
    <h2 class="text-xl font-bold mb-4">Réserver un terrain</h2>
    <form @submit.prevent="submitReservation">
      <div v-if="!terrainId" class="mb-4">
        <label class="block font-semibold mb-1">Terrain</label>
        <select v-model="selectedTerrainId" class="w-full px-3 py-2 border rounded" required>
          <option value="" disabled>Choisir un terrain</option>
          <option v-for="t in terrains" :key="t.id" :value="t.id">{{ t.name }} ({{ t.location?.name }})</option>
        </select>
      </div>
      <div class="mb-4">
        <label class="block font-semibold mb-1">Date</label>
        <input type="date" v-model="date" class="w-full px-3 py-2 border rounded" :min="today" required @change="fetchOccupiedSlots" />
      </div>
      <div class="mb-4">
        <label class="block font-semibold mb-1">Créneau horaire</label>
        <div class="flex gap-2 items-center">
          <input type="time" v-model="startTime" class="px-3 py-2 border rounded" required :min="'06:00'" :max="'23:00'" @change="validateSlot" />
          <span>à</span>
          <input type="time" v-model="endTime" class="px-3 py-2 border rounded" required :min="startTime || '06:00'" :max="'23:59'" @change="validateSlot" />
        </div>
        <div v-if="slotConflict" class="text-red-600 text-sm mt-1">Ce créneau est déjà réservé.</div>
        <div v-if="occupiedSlots.length > 0" class="text-xs text-gray-500 mt-2">
          Créneaux déjà réservés ce jour :
          <span v-for="slot in occupiedSlots" :key="slot.id" class="inline-block mr-2">
            {{ formatTime(slot.start_time) }} - {{ formatTime(slot.end_time) }}
          </span>
        </div>
      </div>
      <button type="submit" :disabled="slotConflict || loading" class="bg-green-600 text-white px-6 py-2 rounded font-semibold hover:bg-green-700 disabled:opacity-50">Réserver</button>
      <div v-if="success" class="mt-4 text-green-600">Réservation enregistrée !</div>
      <div v-if="error" class="mt-4 text-red-600">{{ error }}</div>
    </form>
  </div>
</template>

<script setup>
import { ref, watch, onMounted, computed } from 'vue';
import api from '@/plugins/axios';

const props = defineProps({
  terrainId: Number,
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

const today = computed(() => new Date().toISOString().split('T')[0]);

onMounted(async () => {
  if (!props.terrainId) {
    const res = await api.get('/terrains');
    terrains.value = res.data;
  }
});

watch([selectedTerrainId, date], () => {
  if (selectedTerrainId.value && date.value) fetchOccupiedSlots();
});

async function fetchOccupiedSlots() {
  occupiedSlots.value = [];
  slotConflict.value = false;
  if (!(selectedTerrainId.value || props.terrainId) || !date.value) return;
  try {
    const res = await api.get(`/reservations`, {
      params: {
        terrain_id: selectedTerrainId.value || props.terrainId,
        date: date.value,
      },
    });
    occupiedSlots.value = res.data.filter(r => r.status !== 'annulée');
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
  slotConflict.value = occupiedSlots.value.some(slot =>
    (start < slot.end_time && end > slot.start_time)
  );
}

function formatTime(t) {
  if (!t) return '-';
  return t.slice(0, 5);
}

async function submitReservation() {
  error.value = '';
  success.value = false;
  if (slotConflict.value) return;
  loading.value = true;
  try {
    await api.post('/reservations', {
      terrain_id: selectedTerrainId.value || props.terrainId,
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
</script> 