<template>
  <div class="p-8 max-w-xl mx-auto">
    <h1 class="text-2xl font-bold text-green-700 mb-6">Scanner un QR Code (Réservation / Abonnement)</h1>
    <!-- Bloc de scan html5-qrcode -->
    <div class="mb-6">
      <button v-if="!html5QrCodeActive" @click="startHtml5Qrcode" class="bg-purple-600 text-white px-4 py-2 rounded font-bold hover:bg-purple-700 mb-2">
        Démarrer le scan
      </button>
      <button v-if="html5QrCodeActive" @click="stopHtml5Qrcode" class="bg-gray-600 text-white px-4 py-2 rounded font-bold hover:bg-gray-700 mb-2 ml-2">
        Arrêter le scan
      </button>
      <div :id="html5QrCodeId" class="rounded shadow border border-gray-200 mt-2"></div>
      <div v-if="html5QrCodeError && !shouldHideHtml5QrcodeError" class="mt-2 text-red-600">Erreur html5-qrcode: {{ html5QrCodeError }}</div>
    </div>

    <!-- Résultat du scan -->
    <div v-if="scanned" class="mb-4">
      <div v-if="reservationDetails" class="mt-4 border rounded p-4 bg-white">
        <h2 class="font-bold text-lg mb-2">
          {{ reservationDetails.type === 'subscription' ? 'Détails de l\'abonnement' : 
             reservationDetails.type === 'message' ? 'Résultat du scan' : 'Détails de la réservation' }}
        </h2>
        <div class="grid grid-cols-2 gap-2 text-sm">
          <div class="text-gray-600">ID</div><div class="font-semibold">{{ reservationDetails.id }}</div>
          <div class="text-gray-600">Terrain</div><div class="font-semibold">{{ reservationDetails.terrain?.name || 'N/A' }}</div>
          <div class="text-gray-600">Localité</div><div class="font-semibold">{{ reservationDetails.terrain?.location?.name || 'N/A' }}</div>
          <div v-if="reservationDetails.type !== 'subscription' && reservationDetails.type !== 'message'" class="text-gray-600">Date</div>
          <div v-if="reservationDetails.type !== 'subscription' && reservationDetails.type !== 'message'" class="font-semibold">{{ reservationDetails.date }}</div>
          <div v-if="reservationDetails.type !== 'subscription' && reservationDetails.type !== 'message'" class="text-gray-600">Heure</div>
          <div v-if="reservationDetails.type !== 'subscription' && reservationDetails.type !== 'message'" class="font-semibold">{{ reservationDetails.start_time }} - {{ reservationDetails.end_time }}</div>
          <div class="text-gray-600">Montant</div><div class="font-semibold">{{ reservationDetails.price }} FCFA</div>
          <div class="text-gray-600">Client</div><div class="font-semibold">{{ reservationDetails.user?.name || 'N/A' }} ({{ reservationDetails.user?.email || 'N/A' }})</div>
          <div class="text-gray-600">Statut</div><div class="font-semibold">{{ reservationDetails.status }}</div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onBeforeUnmount, computed } from 'vue';
import api from '@/plugins/axios';
import { Html5Qrcode } from 'html5-qrcode';
import { useToast } from 'vue-toastification';

const scanned = ref(false);
const success = ref(false);
const error = ref('');
const reservationDetails = ref(null);

// html5-qrcode
const html5QrCode = ref(null);
const html5QrCodeLoaded = ref(false);
const html5QrCodeResult = ref('');
const html5QrCodeError = ref('');
const html5QrCodeActive = ref(false);
const html5QrCodeId = 'html5qr-video';
const toast = useToast();

// Ajout d'un computed pour masquer l'erreur NotFoundException
const shouldHideHtml5QrcodeError = computed(() => {
  if (!html5QrCodeError.value) return false;
  // Masquer l'erreur de parse NotFoundException
  return html5QrCodeError.value.includes('No MultiFormat Readers were able to detect the code') ||
         html5QrCodeError.value.includes('QR code parse error, error = NotFoundException');
});

function startHtml5Qrcode() {
  if (html5QrCode.value) return;
  html5QrCode.value = new Html5Qrcode(html5QrCodeId);
  html5QrCodeActive.value = true;
  html5QrCode.value.start(
    { facingMode: 'environment' },
    { fps: 10, qrbox: 250 },
    async (decodedText, decodedResult) => {
      if (scanned.value) return;
      // Ne pas afficher le contenu brut du QR code
      scanned.value = true;
      error.value = '';
      success.value = false;
      // Essayer d'abord de traiter comme un jeton chiffré
      try {
        // Essayer d'abord abonnement
        const subRes = await api.post('/subscriptions/qr/scan', { token: decodedText });
        success.value = true;
        
        // Gérer les différents types de retours du scan d'abonnement
        if (subRes.data.reservation) {
          // Cas normal : séance validée
          reservationDetails.value = subRes.data.reservation;
        } else if (subRes.data.subscription) {
          // Cas où l'abonnement est terminé ou la séance est déjà terminée
          reservationDetails.value = {
            id: `Abonnement ${subRes.data.subscription.id}`,
            terrain: subRes.data.subscription.terrain,
            date: 'N/A',
            start_time: 'N/A',
            end_time: 'N/A',
            price: subRes.data.subscription.price_per_month,
            user: subRes.data.subscription.user,
            status: subRes.data.subscription.status,
            type: 'subscription'
          };
        } else {
          // Cas où on a juste un message
          reservationDetails.value = {
            id: 'Scan effectué',
            terrain: { name: 'N/A' },
            date: 'N/A',
            start_time: 'N/A',
            end_time: 'N/A',
            price: 'N/A',
            user: { name: 'N/A' },
            status: 'N/A',
            type: 'message'
          };
        }
        
        html5QrCodeError.value = '';
        toast.success(subRes.data.message || 'Séance validée');
      } catch (e1) {
        // Si ce n'est pas un abonnement, essayer une réservation
        try {
          const res = await api.post('/reservations/qr/scan', { token: decodedText });
          success.value = true;
          reservationDetails.value = res.data.reservation;
          html5QrCodeError.value = '';
          toast.success('Réservation validée et marquée comme terminée !');
        } catch (e) {
          // Fallback: compat ancien QR non chiffré { id }
          try {
            const data = JSON.parse(decodedText);
            if (!data.id) throw new Error('no id');
            const res2 = await api.patch(`/reservations/${data.id}/mark-completed`);
            success.value = true;
            reservationDetails.value = res2.data;
            toast.success('Réservation validée et marquée comme terminée !');
          } catch (err) {
            // Afficher l'erreur la plus spécifique
            let errorMessage = 'QR non reconnu';
            if (e1.response?.data?.message) {
              errorMessage = e1.response.data.message;
            } else if (e.response?.data?.message) {
              errorMessage = e.response.data.message;
            } else if (err.response?.data?.message) {
              errorMessage = err.response.data.message;
            }
            error.value = errorMessage;
            const lower = errorMessage.toLowerCase();
            if (lower.includes('déjà terminée') || lower.includes('abonnement déjà terminé')) {
              toast.info(errorMessage);
            } else {
              toast.error(errorMessage);
            }
          }
        }
      }
      stopHtml5Qrcode();
    },
    (err) => {
      // Traduction des erreurs courantes
      let msg = err;
      if (typeof err === 'string') {
        if (err.includes('Device in use')) msg = 'Caméra déjà utilisée par une autre application.';
        else if (err.includes('NotAllowedError')) msg = 'Accès à la caméra refusé.';
        else if (err.includes('NotFoundError')) msg = 'Aucune caméra trouvée.';
        else if (err.includes('OverconstrainedError')) msg = 'Impossible de satisfaire les contraintes de la caméra.';
        else if (err.includes('NotReadableError')) msg = 'La caméra n\'est pas accessible (peut-être utilisée par une autre application).';
        else if (err.includes('AbortError')) msg = 'Erreur lors de l\'accès à la caméra.';
      }
      html5QrCodeError.value = msg;
    }
  ).then(() => {
    html5QrCodeLoaded.value = true;
  }).catch((err) => {
    let msg = err;
    if (typeof err === 'string') {
      if (err.includes('Device in use')) msg = 'Caméra déjà utilisée par une autre application.';
      else if (err.includes('NotAllowedError')) msg = 'Accès à la caméra refusé.';
      else if (err.includes('NotFoundError')) msg = 'Aucune caméra trouvée.';
      else if (err.includes('OverconstrainedError')) msg = 'Impossible de satisfaire les contraintes de la caméra.';
      else if (err.includes('NotReadableError')) msg = 'La caméra n\'est pas accessible (peut-être utilisée par une autre application).';
      else if (err.includes('AbortError')) msg = 'Erreur lors de l\'accès à la caméra.';
    }
    html5QrCodeError.value = msg;
    html5QrCodeActive.value = false;
  });
}

function stopHtml5Qrcode() {
  if (html5QrCode.value) {
    html5QrCode.value.stop().then(() => {
      html5QrCode.value.clear();
      html5QrCode.value = null;
      html5QrCodeActive.value = false;
    });
  }
}

onBeforeUnmount(() => {
  stopHtml5Qrcode();
});

// Simulation de scan pour le bouton test
async function onDecode(result) {
  scanned.value = true;
  error.value = '';
  success.value = false;
  try {
    const subRes = await api.post('/subscriptions/qr/scan', { token: result });
    success.value = true;
    
    // Gérer les différents types de retours du scan d'abonnement
    if (subRes.data.reservation) {
      // Cas normal : séance validée
      reservationDetails.value = subRes.data.reservation;
    } else if (subRes.data.subscription) {
      // Cas où l'abonnement est terminé ou la séance est déjà terminée
      reservationDetails.value = {
        id: `Abonnement ${subRes.data.subscription.id}`,
        terrain: subRes.data.subscription.terrain,
        date: 'N/A',
        start_time: 'N/A',
        end_time: 'N/A',
        price: subRes.data.subscription.price_per_month,
        user: subRes.data.subscription.user,
        status: subRes.data.subscription.status,
        type: 'subscription'
      };
    } else {
      // Cas où on a juste un message
      reservationDetails.value = {
        id: 'Scan effectué',
        terrain: { name: 'N/A' },
        date: 'N/A',
        start_time: 'N/A',
        end_time: 'N/A',
        price: 'N/A',
        user: { name: 'N/A' },
        status: 'N/A',
        type: 'message'
      };
    }
    
    toast.success(subRes.data.message || 'Séance validée');
  } catch (e1) {
    try {
      const res = await api.post('/reservations/qr/scan', { token: result });
      success.value = true;
      reservationDetails.value = res.data.reservation;
      toast.success('Réservation validée et marquée comme terminée !');
    } catch (e) {
      // Fallback test: JSON id
      try {
        const data = JSON.parse(result);
        const res2 = await api.patch(`/reservations/${data.id}/mark-completed`);
        success.value = true;
        reservationDetails.value = res2.data;
        toast.success('Réservation validée et marquée comme terminée !');
      } catch (err) {
        // Afficher l'erreur la plus spécifique
        let errorMessage = 'QR non reconnu';
        if (e1.response?.data?.message) {
          errorMessage = e1.response.data.message;
        } else if (e.response?.data?.message) {
          errorMessage = e.response.data.message;
        } else if (err.response?.data?.message) {
          errorMessage = err.response.data.message;
        }
        error.value = errorMessage;
        const lower = errorMessage.toLowerCase();
        if (lower.includes('déjà terminée') || lower.includes('abonnement déjà terminé')) {
          toast.info(errorMessage);
        } else {
          toast.error(errorMessage);
        }
      }
    }
  }
}
</script> 