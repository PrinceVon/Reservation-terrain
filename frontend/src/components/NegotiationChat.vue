<template>
  <div class="w-full h-full bg-gradient-to-br from-blue-50 to-indigo-50 rounded-2xl shadow-2xl p-8 border-2 border-blue-200 overflow-y-auto">
    <!-- Header moderne avec détails de réservation -->
    <div class="bg-gradient-to-r from-blue-600 to-indigo-600 p-6 rounded-t-2xl -m-8 mb-6 flex-shrink-0">
      <div class="flex items-center justify-between">
        <div class="flex items-center gap-3">
          <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center">
            <span class="text-2xl">💬</span>
          </div>
          <div>
            <h2 class="text-2xl font-black text-white">Négociation de réservation</h2>
            <p class="text-blue-100 text-sm">Discutez et négociez le prix</p>
          </div>
        </div>
      </div>
      
      <!-- Détails de la réservation -->
      <div v-if="reservation.terrain" class="mt-4 p-4 bg-white/10 rounded-xl border border-white/20">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 text-white">
          <div class="flex items-center gap-2">
            <span class="text-lg">🏟️</span>
            <div>
              <div class="text-sm text-blue-100">Terrain</div>
              <div class="font-bold">{{ reservation.terrain?.name }}</div>
            </div>
          </div>
          
          <div class="flex items-center gap-2">
            <span class="text-lg">📅</span>
            <div>
              <div class="text-sm text-blue-100">Date</div>
              <div class="font-bold">{{ formatDate(reservation.date) }}</div>
            </div>
          </div>
          
          <div class="flex items-center gap-2">
            <span class="text-lg">🕐</span>
            <div>
              <div class="text-sm text-blue-100">Heures</div>
              <div class="font-bold">{{ formatTime(reservation.start_time) }} - {{ formatTime(reservation.end_time) }}</div>
            </div>
          </div>
          
          <div class="flex items-center gap-2">
            <span class="text-lg">👤</span>
            <div>
              <div class="text-sm text-blue-100">Client</div>
              <div class="font-bold">{{ reservation.user?.name || 'N/A' }}</div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div v-if="loading" class="text-center text-gray-900 font-semibold">Chargement...</div>
    <div v-else class="space-y-6">
      <!-- Historique des prix -->
      <div class="mb-6">
        <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
          <span class="text-2xl">💰</span>
          Historique des prix proposés
        </h3>
        <div v-if="basePrice !== null" class="mb-4 p-4 bg-gradient-to-r from-blue-100 to-indigo-100 border-2 border-blue-300 rounded-xl shadow-lg">
          <span class="font-bold text-gray-800">Prix de base :</span>
          <span class="text-blue-700 font-bold text-xl ml-2">{{ basePrice }} FCFA</span>
          <div class="text-sm text-gray-600 mt-2">(Prix normal sans négociation)</div>
        </div>
        <div class="bg-white rounded-xl border-2 border-gray-200 p-4 shadow-lg">
          <p class="text-gray-600">Prix proposé(s)</p>
          <ul class="space-y-2">
            <li v-for="ph in priceHistories" :key="ph.id" class="flex items-center gap-2 p-2 bg-gradient-to-r from-green-50 to-emerald-50 rounded-lg border border-green-200">
              <span v-if="ph.old_price !== null" class="text-gray-600">{{ ph.old_price }} FCFA</span>
              <span v-if="ph.old_price !== null" class="text-gray-400">→</span>
              <span class="text-green-700 font-bold text-lg">{{ ph.new_price }} FCFA</span>
            </li>
            <li v-if="!priceHistories.length" class="text-gray-500 italic">Aucune proposition de prix pour l'instant.</li>
          </ul>
        </div>
      </div>

      <!-- Messages -->
      <div class="mb-6">
        <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
          <span class="text-2xl">💬</span>
          Messages
        </h3>
        <div class="bg-white rounded-xl border-2 border-gray-200 p-4 shadow-lg max-h-64 overflow-y-auto scrollbar-thin scrollbar-thumb-gray-300 scrollbar-track-gray-100">
          <div class="space-y-3">
            <div v-for="msg in messages" :key="msg.id" :class="msg.user_id === userId ? 'text-right' : 'text-left'">
              <div :class="[
                'inline-block px-4 py-3 rounded-xl shadow-md max-w-xs',
                msg.user_id === userId 
                  ? 'bg-gradient-to-r from-yellow-500 to-orange-500 text-white' 
                  : 'bg-gradient-to-r from-blue-500 to-indigo-500 text-white'
              ]">
                <div class="font-bold text-sm mb-1">{{ msg.user?.name || (msg.user_id === userId ? 'Moi' : 'Admin') }}</div>
                <div class="text-sm">{{ msg.content }}</div>
              </div>
              <div class="text-xs text-gray-500 mt-1">{{ formatDate(msg.created_at, true) }}</div>
            </div>
          </div>
        </div>
      </div>

      <!-- Formulaire de réponse -->
      <div v-if="reservation.status === 'en négociation'" class="mt-6">
        <div class="bg-white rounded-xl border-2 border-gray-200 p-6 shadow-lg">
          <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
            <span class="text-2xl">✍️</span>
            Votre réponse
          </h3>
          
          <!-- Message -->
          <div class="mb-4">
            <label class="block text-lg font-bold text-gray-800 mb-3">Message</label>
            <textarea
              v-model="newMessage"
              rows="3"
              class="w-full px-4 py-4 text-lg border-4 border-blue-500 rounded-xl bg-white focus:border-blue-700 focus:ring-4 focus:ring-blue-300 transition-all duration-300 resize-none shadow-lg"
              placeholder="Tapez votre message ici..."
            ></textarea>
          </div>

          <!-- Prix proposé -->
          <div class="mb-6">
            <label class="block text-lg font-bold text-gray-800 mb-3">Nouveau prix proposé</label>
            <div class="relative">
              <input
                v-model="newPrice"
                type="number"
                min="0"
                class="w-full px-4 py-4 text-lg border-4 border-blue-500 rounded-xl bg-white focus:border-blue-700 focus:ring-4 focus:ring-blue-300 transition-all duration-300 shadow-lg"
                placeholder="Entrez un nouveau prix"
              />
              <div class="absolute right-4 top-1/2 transform -translate-y-1/2 text-blue-700 font-bold">
                FCFA
              </div>
            </div>
          </div>

          <!-- Actions -->
          <div class="flex gap-4">
            <button
              @click="sendMessage"
              :disabled="(!newMessage.trim() && !newPrice) || sendingMessage"
              class="flex-1 px-6 py-4 bg-gradient-to-r from-blue-500 to-indigo-500 text-white font-bold rounded-xl hover:from-blue-600 hover:to-indigo-600 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-300 shadow-lg"
            >
              <span v-if="sendingMessage" class="flex items-center gap-2">
                <svg class="animate-spin h-5 w-5" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Envoi...
              </span>
              <span v-else>Envoyer</span>
            </button>
            <button
              @click="acceptNegotiation"
              class="flex-1 px-6 py-4 bg-gradient-to-r from-green-500 to-emerald-500 text-white font-bold rounded-xl hover:from-green-600 hover:to-emerald-600 transition-all duration-300 shadow-lg"
            >
              Accepter le dernier prix
            </button>
            <button
              @click="refuseNegotiation"
              class="flex-1 px-6 py-4 bg-gradient-to-r from-red-500 to-pink-500 text-white font-bold rounded-xl hover:from-red-600 hover:to-pink-600 transition-all duration-300 shadow-lg"
            >
              Refuser
            </button>
          </div>

          <!-- Messages d'erreur/succès -->
          <div v-if="error" class="mt-4 p-4 bg-red-100 border-2 border-red-300 rounded-xl">
            <div class="flex items-center gap-2">
              <span class="text-red-600">⚠️</span>
              <span class="text-red-700 font-semibold">{{ error }}</span>
            </div>
          </div>
          
          <div v-if="success" class="mt-4 p-4 bg-green-100 border-2 border-green-300 rounded-xl">
            <div class="flex items-center gap-2">
              <span class="text-green-600">✅</span>
              <span class="text-green-700 font-semibold">Message envoyé avec succès !</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Négociation terminée -->
      <div v-else class="mt-6">
        <div class="bg-gradient-to-r from-gray-100 to-gray-200 border-2 border-gray-300 rounded-xl p-6 shadow-lg">
          <div class="flex items-center gap-3">
            <span class="text-3xl">🏁</span>
            <div>
              <h3 class="text-lg font-bold text-gray-800">Négociation terminée</h3>
              <p class="text-gray-600">Statut : <strong>{{ reservation.status }}</strong></p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, watch, onUnmounted } from 'vue';
import { useToast } from 'vue-toastification';
import api from '@/plugins/axios';
import { useUserStore } from '@/store/user';
import Echo from '@/plugins/echo.js';

const props = defineProps({
  reservationId: { type: Number, required: true },
});
const userStore = useUserStore();
const userId = userStore.user?.id;
const toast = useToast();

const reservation = ref({});
const messages = ref([]);
const priceHistories = ref([]);
const basePrice = ref(null);
const loading = ref(true);
const sendingMessage = ref(false);
const newMessage = ref('');
const newPrice = ref('');
const error = ref('');
const success = ref(false);

onMounted(() => {
  fetchAll();
  setupEchoListener();
});

onUnmounted(() => {
  // Nettoyer le listener Echo
  if (window.Echo) {
    window.Echo.leaveChannel(`reservation.${props.reservationId}`);
  }
});

watch(() => props.reservationId, () => {
  fetchAll();
  setupEchoListener();
});

function setupEchoListener() {
  if (!window.Echo || !props.reservationId) return;

  // Écouter les nouveaux messages pour cette réservation
  window.Echo.private(`reservation.${props.reservationId}`)
    .listen('NewMessageEvent', (e) => {      
      fetchAll();
    });
}

async function fetchAll() {
  loading.value = true;
  error.value = '';
  try {
    const res = await api.get(`/reservations/${props.reservationId}`);
    reservation.value = res.data;
    const resPH = await api.get('/price-histories', { params: { reservation_id: props.reservationId } });
    basePrice.value = resPH.data.base_price;
    priceHistories.value = resPH.data.histories;
    const resMsg = await api.get('/messages', { params: { reservation_id: props.reservationId } });
    messages.value = resMsg.data;
  } catch (e) {
    console.error('Erreur lors du chargement:', e);
    error.value = 'Erreur de chargement.';
  } finally {
    loading.value = false;
  }
}

async function sendMessage() {
  error.value = '';
  success.value = false;
  
  if (!newMessage.value.trim()) {
    toast.error('Veuillez saisir un message.');
    return;
  }
  
  sendingMessage.value = true;
  try {
    await api.post('/negotiations/message', {
      reservation_id: props.reservationId,
      content: newMessage.value,
      proposed_price: newPrice.value || undefined,
    });
    newMessage.value = '';
    newPrice.value = '';
    success.value = true;
    toast.success('Message envoyé avec succès !');
    fetchAll();
  } catch (e) {
    error.value = e.response?.data?.message || 'Erreur lors de l\'envoi.';
    toast.error(error.value);
  } finally {
    sendingMessage.value = false;
  }
}

async function acceptNegotiation() {
  error.value = '';
  success.value = false;
  try {
    await api.patch(`/reservations/${props.reservationId}/accept-negotiation`);
    toast.success('Négociation acceptée avec succès !');
    fetchAll();
  } catch (e) {
    error.value = e.response?.data?.message || 'Erreur lors de l\'acceptation.';
    toast.error(error.value);
  }
}

async function refuseNegotiation() {
  error.value = '';
  success.value = false;
  try {
    await api.patch(`/reservations/${props.reservationId}/refuse-negotiation`);
    toast.success('Négociation refusée.');
    fetchAll();
  } catch (e) {
    error.value = e.response?.data?.message || 'Erreur lors du refus.';
    toast.error(error.value);
  }
}

function formatDate(date, withTime = false) {
  if (!date) return '-';
  const d = new Date(date);
  return withTime ? d.toLocaleString('fr-FR') : d.toLocaleDateString('fr-FR');
}

function formatTime(time) {
  if (!time) return '-';
  return time.slice(0, 5); // Format HH:mm
}
</script> 