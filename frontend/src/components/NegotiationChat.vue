<template>
  <div class="w-full bg-white rounded shadow p-6 pb-8">
    <h2 class="text-xl font-bold mb-4 text-yellow-700">Négociation de réservation</h2>
    <div v-if="loading" class="text-center text-gray-900 font-semibold">Chargement...</div>
    <div v-else>
      <div class="mb-4">
        <h3 class="font-bold text-gray-900 mb-2">Historique des prix proposés</h3>
        <div v-if="basePrice !== null" class="mb-4 p-3 bg-blue-50 border border-blue-200 rounded">
          <span class="font-bold text-gray-900">Prix de base :</span>
          <span class="text-blue-700 font-bold text-lg ml-2">{{ basePrice }} FCFA</span>
          <div class="text-sm text-gray-600 mt-1">(Prix normal sans négociation)</div>
        </div>
        <ul class="text-gray-800 text-base">
          <li v-for="ph in priceHistories" :key="ph.id" class="mb-1">
            <span v-if="ph.old_price !== null">{{ ph.old_price }} FCFA → </span>
            <span class="text-green-700 font-bold">{{ ph.new_price }} FCFA</span>
          </li>
          <li v-if="!priceHistories.length" class="text-gray-500">Aucune proposition de prix pour l'instant.</li>
        </ul>
      </div>
      <div class="mb-4">
        <h3 class="font-bold text-gray-900 mb-2">Messages</h3>
        <div class="space-y-2 max-h-64 overflow-y-auto bg-gray-50 rounded p-2 border">
          <div v-for="msg in messages" :key="msg.id" :class="msg.user_id === userId ? 'text-right' : 'text-left'">
            <div :class="['inline-block px-3 py-2 rounded', msg.user_id === userId ? 'bg-yellow-100 text-gray-900' : 'bg-gray-200 text-gray-900']">
              <span class="font-bold">{{ msg.user?.name || (msg.user_id === userId ? 'Moi' : 'Admin') }} :</span>
              <span>{{ msg.content }}</span>
            </div>
            <div class="text-xs text-gray-500 mt-1">{{ formatDate(msg.created_at, true) }}</div>
          </div>
        </div>
      </div>
      <div v-if="reservation.status === 'en négociation'" class="mt-4">
        <v-textarea
          v-model="newMessage"
          label="Votre message ou proposition"
          outlined
          dense
          class="mb-2"
        />
        <v-text-field
          v-model="newPrice"
          label="Proposer un nouveau prix (optionnel)"
          type="number"
          min="0"
          outlined
          dense
          class="mb-2"
        />
        <div class="flex gap-2 mb-6">
          <v-btn color="yellow darken-2" class="text-white font-bold" @click="sendMessage" :disabled="!newMessage && !newPrice">Envoyer</v-btn>
          <v-btn color="success" class="text-white font-bold" @click="acceptNegotiation">Accepter la dernière proposition</v-btn>
          <v-btn color="red" class="text-white font-bold" @click="refuseNegotiation">Refuser</v-btn>
        </div>
        <div style="height: 32px;"></div>
        <div v-if="error" class="mt-2 text-red-600 font-bold">{{ error }}</div>
        <div v-if="success" class="mt-2 text-green-600 font-bold">Message envoyé !</div>
      </div>
      <div v-else class="mt-4">
        <v-alert type="info">Négociation terminée (statut : <strong>{{ reservation.status }}</strong>).</v-alert>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, watch, onUnmounted } from 'vue';
import api from '@/plugins/axios';
import { useUserStore } from '@/store/user';
import Echo from '@/plugins/echo.js';

const props = defineProps({
  reservationId: { type: Number, required: true },
});
const userStore = useUserStore();
const userId = userStore.user?.id;

const reservation = ref({});
const messages = ref([]);
const priceHistories = ref([]);
const basePrice = ref(null);
const loading = ref(true);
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
      console.log('Nouveau message reçu dans le chat:', e);
      // Rafraîchir les messages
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
    console.log('Prix de base reçu:', resPH.data);
    // Nouvelle structure : { base_price, histories }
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
  try {
    await api.post('/negotiations/message', {
      reservation_id: props.reservationId,
      content: newMessage.value,
      proposed_price: newPrice.value || undefined,
    });
    newMessage.value = '';
    newPrice.value = '';
    success.value = true;
    fetchAll();
  } catch (e) {
    error.value = e.response?.data?.message || 'Erreur lors de l\'envoi.';
  }
}

async function acceptNegotiation() {
  error.value = '';
  success.value = false;
  try {
    await api.patch(`/reservations/${props.reservationId}/accept-negotiation`);
    fetchAll();
  } catch (e) {
    error.value = e.response?.data?.message || 'Erreur lors de l\'acceptation.';
  }
}

async function refuseNegotiation() {
  error.value = '';
  success.value = false;
  try {
    await api.patch(`/reservations/${props.reservationId}/refuse-negotiation`);
    fetchAll();
  } catch (e) {
    error.value = e.response?.data?.message || 'Erreur lors du refus.';
  }
}

function formatDate(date, withTime = false) {
  if (!date) return '-';
  const d = new Date(date);
  return withTime ? d.toLocaleString('fr-FR') : d.toLocaleDateString('fr-FR');
}
</script> 