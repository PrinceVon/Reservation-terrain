<template>
  <div class="w-full p-6">
    <h2 class="text-2xl font-bold mb-4 text-green-800">Réservations à approuver</h2>
    <div v-if="loading" class="text-gray-900 text-base">Chargement...</div>
    <div v-else>
      <div v-if="reservations.length === 0" class="text-gray-700 text-base">Aucune réservation en attente.</div>
      <div v-for="reservation in reservations" :key="reservation.id" :class="['mb-4 p-4 border rounded bg-white shadow transition-all duration-300', highlightedReservationId === reservation.id ? 'highlighted-reservation' : '']">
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
      <div v-for="neg in negotiations" :key="neg.id" :class="['mb-4 p-4 border rounded bg-yellow-50 shadow transition-all duration-300', highlightedReservationId === neg.id ? 'highlighted-reservation' : '']">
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

    <!-- Modal de rejet de réservation -->
    <div v-if="showRejectModal" class="fixed inset-0 bg-transparent backdrop-blur-sm flex items-center justify-center p-4 z-50" @click.self="showRejectModal = false">
      <div class="bg-white rounded-2xl p-8 max-w-md w-full border border-gray-200">
        <h3 class="text-xl font-bold text-gray-900 mb-4">Rejeter la réservation</h3>
        <p class="text-gray-600 mb-6">
          Veuillez indiquer la raison du rejet. Le client recevra cette information.
        </p>

        <!-- Motifs prédéfinis -->
        <div class="space-y-3 mb-4">
          <label class="block text-gray-900 font-semibold mb-2">Motif de rejet :</label>
          <div class="space-y-2">
            <label v-for="reason in predefinedReasons" :key="reason.value" class="flex items-center">
              <input 
                type="radio" 
                :value="reason.value" 
                v-model="rejectionReason"
                class="mr-3 text-blue-500"
              >
              <span class="text-gray-700">{{ reason.label }}</span>
            </label>
            <label class="flex items-center">
              <input 
                type="radio" 
                value="custom" 
                v-model="rejectionReason"
                class="mr-3 text-blue-500"
              >
              <span class="text-gray-700">Autre motif</span>
            </label>
          </div>
        </div>

        <!-- Motif personnalisé -->
        <div v-if="rejectionReason === 'custom'" class="mb-6">
          <label class="block text-gray-900 font-semibold mb-2">Motif personnalisé :</label>
          <textarea
            v-model="customRejectionReason"
            placeholder="Expliquez la raison du rejet..."
            class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
            rows="3"
            maxlength="500"
          ></textarea>
          <div class="text-sm text-gray-500 mt-1">
            {{ customRejectionReason.length }}/500 caractères
          </div>
        </div>

        <!-- Boutons -->
        <div class="flex gap-3 justify-end">
          <button
            @click="closeRejectModal"
            class="px-4 py-2 text-gray-600 hover:text-gray-800 font-semibold transition-colors"
          >
            Annuler
          </button>
          <button
            @click="confirmRejectReservation"
            :disabled="!rejectionReason || (rejectionReason === 'custom' && !customRejectionReason.trim()) || approvingId === selectedReservationForRejection?.id"
            class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg font-semibold transition-colors duration-200 disabled:opacity-50"
          >
            <span v-if="approvingId === selectedReservationForRejection?.id">Traitement...</span>
            <span v-else>Rejeter</span>
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import { useRouter, useRoute } from 'vue-router';
import { useUserStore } from '@/store/user';
import api from '@/plugins/axios';
import NegotiationChat from '@/components/NegotiationChat.vue';
import Echo from '@/plugins/echo.js';
import { useToast } from 'vue-toastification';

const userStore = useUserStore();
const toast = useToast();
const router = useRouter();
const route = useRoute();
const reservations = ref([]);
const loading = ref(true);
const approvingId = ref(null);
const notifications = ref([]);
const notifLoading = ref(true);
const negotiations = ref([]);
const negotiationsLoading = ref(true);
const showNegotiationChat = ref(false);
const selectedNegotiation = ref(null);
const showRejectModal = ref(false);
const selectedReservationForRejection = ref(null);
const rejectionReason = ref('');
const customRejectionReason = ref('');
const highlightedReservationId = ref(null);
const predefinedReasons = [
  { value: 'terrain_indisponible', label: 'Terrain indisponible à cette date/heure' },
  { value: 'maintenance', label: 'Maintenance prévue' },
  { value: 'evenement', label: 'Événement spécial' },
  { value: 'horaires', label: 'Horaire non autorisé' },
  { value: 'capacite', label: 'Capacité dépassée' }
];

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
    toast.success('Réservation approuvée avec succès !');
  } catch (e) {
    toast.error('Erreur lors de l\'approbation de la réservation.');
    await fetchReservations();
    await fetchNotifications();
  } finally {
    approvingId.value = null;
  }
}

async function rejectReservation(id) {
  // Ouvrir le modal de rejet
  selectedReservationForRejection.value = reservations.value.find(r => r.id === id);
  showRejectModal.value = true;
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

async function confirmRejectReservation() {
  if (!rejectionReason.value) {
    toast.error('Veuillez sélectionner un motif de rejet');
    return;
  }

  let finalReason = rejectionReason.value;
  if (rejectionReason.value === 'custom') {
    if (!customRejectionReason.value.trim()) {
      toast.error('Veuillez saisir un motif personnalisé');
      return;
    }
    finalReason = customRejectionReason.value.trim();
  } else {
    // Utiliser le label du motif prédéfini
    const reason = predefinedReasons.find(r => r.value === rejectionReason.value);
    finalReason = reason ? reason.label : rejectionReason.value;
  }

  approvingId.value = selectedReservationForRejection.value.id;
  try {
    await api.post(`/reservations/${selectedReservationForRejection.value.id}/reject`, {
      rejection_reason: finalReason
    });
    await fetchReservations();
    await fetchNotifications();
    toast.success('Réservation rejetée avec succès !');
    closeRejectModal();
  } catch (e) {
    console.error('Erreur:', e);
    if (e.response?.data?.errors) {
      toast.error(Object.values(e.response.data.errors).flat().join(', '));
    } else {
      toast.error('Erreur lors du rejet de la réservation.');
    }
    await fetchReservations();
    await fetchNotifications();
  } finally {
    approvingId.value = null;
  }
}

function closeRejectModal() {
  showRejectModal.value = false;
  selectedReservationForRejection.value = null;
  rejectionReason.value = '';
  customRejectionReason.value = '';
}

onMounted(async () => {
  await fetchReservations();
  await fetchNegotiations();
  fetchNotifications();
  setupEchoListeners();
  
  // Vérifier si on doit ouvrir automatiquement une messagerie
  const openChatId = route.query.openChat;
  if (openChatId) {
    // Trouver la réservation correspondante
    const reservation = negotiations.value.find(neg => neg.id == openChatId);
    if (reservation) {
      openNegotiationChat(reservation);
      // Nettoyer l'URL
      router.replace({ query: {} });
    }
  }
  
  // Vérifier si on doit mettre en surbrillance une réservation
  const highlightId = route.query.highlight;
  if (highlightId) {
    const reservationId = parseInt(highlightId);
    
    // Vérifier si la réservation existe dans les listes (réservations ou négociations)
    const reservationExists = reservations.value.some(r => r.id === reservationId) || 
                              negotiations.value.some(n => n.id === reservationId);
    
    if (reservationExists) {
      highlightedReservationId.value = reservationId;
      
      // Son de notification (facultatif)
      try {
        const audioContext = new (window.AudioContext || window.webkitAudioContext)();
        const oscillator = audioContext.createOscillator();
        const gainNode = audioContext.createGain();
        
        oscillator.connect(gainNode);
        gainNode.connect(audioContext.destination);
        
        oscillator.frequency.setValueAtTime(800, audioContext.currentTime);
        oscillator.frequency.exponentialRampToValueAtTime(1200, audioContext.currentTime + 0.1);
        
        gainNode.gain.setValueAtTime(0.3, audioContext.currentTime);
        gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.3);
        
        oscillator.start(audioContext.currentTime);
        oscillator.stop(audioContext.currentTime + 0.3);
      } catch (e) {
        console.log('Audio non supporté par ce navigateur');
      }
      
      // Scroll vers la réservation en surbrillance
      setTimeout(() => {
        const highlightedElement = document.querySelector('.highlighted-reservation');
        if (highlightedElement) {
          highlightedElement.scrollIntoView({ 
            behavior: 'smooth', 
            block: 'center' 
          });
        }
      }, 100);
      

      
      // Nettoyer l'URL et la surbrillance après 4 secondes
      setTimeout(() => {
        highlightedReservationId.value = null;
        router.replace({ query: {} });
      }, 4000);
    } else {
      // Si la réservation n'existe pas, nettoyer l'URL immédiatement
      router.replace({ query: {} });
      toast.warning('Réservation non trouvée.');
    }
  }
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

<style scoped>
/* Effet de surbrillance pour les réservations admin */
.highlighted-reservation {
  animation: adminHighlightPulse 4s ease-in-out;
  background: linear-gradient(135deg, rgba(34, 197, 94, 0.2), rgba(16, 185, 129, 0.2)) !important;
  border-left: 4px solid #22c55e !important;
  border-right: 2px solid #10b981 !important;
  box-shadow: 0 0 20px rgba(34, 197, 94, 0.3) !important;
  position: relative;
}

.highlighted-reservation::before {
  content: '✨';
  position: absolute;
  top: 8px;
  right: 8px;
  font-size: 1.2rem;
  animation: sparkle 1.5s ease-in-out infinite;
}

.highlighted-reservation::after {
  content: '';
  position: absolute;
  top: 0;
  left: -4px;
  width: 4px;
  height: 100%;
  background: linear-gradient(135deg, #22c55e, #10b981);
  animation: borderGlow 1.5s ease-in-out infinite;
}

@keyframes adminHighlightPulse {
  0% {
    background: linear-gradient(135deg, rgba(34, 197, 94, 0.4), rgba(16, 185, 129, 0.4)) !important;
    transform: scale(1.02);
  }
  25% {
    background: linear-gradient(135deg, rgba(34, 197, 94, 0.3), rgba(16, 185, 129, 0.3)) !important;
    transform: scale(1.01);
  }
  50% {
    background: linear-gradient(135deg, rgba(34, 197, 94, 0.2), rgba(16, 185, 129, 0.2)) !important;
    transform: scale(1);
  }
  75% {
    background: linear-gradient(135deg, rgba(34, 197, 94, 0.3), rgba(16, 185, 129, 0.3)) !important;
    transform: scale(1.01);
  }
  100% {
    background: linear-gradient(135deg, rgba(34, 197, 94, 0.2), rgba(16, 185, 129, 0.2)) !important;
    transform: scale(1);
  }
}

@keyframes sparkle {
  0%, 100% {
    opacity: 1;
    transform: scale(1) rotate(0deg);
  }
  50% {
    opacity: 0.5;
    transform: scale(1.2) rotate(180deg);
  }
}

@keyframes borderGlow {
  0%, 100% {
    opacity: 1;
    box-shadow: 0 0 10px rgba(34, 197, 94, 0.5);
  }
  50% {
    opacity: 0.7;
    box-shadow: 0 0 20px rgba(34, 197, 94, 0.8);
  }
}

/* Transitions fluides */
.transition-all {
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}
</style> 