<template>
  <div class="w-full flex justify-center">
    <div class="w-full max-w-screen-2xl mx-auto bg-gradient-to-br from-white via-gray-50 to-white rounded-2xl shadow-2xl border border-gray-100 p-8 md:p-10 lg:p-12">
      
      <!-- Header moderne -->
      <div class="text-center mb-8">
        <div class="w-16 h-16 bg-gradient-to-r from-green-500 to-emerald-500 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg">
          <span class="text-3xl">⚽</span>
        </div>
        <h2 class="text-3xl font-black text-gray-900 mb-2">Réserver un terrain</h2>
        <p class="text-gray-600">Choisissez votre créneau et réservez en quelques clics</p>
      </div>
  
      <form @submit.prevent="submitReservation" class="space-y-6">
        <!-- Sélection du terrain -->
        <div v-if="!props.terrain" class="space-y-2">
          <label class="block text-lg font-bold text-gray-900">🏟️ Terrain</label>
          <select 
            v-model="selectedTerrainId" 
            class="w-full px-4 py-4 text-lg border-2 border-gray-200 rounded-xl bg-white focus:border-green-500 focus:ring-4 focus:ring-green-100 transition-all duration-300 shadow-sm" 
            required
          >
            <option value="" disabled class="text-gray-500">Choisir un terrain</option>
            <option v-for="t in terrains" :key="t.id" :value="t.id" class="text-gray-900">{{ t.name }} ({{ t.location?.name }})</option>
          </select>
        </div>
  
        <!-- Dates -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div class="space-y-2">
            <label class="block text-lg font-bold text-gray-900">📅 Date de début</label>
            <input
              type="date"
              v-model="date"
              class="w-full px-4 py-4 text-lg border-2 border-gray-200 rounded-xl bg-white focus:border-green-500 focus:ring-4 focus:ring-green-100 transition-all duration-300 shadow-sm"
              :min="today"
              @change="fetchOccupiedSlots"
            />
          </div>
  
          <div class="space-y-2">
            <label class="block text-lg font-bold text-gray-900">📅 Date de fin (optionnel)</label>
            <input
              type="date"
              v-model="endDate"
              class="w-full px-4 py-4 text-lg border-2 border-gray-200 rounded-xl bg-white focus:border-green-500 focus:ring-4 focus:ring-green-100 transition-all duration-300 shadow-sm"
              :min="date"
              @change="fetchOccupiedSlots"
            />
            <small class="text-gray-500 text-sm">Laissez vide si la réservation se termine le même jour</small>
          </div>
        </div>
  
        <!-- Heure et durée -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div class="space-y-2">
            <label class="block text-lg font-bold text-gray-900">🕐 Heure de début</label>
            <input
              type="time"
              v-model="startTime"
              class="w-full px-4 py-4 text-lg border-2 border-gray-200 rounded-xl bg-white focus:border-green-500 focus:ring-4 focus:ring-green-100 transition-all duration-300 shadow-sm"
              @change="calculateEndTimeAndPrice"
            />
          </div>
  
          <div class="space-y-2">
            <label class="block text-lg font-bold text-gray-900">⏱️ Durée</label>
            <div class="flex gap-3 items-center">
              <select 
                v-model="durationHours" 
                class="flex-1 px-4 py-4 text-lg border-2 border-gray-200 rounded-xl bg-white focus:border-green-500 focus:ring-4 focus:ring-green-100 transition-all duration-300 shadow-sm"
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
              <span class="text-gray-600 font-bold text-lg">et</span>
              <select 
                v-model="durationMinutes" 
                class="flex-1 px-4 py-4 text-lg border-2 border-gray-200 rounded-xl bg-white focus:border-green-500 focus:ring-4 focus:ring-green-100 transition-all duration-300 shadow-sm"
                @change="calculateEndTimeAndPrice"
              >
                <option value="0">0min</option>
                <option value="15">15min</option>
                <option value="30">30min</option>
              </select>
            </div>
          </div>
        </div>
  
        <!-- Heure de fin calculée -->
        <div class="space-y-2">
          <label class="block text-lg font-bold text-gray-900">🕐 Heure de fin calculée</label>
          <div class="px-4 py-4 text-lg border-2 border-gray-200 rounded-xl bg-gray-50 text-gray-700 font-semibold">
            {{ calculatedEndTime || '--:--' }}
          </div>
        </div>
  
        <!-- Messages d'erreur et conflits -->
        <div v-if="slotConflict" class="p-4 bg-red-50 border-2 border-red-200 rounded-xl">
          <div class="flex items-center gap-2">
            <span class="text-red-600 text-xl">⚠️</span>
            <span class="text-red-700 font-bold">Ce créneau est déjà réservé.</span>
          </div>
        </div>
  
        <div v-if="occupiedSlots.length > 0" class="p-4 bg-blue-50 border-2 border-blue-200 rounded-xl">
          <div class="flex items-center gap-2 mb-2">
            <span class="text-blue-600 text-xl">📋</span>
            <span class="text-blue-700 font-bold">Créneaux déjà réservés ce jour :</span>
          </div>
          <div class="flex flex-wrap gap-2">
            <span v-for="slot in occupiedSlots" :key="slot.id" class="px-3 py-1 bg-blue-100 text-blue-800 rounded-lg text-sm font-semibold">
              {{ formatTime(slot.start_time) }} - {{ formatTime(slot.end_time) }}
            </span>
          </div>
        </div>
  
        <!-- Prix calculé -->
        <div v-if="calculatedPrice !== null" class="p-6 bg-gradient-to-r from-green-50 to-emerald-50 border-2 border-green-200 rounded-xl">
          <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
              <span class="text-green-600 text-2xl">💰</span>
              <div>
                <div class="text-green-700 font-bold text-lg">Prix calculé</div>
                <div class="text-green-600 text-sm">Basé sur la durée et l'horaire</div>
              </div>
            </div>
            <div class="text-3xl font-black text-green-600">{{ calculatedPrice }} FCFA</div>
          </div>
        </div>
  
        <div v-if="priceError" class="p-4 bg-red-50 border-2 border-red-200 rounded-xl">
          <div class="flex items-center gap-2">
            <span class="text-red-600 text-xl">❌</span>
            <span class="text-red-700 font-bold">{{ priceError }}</span>
          </div>
        </div>
  
        <!-- Boutons d'action -->
        <div class="flex flex-col md:flex-row gap-4 pt-6">
          <button
            type="button"
            :disabled="slotConflict || loading || !canSubmit"
            @click="openConfirmationModal"
            class="flex-1 px-8 py-4 bg-gradient-to-r from-green-500 to-emerald-500 text-white rounded-xl font-bold text-lg hover:from-green-600 hover:to-emerald-600 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-300 shadow-lg transform hover:scale-105"
          >
            <span v-if="loading" class="flex items-center justify-center gap-2">
              <div class="w-5 h-5 border-2 border-white border-t-transparent rounded-full animate-spin"></div>
              Réservation...
            </span>
            <span v-else class="flex items-center justify-center gap-2">
              <span class="text-xl">✅</span>
              Réserver
            </span>
          </button>
          <button
            type="button"
            :disabled="slotConflict || loading || !canSubmit"
            class="flex-1 px-8 py-4 bg-gradient-to-r from-yellow-500 to-orange-500 text-white rounded-xl font-bold text-lg hover:from-yellow-600 hover:to-orange-600 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-300 shadow-lg transform hover:scale-105"
            @click="openNegotiationModal"
          >
            <span class="flex items-center justify-center gap-2">
              <span class="text-xl">💰</span>
              Négocier
            </span>
          </button>
        </div>
  
        <!-- Modal de négociation -->
        <div v-if="showNegotiationModal" class="fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center p-4 z-50">
          <div class="bg-gradient-to-br from-yellow-50 via-orange-50 to-yellow-50 rounded-3xl border-2 border-yellow-200 shadow-2xl max-w-2xl w-full overflow-hidden">
            <!-- Header moderne -->
            <div class="bg-gradient-to-r from-yellow-500 to-orange-500 p-8">
              <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                  <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center shadow-lg">
                    <span class="text-3xl">💰</span>
                  </div>
                  <div>
                    <h2 class="text-3xl font-black text-white mb-1">Négocier le prix</h2>
                    <p class="text-yellow-100 text-lg">Proposez un prix personnalisé</p>
                  </div>
                </div>
                <button @click="closeNegotiationModal" class="text-white hover:text-yellow-200 transition-colors p-2 rounded-full hover:bg-white/10" type="button">
                  <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                  </svg>
                </button>
              </div>
            </div>
  
            <!-- Contenu -->
            <div class="p-8">
              <div class="space-y-8">
                <!-- Prix proposé -->
                <div class="space-y-3">
                  <label class="block text-xl font-bold text-gray-900">💵 Prix proposé (FCFA)</label>
                  <div class="relative">
                    <input
                      v-model="negotiationPrice"
                      type="number"
                      min="0"
                      required
                      class="w-full px-6 py-5 text-xl border-4 border-yellow-400 rounded-2xl bg-white focus:border-yellow-600 focus:ring-4 focus:ring-yellow-200 transition-all duration-300 shadow-lg"
                      placeholder="Entrez votre prix"
                      @keydown.enter.prevent
                    />
                    <div class="absolute right-6 top-1/2 transform -translate-y-1/2 text-yellow-700 font-bold text-lg">
                      FCFA
                    </div>
                  </div>
                </div>
  
                <!-- Message -->
                <div class="space-y-3">
                  <label class="block text-xl font-bold text-gray-900">💬 Message à l'admin</label>
                  <textarea
                    v-model="negotiationMessage"
                    required
                    rows="5"
                    class="w-full px-6 py-5 text-lg border-4 border-yellow-400 rounded-2xl bg-white focus:border-yellow-600 focus:ring-4 focus:ring-yellow-200 transition-all duration-300 resize-none shadow-lg"
                    placeholder="Expliquez pourquoi vous proposez ce prix..."
                    @keydown.enter.stop
                  ></textarea>
                </div>
  
                <!-- Messages d'erreur/succès -->
                <div v-if="negotiationError" class="p-6 bg-red-50 border-2 border-red-300 rounded-2xl">
                  <div class="flex items-center gap-3">
                    <span class="text-red-600 text-2xl">⚠️</span>
                    <span class="text-red-700 font-bold text-lg">{{ negotiationError }}</span>
                  </div>
                </div>
                
                <div v-if="negotiationSuccess" class="p-6 bg-green-50 border-2 border-green-300 rounded-2xl">
                  <div class="flex items-center gap-3">
                    <span class="text-green-600 text-2xl">✅</span>
                    <span class="text-green-700 font-bold text-lg">Proposition envoyée avec succès !</span>
                  </div>
                </div>
              </div>
  
              <!-- Actions -->
              <div class="flex gap-4 mt-10">
                <button
                  @click="closeNegotiationModal"
                  class="flex-1 px-8 py-5 bg-gradient-to-r from-orange-500 to-red-500 text-white font-bold text-lg rounded-2xl hover:from-yellow-600 hover:to-orange-600 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-300 shadow-lg transform hover:scale-105"
                  type="button"
                >
                  Annuler
                </button>
                <button
                  @click="submitNegotiation"
                  :disabled="!negotiationPrice || !negotiationMessage"
                  class="flex-1 px-8 py-5 bg-gradient-to-r from-yellow-500 to-orange-500 text-white font-bold text-lg rounded-2xl hover:from-yellow-600 hover:to-orange-600 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-300 shadow-lg transform hover:scale-105"
                  type="button"
                >
                  <span class="flex items-center justify-center gap-2">
                    <span class="text-xl">📤</span>
                    Envoyer la proposition
                  </span>
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- Modal de confirmation de réservation -->
        <div v-if="showConfirmationModal" class="fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center p-4 z-50">
          <div class="bg-gradient-to-br from-green-50 via-emerald-50 to-green-50 rounded-3xl border-2 border-green-200 shadow-2xl max-w-2xl w-full overflow-hidden">
            <!-- Header moderne -->
            <div class="bg-gradient-to-r from-green-500 to-emerald-500 p-8">
              <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                  <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center shadow-lg">
                    <span class="text-3xl">⚽</span>
                  </div>
                  <div>
                    <h2 class="text-3xl font-black text-white mb-1">Confirmer la réservation</h2>
                    <p class="text-green-100 text-lg">Vérifiez les détails avant de confirmer</p>
                  </div>
                </div>
                <button @click="closeConfirmationModal" class="text-white hover:text-green-200 transition-colors p-2 rounded-full hover:bg-white/10" type="button">
                  <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                  </svg>
                </button>
              </div>
            </div>

            <!-- Contenu -->
            <div class="p-8">
              <div class="space-y-6">
                <!-- Résumé de la réservation -->
                <div class="bg-white rounded-2xl p-6 border-2 border-green-200 shadow-lg">
                  <h3 class="text-xl font-bold text-gray-900 mb-4 flex items-center gap-2">
                    <span class="text-2xl">📋</span>
                    Détails de votre réservation
                  </h3>
                  
                  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-3">
                      <div class="flex items-center gap-3">
                        <span class="text-green-600 text-lg">🏟️</span>
                        <div>
                          <p class="text-sm text-gray-600">Terrain</p>
                          <p class="font-bold text-gray-900">{{ getSelectedTerrainName() }}</p>
                        </div>
                      </div>
                      
                      <div class="flex items-center gap-3">
                        <span class="text-green-600 text-lg">📅</span>
                        <div>
                          <p class="text-sm text-gray-600">Date</p>
                          <p class="font-bold text-gray-900">{{ formatDate(date) }}</p>
                        </div>
                      </div>
                    </div>
                    
                    <div class="space-y-3">
                      <div class="flex items-center gap-3">
                        <span class="text-green-600 text-lg">🕐</span>
                        <div>
                          <p class="text-sm text-gray-600">Heure</p>
                          <p class="font-bold text-gray-900">{{ formatTime(startTime) }} - {{ formatTime(calculatedEndTime) }}</p>
                        </div>
                      </div>
                      
                      <div class="flex items-center gap-3">
                        <span class="text-green-600 text-lg">💰</span>
                        <div>
                          <p class="text-sm text-gray-600">Prix</p>
                          <p class="font-bold text-gray-900 text-lg">{{ calculatedPrice }} FCFA</p>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Message d'information -->
                <div class="bg-blue-50 border-2 border-blue-200 rounded-2xl p-4">
                  <div class="flex items-start gap-3">
                    <span class="text-blue-600 text-xl mt-1">ℹ️</span>
                    <div>
                      <p class="text-blue-800 font-semibold">Information importante</p>
                      <p class="text-blue-700 text-sm mt-1">
                        Votre réservation sera soumise pour approbation. Vous recevrez une notification une fois qu'elle sera approuvée et pourrez procéder au paiement.
                      </p>
                    </div>
                  </div>
                </div>

                <!-- Boutons d'action -->
                <div class="flex gap-4 pt-4">
                  <button
                    @click="closeConfirmationModal"
                    class="flex-1 px-6 py-4 bg-gray-500 text-white rounded-xl font-semibold hover:bg-gray-600 transition-all duration-300"
                  >
                    Annuler
                  </button>
                  <button
                    @click="confirmReservation"
                    :disabled="loading"
                    class="flex-1 px-6 py-4 bg-gradient-to-r from-green-500 to-emerald-500 text-white rounded-xl font-semibold hover:from-green-600 hover:to-emerald-600 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-300"
                  >
                    <span v-if="loading" class="flex items-center justify-center gap-2">
                      <div class="w-5 h-5 border-2 border-white border-t-transparent rounded-full animate-spin"></div>
                      Confirmation...
                    </span>
                    <span v-else class="flex items-center justify-center gap-2">
                      <span class="text-xl">✅</span>
                      Confirmer la réservation
                    </span>
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </form>
    </div>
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

// Variables pour la modal de confirmation
const showConfirmationModal = ref(false);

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
    const res = await api.get('/terrains', { params: { onlyAvailable: true } });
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

function formatDate(dateStr) {
  if (!dateStr) return '-';
  const date = new Date(dateStr);
  return date.toLocaleDateString('fr-FR', {
    weekday: 'long',
    year: 'numeric',
    month: 'long',
    day: 'numeric'
  });
}

function getSelectedTerrainName() {
  if (props.terrain) {
    return props.terrain.name;
  }
  const selectedTerrain = terrains.value.find(t => t.id == selectedTerrainId.value);
  return selectedTerrain ? selectedTerrain.name : 'Terrain sélectionné';
}

function openConfirmationModal() {
  if (slotConflict.value || !canSubmit.value) return;
  showConfirmationModal.value = true;
}

function closeConfirmationModal() {
  showConfirmationModal.value = false;
}

async function confirmReservation() {
  await submitReservation();
  closeConfirmationModal();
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
