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
        <label class="block font-bold mb-1 text-gray-900 text-base">Date de début</label>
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
        <label class="block font-bold mb-1 text-gray-900 text-base">Date de fin (optionnel)</label>
        <input
          type="date"
          v-model="endDate"
          class="w-full px-3 py-2 border rounded text-gray-900 text-base bg-gray-100 focus:bg-white focus:border-green-600 placeholder-gray-700"
          :min="date"
          @change="fetchOccupiedSlots"
          placeholder="jj/mm/aaaa"
        />
        <small class="text-gray-600 text-sm">Laissez vide si la réservation se termine le même jour</small>
      </div>

      <div class="mb-4">
        <label class="block font-bold mb-1 text-gray-900 text-base">Heure de début</label>
        <input
          type="time"
          v-model="startTime"
          class="w-full px-3 py-2 border rounded text-gray-900 text-base bg-gray-100 focus:bg-white focus:border-green-600 placeholder-gray-700"
          @change="calculateEndTimeAndPrice"
          placeholder="--:--"
        />
      </div>

      <div class="mb-4">
        <label class="block font-bold mb-1 text-gray-900 text-base">Durée</label>
        <div class="flex gap-2 items-center">
          <select 
            v-model="durationHours" 
            class="px-3 py-2 border rounded text-gray-900 text-base bg-gray-100 focus:bg-white focus:border-green-600"
            @change="calculateEndTimeAndPrice"
          >
            <option value="0">0h</option>
            <option value="1">1h</option>
            <option value="2">2h</option>
            <option value="3">3h</option>
            <option value="4">4h</option>
            <option value="5">5h</option>
            <option value="6">6h</option>
            <option value="7">7h</option>
            <option value="8">8h</option>
            <option value="9">9h</option>
            <option value="10">10h</option>
            <option value="11">11h</option>
            <option value="12">12h</option>
          </select>
          <span class="text-gray-900 font-bold">et</span>
          <select 
            v-model="durationMinutes" 
            class="px-3 py-2 border rounded text-gray-900 text-base bg-gray-100 focus:bg-white focus:border-green-600"
            @change="calculateEndTimeAndPrice"
          >
            <option value="0">0min</option>
            <option value="15">15min</option>
            <option value="30">30min</option>
          </select>
        </div>
      </div>

      <div class="mb-4">
        <label class="block font-bold mb-1 text-gray-900 text-base">Heure de fin calculée</label>
        <div class="px-3 py-2 border rounded text-gray-900 text-base bg-gray-50">
          {{ calculatedEndTime || '--:--' }}
        </div>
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

      <div v-if="calculatedPrice !== null" class="mb-4 p-3 rounded bg-blue-100 text-blue-900 font-bold text-lg border border-blue-300">
        Prix calculé : {{ calculatedPrice }} FCFA
      </div>
      <div v-if="priceError" class="mb-4 p-3 rounded bg-red-100 text-red-700 font-bold border border-red-300">
        {{ priceError }}
      </div>
      <br>
      <div class="flex gap-4 mt-4">
        <button
          type="submit"
          :disabled="slotConflict || loading || !canSubmit"
          class="bg-green-600 text-white px-6 py-2 rounded font-bold text-lg hover:bg-green-700 disabled:opacity-50"
        >
          Réserver
        </button>
        <button
          type="button"
          :disabled="slotConflict || loading || !canSubmit"
          class="bg-yellow-500 text-white px-6 py-2 rounded font-bold text-lg hover:bg-yellow-600 disabled:opacity-50"
          @click="openNegotiationModal"
        >
          Négocier
        </button>
      </div>

      <v-dialog v-model="showNegotiationModal" max-width="600" persistent>
        <v-card class="bg-gradient-to-br from-yellow-50 to-orange-50 border-2 border-yellow-200 rounded-2xl shadow-2xl">
          <!-- Header moderne -->
          <div class="bg-gradient-to-r from-yellow-500 to-orange-500 p-6 rounded-t-2xl">
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center">
                  <span class="text-2xl">💰</span>
                </div>
                <div>
                  <h2 class="text-2xl font-black text-white">Négocier le prix</h2>
                  <p class="text-yellow-100 text-sm">Proposez un prix personnalisé</p>
                </div>
              </div>
              <button @click="closeNegotiationModal" class="text-white hover:text-yellow-200 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
              </button>
            </div>
          </div>

          <!-- Contenu -->
          <div class="p-8">
            <div class="space-y-6">
              <!-- Prix proposé -->
              <div>
                <label class="block text-lg font-bold text-gray-800 mb-3">Prix proposé (FCFA)</label>
                <div class="relative">
                  <input
                    v-model="negotiationPrice"
                    type="number"
                    min="0"
                    required
                    class="w-full px-4 py-4 text-lg border-4 border-yellow-500 rounded-xl bg-white focus:border-yellow-700 focus:ring-4 focus:ring-yellow-300 transition-all duration-300 shadow-lg"
                    placeholder="Entrez votre prix"
                  />
                  <div class="absolute right-4 top-1/2 transform -translate-y-1/2 text-yellow-700 font-bold">
                    FCFA
                  </div>
                </div>
              </div>

              <!-- Message -->
              <div>
                <label class="block text-lg font-bold text-gray-800 mb-3">Message à l'admin</label>
                <textarea
                  v-model="negotiationMessage"
                  required
                  rows="4"
                  class="w-full px-4 py-4 text-lg border-4 border-yellow-500 rounded-xl bg-white focus:border-yellow-700 focus:ring-4 focus:ring-yellow-300 transition-all duration-300 resize-none shadow-lg"
                  placeholder="Expliquez pourquoi vous proposez ce prix..."
                ></textarea>
              </div>

              <!-- Messages d'erreur/succès -->
              <div v-if="negotiationError" class="p-4 bg-red-100 border-2 border-red-300 rounded-xl">
                <div class="flex items-center gap-2">
                  <span class="text-red-600">⚠️</span>
                  <span class="text-red-700 font-semibold">{{ negotiationError }}</span>
                </div>
              </div>
              
              <div v-if="negotiationSuccess" class="p-4 bg-green-100 border-2 border-green-300 rounded-xl">
                <div class="flex items-center gap-2">
                  <span class="text-green-600">✅</span>
                  <span class="text-green-700 font-semibold">Proposition envoyée avec succès !</span>
                </div>
              </div>
            </div>

            <!-- Actions -->
            <div class="flex gap-4 mt-8">
              <button
                @click="closeNegotiationModal"
                class="flex-1 px-6 py-4 bg-gray-200 text-gray-700 font-bold rounded-xl hover:bg-gray-300 transition-all duration-300"
              >
                Annuler
              </button>
              <button
                @click="submitNegotiation"
                :disabled="!negotiationPrice || !negotiationMessage"
                class="flex-1 px-6 py-4 bg-gradient-to-r from-yellow-500 to-orange-500 text-white font-bold rounded-xl hover:from-yellow-600 hover:to-orange-600 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-300 shadow-lg"
              >
                Envoyer la proposition
              </button>
            </div>
          </div>
        </v-card>
      </v-dialog>
    </form>
  </div>
</template>

<script setup>
import { ref, watch, onMounted, computed } from 'vue';
import { useToast } from 'vue-toastification';
import api from '@/plugins/axios';

const toast = useToast();

const props = defineProps({
  terrainId: Number,
  terrain: Object // nouvelle prop
});

const emit = defineEmits(['reserved']);

const terrains = ref([]);
const selectedTerrainId = ref(props.terrainId || '');
const date = ref('');
const endDate = ref('');
const startTime = ref('');
const durationHours = ref('1');
const durationMinutes = ref('0');
const calculatedEndTime = ref('');
const occupiedSlots = ref([]);
const slotConflict = ref(false);
const loading = ref(false);
const calculatedPrice = ref(null);
const priceError = ref('');

const showNegotiationModal = ref(false);
const negotiationPrice = ref(null);
const negotiationMessage = ref('');
const negotiationError = ref('');
const negotiationSuccess = ref(false);

const today = computed(() => new Date().toISOString().split('T')[0]);

const canSubmit = computed(() => {
  return startTime.value && 
         durationHours.value !== '' && 
         durationMinutes.value !== '' && 
         calculatedEndTime.value && 
         calculatedPrice.value > 0 && 
         !slotConflict.value;
});

onMounted(async () => {
  if (!props.terrainId) {
    const res = await api.get('/terrains');
    terrains.value = res.data;
  }
});

watch([selectedTerrainId, date, startTime, durationHours, durationMinutes], () => {
  calculateEndTimeAndPrice();
});

watch(date, () => {
  if ((selectedTerrainId.value || props.terrainId || (props.terrain && props.terrain.id)) && date.value) {
    fetchOccupiedSlots();
  }
});

function calculateEndTimeAndPrice() {
  calculatedEndTime.value = '';
  calculatedPrice.value = null;
  priceError.value = '';
  
  if (!startTime.value || durationHours.value === '' || durationMinutes.value === '') {
    return;
  }

  // Calculer l'heure de fin
  const [startH, startM] = startTime.value.split(':').map(Number);
  const totalStartMinutes = startH * 60 + startM;
  const totalDurationMinutes = parseInt(durationHours.value) * 60 + parseInt(durationMinutes.value);
  const totalEndMinutes = totalStartMinutes + totalDurationMinutes;
  
  const endH = Math.floor(totalEndMinutes / 60) % 24;
  const endM = totalEndMinutes % 60;
  
  calculatedEndTime.value = `${endH.toString().padStart(2, '0')}:${endM.toString().padStart(2, '0')}`;
  
  // Calculer le prix
  calculatePrice();
  
  // Valider le créneau
  validateSlot();
}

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

    // Filtrer et trier les créneaux occupés par ordre chronologique
    occupiedSlots.value = res.data
      .filter(r => 
        r.date === date.value && 
        ['en attente', 'approuvée', 'payée'].includes(r.status)
      )
      .sort((a, b) => a.start_time.localeCompare(b.start_time));

    validateSlot();
  } catch (e) {
    occupiedSlots.value = [];
  }
}

function validateSlot() {
  slotConflict.value = false;
  if (!startTime.value || !calculatedEndTime.value) return;
  
  const start = startTime.value;
  const end = calculatedEndTime.value;
  
  // Logique corrigée : permettre les réservations consécutives
  slotConflict.value = occupiedSlots.value.some(slot => {
    // Convertir en minutes pour comparaison numérique
    const startMinutes = parseInt(start.split(':')[0]) * 60 + parseInt(start.split(':')[1]);
    const endMinutes = parseInt(end.split(':')[0]) * 60 + parseInt(end.split(':')[1]);
    const slotStartMinutes = parseInt(slot.start_time.split(':')[0]) * 60 + parseInt(slot.start_time.split(':')[1]);
    const slotEndMinutes = parseInt(slot.end_time.split(':')[0]) * 60 + parseInt(slot.end_time.split(':')[1]);
    
    // Gestion spéciale pour les réservations qui traversent minuit
    if (endMinutes < startMinutes) {
      if (slotEndMinutes < slotStartMinutes) {
        return (startMinutes < slotEndMinutes && endMinutes > slotStartMinutes);
      } else {
        return startMinutes < slotEndMinutes;
      }
    } else {
      if (slotEndMinutes < slotStartMinutes) {
        return endMinutes > slotStartMinutes;
      } else {
        const condition1 = startMinutes < slotEndMinutes;
        const condition2 = endMinutes > slotStartMinutes;
        return condition1 && condition2;
      }
    }
  });
}

function calculatePrice() {
  calculatedPrice.value = null;
  priceError.value = '';

  const terrain = terrains.value.find(t => t.id === (selectedTerrainId.value || props.terrainId)) || props.terrain;
  if (!terrain || !startTime.value || !calculatedEndTime.value) return;

  const [startH, startM] = startTime.value.split(':').map(Number);
  const [endH, endM] = calculatedEndTime.value.split(':').map(Number);

  const startMinutes = startH * 60 + startM;
  const endMinutes = endH * 60 + endM;

  if (endMinutes <= startMinutes) return;

  // Calculer la durée totale en minutes
  const totalDurationMinutes = endMinutes - startMinutes;
  
  // Calculer le prix selon la durée
  let total = 0;
  
  // Si c'est une réservation multi-jours
  if (endDate.value && endDate.value !== date.value) {
    const startDate = new Date(date.value);
    const endDateObj = new Date(endDate.value);
    
    // Calculer pour chaque jour
    const currentDate = new Date(startDate);
    while (currentDate <= endDateObj) {
      let dayStart = startH;
      let dayEnd = endH;
      
      // Si c'est le premier jour, commencer à start
      if (currentDate.getTime() === startDate.getTime()) {
        dayStart = startH;
      } else {
        dayStart = 0;
      }
      
      // Si c'est le dernier jour, finir à end
      if (currentDate.getTime() === endDateObj.getTime()) {
        dayEnd = endH;
      } else {
        dayEnd = 24;
      }
      
      // Calculer pour ce jour
      for (let hour = dayStart; hour < dayEnd; hour++) {
        if (hour >= 6 && hour < 18) {
          total += terrain.day_price;
        } else {
          total += terrain.night_price;
        }
      }
      
      currentDate.setDate(currentDate.getDate() + 1);
    }
  } else {
    // Réservation sur une seule journée
    for (let hour = startH; hour < endH; hour++) {
      if (hour >= 6 && hour < 18) {
        total += terrain.day_price;
      } else {
        total += terrain.night_price;
      }
    }
  }
  
  // Ajuster le prix selon la durée exacte (15min = 1/4, 30min = 1/2)
  const hours = Math.floor(totalDurationMinutes / 60);
  const minutes = totalDurationMinutes % 60;
  
  // Déterminer le prix horaire selon l'heure de début
  const startHour = startH;
  const hourlyPrice = (startHour >= 6 && startHour < 18) ? terrain.day_price : terrain.night_price;
  
  let finalPrice = 0;
  
  // Si moins d'une heure, calculer proportionnellement
  if (hours === 0) {
    if (minutes === 15) {
      finalPrice = hourlyPrice / 4; // 15min = 1/4 du prix horaire
    } else if (minutes === 30) {
      finalPrice = hourlyPrice / 2; // 30min = 1/2 du prix horaire
    }
  } else {
    // Pour les heures complètes + minutes
    if (minutes === 15) {
      finalPrice = (hours * hourlyPrice) + (hourlyPrice / 4); // heures + 1/4 d'heure
    } else if (minutes === 30) {
      finalPrice = (hours * hourlyPrice) + (hourlyPrice / 2); // heures + 1/2 d'heure
    } else {
      // Heures complètes uniquement
      finalPrice = hours * hourlyPrice;
    }
  }
  
  calculatedPrice.value = Math.round(finalPrice);
}

function formatTime(t) {
  if (!t) return '-';
  return t.slice(0, 5);
}

async function submitReservation() {
  if (slotConflict.value || !canSubmit.value) return;
  
  loading.value = true;
  try {
    const terrain_id = props.terrain ? props.terrain.id : (selectedTerrainId.value || props.terrainId);
    await api.post('/reservations', {
      terrain_id,
      date: date.value,
      end_date: endDate.value || null,
      start_time: startTime.value,
      end_time: calculatedEndTime.value,
    });
    
    toast.success('Réservation enregistrée avec succès !');
    emit('reserved');
    
    // Reset form
    startTime.value = '';
    durationHours.value = '1';
    durationMinutes.value = '0';
    calculatedEndTime.value = '';
    calculatedPrice.value = null;
    fetchOccupiedSlots();
  } catch (e) {
    toast.error(e.response?.data?.message || 'Erreur lors de la réservation.');
  } finally {
    loading.value = false;
  }
}

function openNegotiationModal() {
  negotiationPrice.value = calculatedPrice.value || '';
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
  if (!terrainIdToUse || !date.value || !startTime.value || !calculatedEndTime.value) {
    negotiationError.value = 'Veuillez remplir tous les champs.';
    return;
  }
  try {
    const res = await api.post('/reservations/negociate', {
      terrain_id: terrainIdToUse,
      date: date.value,
      end_date: endDate.value || null,
      start_time: startTime.value,
      end_time: calculatedEndTime.value,
      proposed_price: negotiationPrice.value,
      message: negotiationMessage.value,
    });
    negotiationSuccess.value = true;
    toast.success('Proposition de négociation envoyée avec succès !');
    setTimeout(() => {
      showNegotiationModal.value = false;
    }, 1200);
  } catch (e) {
    negotiationError.value = e.response?.data?.message || 'Erreur lors de la négociation.';
    toast.error(negotiationError.value);
  }
}
</script>
