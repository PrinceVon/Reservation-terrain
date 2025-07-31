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
              <v-btn color="info" class="ml-2 text-white font-bold" @click="openReceipt(r)">
                Voir le reçu
              </v-btn>
            </template>
            <template v-else-if="r.status === 'terminée'">
              <span class="text-gray-700 font-bold">Terminée</span>
              <v-btn 
                v-if="!r.has_review" 
                color="success" 
                class="ml-2 text-white font-bold" 
                @click="openReviewModal(r)"
              >
                Laisser un avis
              </v-btn>
              <span v-else class="ml-2 text-green-600 font-semibold">✓ Avis déposé</span>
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

    <v-dialog v-model="showReceiptModal" max-width="500">
      <v-card>
        <v-card-title class="text-lg font-bold text-green-700">Reçu de paiement</v-card-title>
        <v-card-text v-if="receiptReservation">
          <div class="mb-2"><span class="font-semibold">Réservation n° :</span> {{ receiptReservation.id }}</div>
          <div class="mb-2"><span class="font-semibold">Terrain :</span> {{ receiptReservation.terrain?.name }}</div>
          <div class="mb-2"><span class="font-semibold">Localité :</span> {{ receiptReservation.terrain?.location?.name }}</div>
          <div class="mb-2"><span class="font-semibold">Date :</span> {{ formatDate(receiptReservation.date) }}</div>
          <div class="mb-2"><span class="font-semibold">Heure :</span> {{ formatTime(receiptReservation.start_time) }} - {{ formatTime(receiptReservation.end_time) }}</div>
          <div class="mb-2"><span class="font-semibold">Montant payé :</span> {{ receiptReservation.price }} FCFA</div>
          <div class="mb-2"><span class="font-semibold">Numéro TMoney :</span> {{ receiptReservation.tmoney_number || '-' }}</div>
          <div class="mb-2"><span class="font-semibold">Statut :</span> <span :class="statusClass(receiptReservation.status)">{{ receiptReservation.status }}</span></div>
          <div class="mb-2"><span class="font-semibold">Client :</span> {{ userStore.user?.name }}</div>
          <div class="mb-2"><span class="font-semibold">Date du paiement :</span> {{ new Date().toLocaleString('fr-FR') }}</div>
          <div class="flex justify-center my-4">
            <QrcodeVue :value="JSON.stringify({ id: receiptReservation.id })" :size="120" />
          </div>
        </v-card-text>
        <v-card-actions>
          <v-btn color="primary" class="text-white font-bold" @click="downloadReceiptPDF">Télécharger PDF</v-btn>
          <v-spacer />
          <v-btn color="grey" text @click="closeReceiptModal">Fermer</v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>

    <!-- Modal pour les avis sur les réservations -->
    <v-dialog v-model="showReviewModal" max-width="500">
      <v-card>
        <v-card-title class="text-lg font-bold text-green-700">Avis sur la réservation</v-card-title>
        <v-card-text>
          <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Note</label>
            <div class="flex space-x-2">
              <button
                v-for="star in 5"
                :key="star"
                type="button"
                @click="newReview.rating = star"
                @mouseenter="hoverRating = star"
                @mouseleave="hoverRating = 0"
                class="text-3xl transition-colors cursor-pointer"
                :style="{
                  color: (hoverRating >= star || newReview.rating >= star) ? '#fbbf24' : '#9ca3af',
                  'font-size': '2rem',
                  'line-height': '1'
                }"
              >
                ★
              </button>
            </div>
            <p class="text-sm text-gray-500 mt-1">Cliquez sur les étoiles pour noter</p>
          </div>

          <div class="mb-4">
            <v-textarea
              v-model="newReview.comment"
              label="Commentaire (optionnel)"
              rows="4"
              outlined
              dense
              placeholder="Partagez votre expérience avec ce terrain..."
              maxlength="500"
            />
            <p class="text-sm text-gray-500 mt-1">{{ newReview.comment.length }}/500 caractères</p>
          </div>

          <div class="bg-gray-50 p-3 rounded">
            <h4 class="font-semibold text-gray-900 mb-2">Détails de la réservation</h4>
            <p class="text-sm text-gray-700">Terrain : {{ selectedReservation?.terrain?.name }}</p>
            <p class="text-sm text-gray-700">Date : {{ selectedReservation ? formatDate(selectedReservation.date) : '' }}</p>
            <p class="text-sm text-gray-700">Heure : {{ selectedReservation ? formatTime(selectedReservation.start_time) + ' - ' + formatTime(selectedReservation.end_time) : '' }}</p>
          </div>
        </v-card-text>
        <v-card-actions>
          <v-spacer />
          <v-btn color="grey" text @click="closeReviewModal">Annuler</v-btn>
          <v-btn 
            color="success" 
            class="text-white font-bold" 
            @click="submitReview" 
            :disabled="!newReview.rating || isSubmittingReview"
          >
            {{ isSubmittingReview ? 'Envoi...' : 'Publier l\'avis' }}
          </v-btn>
        </v-card-actions>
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
import jsPDF from 'jspdf';
import QrcodeVue from 'qrcode.vue';
import QRCode from 'qrcode';
import { useToast } from 'vue-toastification';

const userStore = useUserStore();
const toast = useToast();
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
const showReceiptModal = ref(false);
const receiptReservation = ref(null);
const showReviewModal = ref(false);
const isSubmittingReview = ref(false);

const newReview = ref({
  rating: 0,
  comment: ''
});

const hoverRating = ref(0);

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
  try {
    await api.post(`/reservations/${selectedReservation.value.id}/pay-tmoney`, { tmoney_number: tmoneyNumber.value });
    // Récupère la réservation complète avant de réinitialiser selectedReservation
    const res = await api.get(`/reservations/${selectedReservation.value.id}`);
    receiptReservation.value = res.data;
    showReceiptModal.value = true;
    closePaymentModal(); // selectedReservation.value = null ici, après
    await fetchReservations();
    toast.success('Paiement effectué avec succès !');
  } catch (error) {
    toast.error('Erreur lors du paiement.');
  }
}

function openNegotiationChat(reservation) {
  selectedNegotiation.value = reservation;
  showNegotiationChat.value = true;
}

function openReceipt(reservation) {
  // Récupère la réservation complète pour avoir terrain/localité à jour
  api.get(`/reservations/${reservation.id}`).then(res => {
    receiptReservation.value = res.data;
    showReceiptModal.value = true;
  });
}
function closeReceiptModal() {
  showReceiptModal.value = false;
  receiptReservation.value = null;
}

function openReviewModal(reservation) {
  selectedReservation.value = reservation;
  newReview.value = { rating: 0, comment: '' };
  showReviewModal.value = true;
}

function closeReviewModal() {
  showReviewModal.value = false;
  selectedReservation.value = null;
  newReview.value = { rating: 0, comment: '' };
}

async function submitReview() {
  if (!newReview.value.rating || !selectedReservation.value) return;

  try {
    isSubmittingReview.value = true;
    await api.post('/reviews', {
      reservation_id: selectedReservation.value.id,
      rating: newReview.value.rating,
      comment: newReview.value.comment
    });
    
    // Marquer la réservation comme ayant un avis
    selectedReservation.value.has_review = true;
    
    closeReviewModal();
    await fetchReservations();
    toast.success('Avis soumis avec succès !');
  } catch (error) {
    console.error('Erreur lors de la soumission de l\'avis:', error);
    toast.error('Erreur lors de la soumission de l\'avis.');
  } finally {
    isSubmittingReview.value = false;
  }
}

async function downloadReceiptPDF() {
  if (!receiptReservation.value) return;
  const r = receiptReservation.value;
  const doc = new jsPDF();
  doc.setFontSize(16);
  doc.text('Reçu de paiement - FIVE CITY SPORTS', 14, 18);
  doc.setFontSize(12);
  let y = 32;
  doc.text(`Réservation n° : ${r.id}`, 14, y); y += 8;
  doc.text(`Terrain : ${r.terrain?.name || '-'}`, 14, y); y += 8;
  doc.text(`Localité : ${r.terrain?.location?.name || '-'}`, 14, y); y += 8;
  doc.text(`Date : ${formatDate(r.date)}`, 14, y); y += 8;
  doc.text(`Heure : ${formatTime(r.start_time)} - ${formatTime(r.end_time)}`, 14, y); y += 8;
  doc.text(`Montant payé : ${r.price} FCFA`, 14, y); y += 8;
  doc.text(`Numéro TMoney : ${r.tmoney_number || '-'}`, 14, y); y += 8;
  doc.text(`Statut : ${r.status}`, 14, y); y += 8;
  doc.text(`Client : ${userStore.user?.name || '-'}`, 14, y); y += 8;
  doc.text(`Date du paiement : ${new Date().toLocaleString('fr-FR')}`, 14, y); y += 8;
  // Génère le QR code en data URL et l'ajoute au PDF
  const qrValue = JSON.stringify({ id: r.id });
  try {
    const qrDataUrl = await QRCode.toDataURL(qrValue);
    doc.addImage(qrDataUrl, 'PNG', 140, 32, 40, 40);
  } catch (e) {}
  doc.save(`recu_reservation_${r.id}.pdf`);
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