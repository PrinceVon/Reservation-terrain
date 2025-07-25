<template>
  <div class="p-8 max-w-xl mx-auto">
    <h1 class="text-2xl font-bold text-green-700 mb-6">Scanner un QR Code</h1>
    <!-- Bloc de scan html5-qrcode -->
    <div class="mb-6">
      <button v-if="!html5QrCodeActive" @click="startHtml5Qrcode" class="bg-purple-600 text-white px-4 py-2 rounded font-bold hover:bg-purple-700 mb-2">
        Démarrer le scan (html5-qrcode)
      </button>
      <button v-if="html5QrCodeActive" @click="stopHtml5Qrcode" class="bg-gray-600 text-white px-4 py-2 rounded font-bold hover:bg-gray-700 mb-2 ml-2">
        Arrêter le scan (html5-qrcode)
      </button>
      <div :id="html5QrCodeId" class="rounded shadow border border-gray-200 mt-2"></div>
      <div v-if="html5QrCodeResult" class="mt-2 text-green-700">QR détecté (html5-qrcode): {{ html5QrCodeResult }}</div>
      <div v-if="html5QrCodeError && !shouldHideHtml5QrcodeError" class="mt-2 text-red-600">Erreur html5-qrcode: {{ html5QrCodeError }}</div>
    </div>

    <!-- Résultat du scan -->
    <div v-if="scanned" class="mb-4">
      <div v-if="success" class="text-green-700 font-bold text-lg mb-2">
        Réservation validée et marquée comme terminée !
      </div>
      <div v-else-if="error" class="text-red-600 font-bold text-lg mb-2">
        {{ error }}
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onBeforeUnmount, computed } from 'vue';
import api from '@/plugins/axios';
import { Html5Qrcode } from 'html5-qrcode';

const scanned = ref(false);
const success = ref(false);
const error = ref('');

// html5-qrcode
const html5QrCode = ref(null);
const html5QrCodeLoaded = ref(false);
const html5QrCodeResult = ref('');
const html5QrCodeError = ref('');
const html5QrCodeActive = ref(false);
const html5QrCodeId = 'html5qr-video';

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
      html5QrCodeResult.value = decodedText;
      scanned.value = true;
      error.value = '';
      success.value = false;
      let data;
      try {
        data = JSON.parse(decodedText);
      } catch (e) {
        error.value = 'QR code invalide (html5-qrcode).';
        return;
      }
      if (!data.id) {
        error.value = 'QR code non reconnu (html5-qrcode).';
        return;
      }
      try {
        await api.patch(`/reservations/${data.id}/mark-completed`);
        success.value = true;
        html5QrCodeError.value = '';
      } catch (e) {
        error.value = e.response?.data?.message || 'Erreur lors de la validation (html5-qrcode).';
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
  let data;
  try {
    data = JSON.parse(result);
  } catch (e) {
    error.value = 'QR code invalide (test).';
    return;
  }
  if (!data.id) {
    error.value = 'QR code non reconnu (test).';
    return;
  }
  try {
    await api.patch(`/reservations/${data.id}/mark-completed`);
    success.value = true;
  } catch (e) {
    error.value = e.response?.data?.message || 'Erreur lors de la validation (test).';
  }
}
</script> 