<template>
  <div class="w-full p-8">
    <h1 class="text-2xl font-bold mb-6 text-green-700">Mes réservations</h1>
    <div v-if="loading" class="text-center py-8 text-gray-900 text-lg font-semibold">Chargement...</div>
    <div v-else-if="reservations.length === 0" class="text-gray-700 text-lg font-semibold">Aucune réservation trouvée.</div>
    <table v-else class="min-w-full bg-white rounded shadow overflow-hidden">
      <thead>
        <tr class="bg-green-100">
          <th class="py-3 px-4 text-left text-gray-900 font-bold text-lg">Terrain</th>
          <th class="py-3 px-4 text-left text-gray-900 font-bold text-lg">Date</th>
          <th class="py-3 px-4 text-left text-gray-900 font-bold text-lg">Heure</th>
          <th class="py-3 px-4 text-left text-gray-900 font-bold text-lg">Montant</th>
          <th class="py-3 px-4 text-center text-gray-900 font-bold text-lg">Statut</th>
          <th class="py-3 px-4 text-center text-gray-900 font-bold text-lg">Action</th>
        </tr>
      </thead>
      <tbody>
        <tr
          v-for="(r, i) in sortedReservations"
          :key="r.id"
          :class="i % 2 === 0 ? 'bg-white' : 'bg-gray-50'"
          class="border-b border-gray-300 text-gray-900 text-lg"
        >
          <td class="py-3 px-4 text-gray-900">{{ r.terrain?.name || '-' }}</td>
          <td class="py-3 px-4 text-gray-900">{{ formatDate(r.date) }}</td>
          <td class="py-3 px-4 text-gray-900">{{ formatTime(r.start_time) }} - {{ formatTime(r.end_time) }}</td>
          <td class="py-3 px-4 text-gray-900">{{ r.price }} FCFA</td>
          <td class="py-3 px-4 text-center">
            <span :class="statusClass(r.status)"> {{ r.status }} </span>
          </td>
          <td class="py-3 px-4 text-center">
            <template v-if="r.status === 'approuvée'">
              <v-btn color="warning" class="text-white font-bold" @click="openPayment(r)">
                Payer par TMoney
              </v-btn>
            </template>
            <template v-else-if="r.status === 'payée'">
              <span class="text-blue-700 font-bold">Payée</span>
            </template>
            <template v-else-if="r.status === 'en négociation'">
              <v-btn color="yellow darken-2" class="text-white font-bold" @click="openNegotiationChat(r)">
                Messagerie
              </v-btn>
            </template>
          </td>
        </tr>
      </tbody>
    </table>

    <!-- Modal Vuetify pour le paiement TMoney -->
    <v-dialog v-model="showPaymentModal" max-width="400">
      <v-card>
        <v-card-title class="text-lg font-bold text-green-700">Paiement TMoney</v-card-title>
        <v-card-text>
          <div class="mb-4">
            <v-text-field
              label="Numéro TMoney"
              v-model="tmoneyNumber"
              type="text"
              required
              outlined
              dense
            />
          </div>
          <v-alert type="info" class="mb-2 border-l-4 border-blue-400">
            Montant à payer : <strong>{{ selectedReservation?.price }} FCFA</strong>
          </v-alert>
        </v-card-text>
        <v-card-actions>
          <v-spacer />
          <v-btn color="grey" text @click="closePaymentModal">Annuler</v-btn>
          <v-btn color="success" class="text-white font-bold" @click="payTmoney" :disabled="!tmoneyNumber">Valider le paiement</v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>

    <v-dialog v-model="showNegotiationChat" max-width="700">
      <v-card class="flex flex-col h-[90vh] max-h-[90vh]">
        <NegotiationChat v-if="selectedNegotiation" :reservation-id="selectedNegotiation.id" class="flex-1 min-h-0" />
        <div style="height: 24px;"></div>
      </v-card>
    </v-dialog>
  </div>
</template>

<script setup>
import { ref, onMounted, computed, onUnmounted } from 'vue';
import { useUserStore } from '@/store/user';
import api from '@/plugins/axios';
import NegotiationChat from '@/components/NegotiationChat.vue';
import Echo from '@/plugins/echo.js';

const userStore = useUserStore();
const reservations = ref([]);
const loading = ref(true);
// Ajout d'une propriété calculée pour trier les réservations par date décroissante
const sortedReservations = computed(() => {
  return [...reservations.value].sort((a, b) => new Date(b.date) - new Date(a.date));
});
const showPaymentModal = ref(false);
const selectedReservation = ref(null);
const tmoneyNumber = ref('');
const showNegotiationChat = ref(false);
const selectedNegotiation = ref(null);

onMounted(async () => {
  await fetchReservations();
  setupEchoListeners();
});

onUnmounted(() => {
  // Nettoyer les listeners Echo
  if (window.Echo) {
    window.Echo.leaveChannel('reservations');
    window.Echo.leaveChannel(`reservation.${selectedNegotiation.value?.id}`);
  }
});

function setupEchoListeners() {
  if (!window.Echo || !userStore.user) return;

  // Écouter les nouvelles réservations
  window.Echo.channel('reservations')
    .listen('NewReservationEvent', (e) => {
      console.log('Nouvelle réservation reçue:', e);
      // Rafraîchir les réservations si c'est une réservation de l'utilisateur actuel
      if (e.reservation.user_id === userStore.user.id) {
        fetchReservations();
      }
    });

  // Écouter les messages de négociation pour les réservations de l'utilisateur
  reservations.value.forEach(reservation => {
    if (reservation.status === 'en négociation') {
      window.Echo.private(`reservation.${reservation.id}`)
        .listen('NewMessageEvent', (e) => {
          console.log('Nouveau message reçu:', e);
          // Rafraîchir les réservations pour mettre à jour l'interface
          fetchReservations();
        });
    }
  });
}

async function fetchReservations() {
  loading.value = true;
  try {
    const res = await api.get('/reservations', { params: { user_id: userStore.user?.id } });
    reservations.value = res.data;
  } catch (e) {
    reservations.value = [];
  } finally {
    loading.value = false;
  }
}

function openPayment(reservation) {
  showPaymentModal.value = true;
  selectedReservation.value = reservation;
  tmoneyNumber.value = '';
}

function closePaymentModal() {
  showPaymentModal.value = false;
  selectedReservation.value = null;
  tmoneyNumber.value = '';
}

async function payTmoney() {
  if (!tmoneyNumber.value || !selectedReservation.value) return;
  await api.post(`/reservations/${selectedReservation.value.id}/pay-tmoney`, { tmoney_number: tmoneyNumber.value });
  closePaymentModal();
  await fetchReservations();
}

function openNegotiationChat(reservation) {
  selectedNegotiation.value = reservation;
  showNegotiationChat.value = true;
}

function formatDate(dateStr) {
  if (!dateStr) return '-';
  const d = new Date(dateStr);
  return d.toLocaleDateString('fr-FR');
}
function formatTime(timeStr) {
  if (!timeStr) return '-';
  return timeStr.slice(0, 5);
}
function statusClass(status) {
  if (!status) return 'text-gray-500';
  if (status === 'payée') return 'text-blue-700 font-bold';
  if (status === 'approuvée' || status === 'confirmée' || status === 'à venir') return 'text-green-700 font-semibold';
  if (status === 'en attente') return 'text-yellow-600 font-semibold';
  if (status === 'rejetée' || status === 'annulée') return 'text-red-600 font-semibold';
  if (status === 'terminée') return 'text-gray-500 font-semibold';
  return 'text-gray-700';
}
</script> 