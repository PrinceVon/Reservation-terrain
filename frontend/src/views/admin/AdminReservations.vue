<template>
  <div class="w-full p-6">
    <h2 class="text-2xl font-bold mb-4 text-green-800">Réservations à approuver</h2>
    <div v-if="loading" class="text-gray-900 text-base">Chargement...</div>
    <div v-else>
      <div v-if="reservations.length === 0" class="text-gray-700 text-base">Aucune réservation en attente.</div>
      <div v-for="reservation in reservations" :key="reservation.id" class="mb-4 p-4 border rounded bg-white shadow">
        <div class="font-bold text-lg text-gray-900 mb-1">Terrain : <span class="font-semibold">{{ reservation.terrain?.name }}</span></div>
        <div class="text-gray-900 text-base">Date : <span class="font-semibold">{{ reservation.date }}</span></div>
        <div class="text-gray-900 text-base">Heure : <span class="font-semibold">{{ reservation.start_time }} - {{ reservation.end_time }}</span></div>
        <div class="text-gray-900 text-base font-bold">Client : <span class="text-green-700 font-extrabold">{{ reservation.user?.name || 'N/A' }}</span></div>
        <div class="mt-2 flex gap-2">
          <button
            class="bg-green-600 text-white px-4 py-2 rounded font-bold hover:bg-green-700 disabled:opacity-50"
            :disabled="reservation.status !== 'en attente' || approvingId === reservation.id"
            @click="approveReservation(reservation.id)"
          >
            Approuver
          </button>
          <button
            class="bg-red-600 text-white px-4 py-2 rounded font-bold hover:bg-red-700 disabled:opacity-50"
            :disabled="reservation.status !== 'en attente' || approvingId === reservation.id"
            @click="rejectReservation(reservation.id)"
          >
            Rejeter
          </button>
          <span v-if="approvingId === reservation.id" class="ml-2 text-gray-500">Traitement...</span>
        </div>
        <div v-if="reservation.status !== 'en attente'" class="mt-2 text-sm text-blue-700 font-semibold">
          Statut : {{ reservation.status }}
        </div>
      </div>
    </div>

    <h2 class="text-2xl font-bold mt-8 mb-4 text-yellow-700">Négociations en cours</h2>
    <div v-if="negotiationsLoading" class="text-gray-900 text-base">Chargement des négociations...</div>
    <div v-else>
      <div v-if="negotiations.length === 0" class="text-gray-700 text-base">Aucune négociation en cours.</div>
      <div v-for="neg in negotiations" :key="neg.id" class="mb-4 p-4 border rounded bg-yellow-50 shadow">
        <div class="font-bold text-lg text-gray-900 mb-1">Terrain : <span class="font-semibold">{{ neg.terrain?.name }}</span></div>
        <div class="text-gray-900 text-base">Date : <span class="font-semibold">{{ neg.date }}</span></div>
        <div class="text-gray-900 text-base">Heure : <span class="font-semibold">{{ neg.start_time }} - {{ neg.end_time }}</span></div>
        <div class="text-gray-900 text-base font-bold">Client : <span class="text-green-700 font-extrabold">{{ neg.user?.name || 'N/A' }}</span></div>
        <div class="mt-2">
          <v-btn color="yellow darken-2" class="text-white font-bold" @click="openNegotiationChat(neg)">Messagerie</v-btn>
        </div>
        <div class="mt-2 text-sm text-yellow-700 font-semibold">
          Statut : {{ neg.status }}
        </div>
      </div>
    </div>

    <v-dialog v-model="showNegotiationChat" max-width="700">
      <v-card class="flex flex-col h-[90vh] max-h-[90vh]">
        <NegotiationChat v-if="selectedNegotiation" :reservation-id="selectedNegotiation.id" class="flex-1 min-h-0" />
        <div style="height: 24px;"></div>
      </v-card>
    </v-dialog>

    <h2 class="text-2xl font-bold mt-8 mb-4 text-blue-800">Notifications</h2>
    <div v-if="notifLoading" class="text-gray-900 text-base">Chargement des notifications...</div>
    <div v-else>
      <div v-if="notifications.length === 0" class="text-gray-700 text-base">Aucune notification.</div>
      <ul>
        <li v-for="notif in notifications" :key="notif.id" class="mb-2 p-3 bg-gray-100 rounded border text-gray-900 text-base">
          <span class="font-semibold">{{ notif.data.message }}</span>
          <span v-if="notif.data.terrain"> ({{ notif.data.terrain }})</span>
          <span v-if="notif.data.date"> - {{ notif.data.date }} {{ notif.data.start_time }}-{{ notif.data.end_time }}</span>
          <span v-if="notif.read_at" class="ml-2 text-xs text-gray-500">(lu)</span>
        </li>
      </ul>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import { useUserStore } from '@/store/user';
import api from '@/plugins/axios';
import NegotiationChat from '@/components/NegotiationChat.vue';
import Echo from '@/plugins/echo.js';

const userStore = useUserStore();
const reservations = ref([]);
const loading = ref(true);
const approvingId = ref(null);
const notifications = ref([]);
const notifLoading = ref(true);
const negotiations = ref([]);
const negotiationsLoading = ref(true);
const showNegotiationChat = ref(false);
const selectedNegotiation = ref(null);

async function fetchReservations() {
  loading.value = true;
  try {
    const res = await api.get('/reservations');
    // On ne garde que les réservations en attente pour la localité de l'admin
    const adminLocationId = userStore.user?.location_id;
    reservations.value = res.data.filter(r =>
      r.status === 'en attente' &&
      r.terrain?.location_id === adminLocationId
    );
  } finally {
    loading.value = false;
  }
}

async function approveReservation(id) {
  approvingId.value = id;
  try {
    await api.post(`/reservations/${id}/approve`);
    await fetchReservations();
    await fetchNotifications();
    // Optionnel : afficher un toast de succès
  } catch (e) {
    // Optionnel : afficher un toast d'erreur
    await fetchReservations();
    await fetchNotifications();
  } finally {
    approvingId.value = null;
  }
}

async function rejectReservation(id) {
  approvingId.value = id;
  try {
    await api.post(`/reservations/${id}/reject`);
    await fetchReservations();
    await fetchNotifications();
    // Optionnel : afficher un toast de succès
  } catch (e) {
    // Optionnel : afficher un toast d'erreur
    await fetchReservations();
    await fetchNotifications();
  } finally {
    approvingId.value = null;
  }
}

async function fetchNotifications() {
  notifLoading.value = true;
  try {
    const res = await api.get('/notifications');
    notifications.value = res.data.data || res.data; // selon la structure Laravel
  } finally {
    notifLoading.value = false;
  }
}

async function fetchNegotiations() {
  negotiationsLoading.value = true;
  try {
    const res = await api.get('/reservations');
    const adminLocationId = userStore.user?.location_id;
    negotiations.value = res.data.filter(r =>
      r.status === 'en négociation' &&
      r.terrain?.location_id === adminLocationId
    );
  } finally {
    negotiationsLoading.value = false;
  }
}
function openNegotiationChat(reservation) {
  selectedNegotiation.value = reservation;
  showNegotiationChat.value = true;
}

onMounted(() => {
  fetchReservations();
  fetchNegotiations();
  fetchNotifications();
  setupEchoListeners();
});

onUnmounted(() => {
  // Nettoyer les listeners Echo
  if (window.Echo) {
    window.Echo.leaveChannel('reservations');
    window.Echo.leaveChannel(`admin.${userStore.user?.location_id}`);
    negotiations.value.forEach(neg => {
      window.Echo.leaveChannel(`reservation.${neg.id}`);
    });
  }
});

function setupEchoListeners() {
  if (!window.Echo || !userStore.user) return;

  // Écouter les nouvelles réservations pour les admins
  window.Echo.channel('reservations')
    .listen('NewReservationEvent', (e) => {
      console.log('Nouvelle réservation reçue (admin):', e);
      // Rafraîchir si c'est pour la localité de l'admin
      if (e.reservation.terrain?.location_id === userStore.user.location_id) {
        fetchReservations();
        fetchNotifications();
      }
    });

  // Écouter les canaux privés pour les admins
  window.Echo.private(`admin.${userStore.user.location_id}`)
    .listen('NewReservationEvent', (e) => {
      console.log('Nouvelle réservation privée reçue (admin):', e);
      fetchReservations();
      fetchNotifications();
    });

  // Écouter les messages de négociation
  negotiations.value.forEach(neg => {
    window.Echo.private(`reservation.${neg.id}`)
      .listen('NewMessageEvent', (e) => {
        console.log('Nouveau message de négociation reçu (admin):', e);
        fetchNegotiations();
      });
  });
}
</script> 