<template>
  <div class="w-full h-full bg-gradient-to-br from-green-50 to-emerald-50 rounded-2xl shadow-2xl p-8 border-2 border-green-200 overflow-y-auto">
    <!-- Header moderne avec détails d'abonnement -->
    <div class="bg-gradient-to-r from-green-600 to-emerald-600 p-6 rounded-t-2xl -m-8 mb-6 flex-shrink-0">
      <div class="flex items-center justify-between">
        <div class="flex items-center gap-3">
          <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center">
            <span class="text-2xl">💬</span>
          </div>
          <div>
            <h2 class="text-2xl font-black text-white">Négociation d'abonnement</h2>
            <p class="text-green-100 text-sm">Discutez et négociez le prix</p>
          </div>
        </div>
      </div>
      
      <!-- Détails de l'abonnement -->
      <div v-if="subscription.terrain" class="mt-4 p-4 bg-white/10 rounded-xl border border-white/20">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-white">
          <div>
            <p class="text-green-100 text-sm">Terrain</p>
            <p class="font-semibold">{{ subscription.terrain.name }}</p>
          </div>
          <div>
            <p class="text-green-100 text-sm">Localité</p>
            <p class="font-semibold">{{ subscription.terrain.location?.name }}</p>
          </div>
          <div>
            <p class="text-green-100 text-sm">Prix initial</p>
            <p class="font-semibold">{{ subscription.price_per_month }} FCFA/mois</p>
          </div>
          <div v-if="subscription.admin_proposed_price">
            <p class="text-green-100 text-sm">
              {{ lastProposerIsAdmin ? "Prix proposé par l'admin" : "Prix proposé par le client" }}
            </p>
            <p class="font-semibold text-yellow-300">{{ subscription.admin_proposed_price }} FCFA/mois</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Messages -->
    <div v-if="loading" class="flex justify-center items-center py-12">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-green-600"></div>
    </div>

    <div v-else class="space-y-4">
      <div v-for="message in messages" :key="message.id" class="flex gap-3">
        <div class="flex-shrink-0">
          <div class="w-10 h-10 rounded-full bg-gradient-to-r from-green-500 to-emerald-500 flex items-center justify-center text-white font-bold">
            {{ message.user.name.charAt(0).toUpperCase() }}
          </div>
        </div>
        <div class="flex-1">
          <div class="bg-white rounded-xl p-4 shadow-lg border border-green-200">
            <div class="flex items-center justify-between mb-2">
              <span class="font-semibold text-gray-800">{{ message.user.name }}</span>
              <span class="text-sm text-gray-500">{{ formatDate(message.created_at) }}</span>
            </div>
            <p class="text-gray-700">{{ message.content }}</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Formulaire de réponse -->
    <div v-if="subscription.status === 'en négociation'" class="mt-6">
      <div class="bg-white rounded-xl border-2 border-green-200 p-6 shadow-lg">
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
            class="w-full px-4 py-4 text-lg border-4 border-green-500 rounded-xl bg-white focus:border-green-700 focus:ring-4 focus:ring-green-300 transition-all duration-300 resize-none shadow-lg"
            placeholder="Tapez votre message ici..."
          ></textarea>
        </div>

        <!-- Prix proposé par le client -->
        <div class="mb-4">
          <label class="block text-lg font-bold text-gray-800 mb-3">Nouveau prix proposé (optionnel)</label>
          <div class="relative">
            <input
              v-model="newPrice"
              type="number"
              min="0"
              class="w-full px-4 py-4 text-lg border-4 border-green-500 rounded-xl bg-white focus:border-green-700 focus:ring-4 focus:ring-green-300 transition-all duration-300 shadow-lg"
              placeholder="Entrez un nouveau prix"
            />
            <div class="absolute right-4 top-1/2 transform -translate-y-1/2 text-green-700 font-bold">
              FCFA
            </div>
          </div>
        </div>

        <!-- Actions -->
        <div class="flex gap-4">
          <button
            @click="sendMessage"
            :disabled="!newMessage.trim() || sendingMessage"
            class="flex-1 px-6 py-4 bg-gradient-to-r from-green-500 to-emerald-500 text-white font-bold rounded-xl hover:from-green-600 hover:to-emerald-600 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-300 shadow-lg"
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
            Accepter le prix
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
            <p class="text-gray-600">Statut : <strong>{{ subscription.status }}</strong></p>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, watch, onUnmounted, computed } from 'vue';
import { useToast } from 'vue-toastification';
import api from '@/plugins/axios';
import { useUserStore } from '@/store/user';
import Echo from '@/plugins/echo.js';

const props = defineProps({
  subscriptionId: { type: Number, required: true },
});

const userStore = useUserStore();
const userId = userStore.user?.id;
const toast = useToast();

const subscription = ref({});
const messages = ref([]);
const loading = ref(true);
const sendingMessage = ref(false);
const newMessage = ref('');
const newPrice = ref('');
const error = ref('');
const success = ref(false);

// Déterminer qui a proposé le dernier prix
const lastProposerIsAdmin = computed(() => {
  if (!messages.value.length) return true; // défaut: admin pour la première proposition
  const last = messages.value[messages.value.length - 1];
  return last?.user?.role === 'admin';
});

onMounted(() => {
  fetchAll();
  setupEchoListener();
});

onUnmounted(() => {
  // Nettoyer le listener Echo
  if (window.Echo) {
    window.Echo.leaveChannel(`subscription.${props.subscriptionId}`);
  }
});

watch(() => props.subscriptionId, () => {
  fetchAll();
  setupEchoListener();
});

function setupEchoListener() {
  if (!window.Echo || !props.subscriptionId) return;

  // Écouter les nouveaux messages pour cet abonnement
  window.Echo.private(`subscription.${props.subscriptionId}`)
    .listen('NewMessageEvent', (e) => {      
      fetchAll();
    });
}

async function fetchAll() {
  loading.value = true;
  error.value = '';
  try {
    // Utiliser l'endpoint approprié selon le rôle (client vs admin)
    const isAdmin = userStore.user?.role === 'admin';
    const detailsUrl = isAdmin
      ? `/admin/subscriptions/${props.subscriptionId}`
      : `/subscriptions/${props.subscriptionId}`;
    const res = await api.get(detailsUrl);
    subscription.value = res.data;
    const resMsg = await api.get(`/subscriptions/${props.subscriptionId}/messages`);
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
    await api.post('/subscription-negotiations/message', {
      subscription_id: props.subscriptionId,
      content: newMessage.value,
      proposed_price: newPrice.value || undefined,
    });
    newMessage.value = '';
    newPrice.value = '';
    success.value = true;
    toast.success('Message envoyé avec succès !');
    fetchAll();
  } catch (e) {
    if (e.response?.status === 422) {
      // Erreur de validation
      const errors = e.response.data.errors;
      if (errors) {
        const errorMessages = Object.values(errors).flat().join(', ');
        error.value = `Erreur de validation : ${errorMessages}`;
      } else {
        error.value = 'Erreur de validation des données.';
      }
    } else {
      error.value = e.response?.data?.message || 'Erreur lors de l\'envoi.';
    }
    toast.error(error.value);
  } finally {
    sendingMessage.value = false;
  }
}

async function acceptNegotiation() {
  error.value = '';
  try {
    await api.patch(`/subscriptions/${props.subscriptionId}/accept-negotiation`);
    toast.success('Prix accepté avec succès !');
    fetchAll();
  } catch (e) {
    error.value = e.response?.data?.message || 'Erreur lors de l\'acceptation.';
    toast.error(error.value);
  }
}

async function refuseNegotiation() {
  error.value = '';
  try {
    await api.patch(`/subscriptions/${props.subscriptionId}/refuse-negotiation`);
    toast.success('Prix refusé. L\'abonnement est remis en attente.');
    fetchAll();
  } catch (e) {
    error.value = e.response?.data?.message || 'Erreur lors du refus.';
    toast.error(error.value);
  }
}

function formatDate(dateString) {
  const date = new Date(dateString);
  return date.toLocaleString('fr-FR', {
    day: '2-digit',
    month: '2-digit',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  });
}
</script>

<style scoped>
/* Styles spécifiques pour le chat d'abonnement */
</style>
