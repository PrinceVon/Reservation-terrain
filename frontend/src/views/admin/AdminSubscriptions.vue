<template>
  <div class="min-h-screen bg-gradient-to-br from-slate-900 via-blue-900 to-slate-800 p-6">
    <div class="max-w-7xl mx-auto">
      <!-- Header -->
      <div class="mb-8">
        <h1 class="text-3xl font-bold text-white mb-2">Gestion des Abonnements</h1>
        <p class="text-gray-300">Approuvez ou rejetez les demandes d'abonnement</p>
      </div>

      <!-- Filtres -->
      <div class="bg-white/10 backdrop-blur-md rounded-xl p-6 mb-6 border border-white/20">
        <div class="flex flex-wrap gap-4 items-center">
          <div>
            <label class="block text-white font-semibold mb-2">Statut</label>
            <select 
              v-model="selectedStatus" 
              @change="fetchSubscriptions"
              class="px-4 py-2 bg-white/10 border border-white/20 rounded-lg text-white focus:bg-white/20 focus:border-orange-500 focus:outline-none"
            >
              <option value="" class="bg-white text-green-900">Tous les statuts</option>
              <option value="en attente" class="bg-white text-green-900">En attente</option>
              <option value="approuvée" class="bg-white text-green-900">Approuvée</option>
              <option value="rejetée" class="bg-white text-green-900">Rejetée</option>
              <option value="terminée" class="bg-white text-green-900">Terminée</option>
              <option value="en négociation" class="bg-white text-green-900">En négociation</option>
              <option value="payée" class="bg-white text-green-900">Payée</option>
              <option value="annulée" class="bg-white text-green-900">Annulée</option>
            </select>
          </div>
        </div>
      </div>

      <!-- Loading -->
      <div v-if="loading" class="flex justify-center py-12">
        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-orange-500"></div>
      </div>

      <!-- Liste des abonnements -->
      <div v-else class="space-y-6">
        <div 
          v-for="subscription in filteredSubscriptions" 
          :key="subscription.id"
          :class="['bg-white/10 backdrop-blur-md rounded-xl p-6 border border-white/20 hover:bg-white/15 transition-all duration-300', highlightedSubscriptionId === subscription.id ? 'highlighted-subscription' : '']"
        >
          <div class="flex justify-between items-start mb-4">
            <div class="flex-1">
              <div class="flex items-center gap-3 mb-2">
                <h3 class="text-xl font-bold text-white">{{ subscription.user?.name }}</h3>
                <span :class="getStatusClass(subscription.status)" class="px-3 py-1 rounded-full text-xs font-semibold">
                  {{ getStatusLabel(subscription.status) }}
                </span>
              </div>
              <div class="text-gray-300 text-sm">
                📧 {{ subscription.user?.email }}
              </div>
            </div>
            <div class="text-right">
              <div class="text-2xl font-bold text-orange-400">
                {{ formatPrice(subscription.price_per_month) }} FCFA
              </div>
              <div class="text-sm text-gray-400">/mois</div>
            </div>
          </div>

          <!-- Détails du terrain -->
          <div class="bg-white/5 rounded-lg p-4 mb-4">
            <h4 class="font-semibold text-white mb-2">🏟️ {{ subscription.terrain?.name }}</h4>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 text-sm">
              <div>
                <span class="text-gray-400">Localisation :</span>
                <span class="text-white ml-2">{{ subscription.terrain?.location?.name }}</span>
              </div>
              <div>
                <span class="text-gray-400">Horaires :</span>
                <span class="text-white ml-2">{{ subscription.start_time }} - {{ subscription.end_time }}</span>
              </div>
              <div>
                <span class="text-gray-400">Jours :</span>
                <span class="text-white ml-2">{{ formatSelectedDays(subscription.selected_days) }}</span>
              </div>
              <div>
                <span class="text-gray-400">Début :</span>
                <span class="text-white ml-2">{{ formatDate(subscription.start_date) }}</span>
              </div>
            </div>
            <div v-if="subscription.notes" class="mt-3 pt-3 border-t border-white/10">
              <span class="text-gray-400">Notes :</span>
              <span class="text-white ml-2">{{ subscription.notes }}</span>
            </div>
          </div>

          <!-- Actions -->
          <div class="flex flex-wrap gap-3">
            <!-- Approuver -->
            <button 
              v-if="subscription.status === 'en attente'"
              @click="approveSubscription(subscription)"
              :disabled="processing"
              class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg font-semibold transition-colors duration-200 disabled:opacity-50"
            >
              ✅ Approuver
            </button>

            <!-- Proposer un prix -->
            <button 
              v-if="subscription.status === 'en attente'"
              @click="openProposePriceModal(subscription)"
              :disabled="processing"
              class="px-4 py-2 bg-yellow-600 hover:bg-yellow-700 text-white rounded-lg font-semibold transition-colors duration-200 disabled:opacity-50"
            >
              💰 Proposer un prix
            </button>

            <!-- Rejeter -->
            <button 
              v-if="subscription.status === 'en attente'"
              @click="openRejectModal(subscription)"
              :disabled="processing"
              class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg font-semibold transition-colors duration-200 disabled:opacity-50"
            >
              ❌ Rejeter
            </button>



            <!-- Terminer -->
            <button 
              v-if="['approuvée', 'annulée'].includes(subscription.status)"
              @click="terminateSubscription(subscription)"
              :disabled="processing"
              class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg font-semibold transition-colors duration-200 disabled:opacity-50"
            >
              🏁 Terminer
            </button>

            <!-- Voir la négociation -->
            <button 
              v-if="subscription.status === 'en négociation'"
              @click="viewNegotiation(subscription)"
              class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-semibold transition-colors duration-200"
            >
              💬 Voir la négociation
            </button>

            <!-- Voir les réservations -->
            <button 
              @click="viewReservations(subscription)"
              class="px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg font-semibold transition-colors duration-200"
            >
              📅 Voir les réservations ({{ subscription.reservations?.length || 0 }})
            </button>
          </div>
        </div>

        <!-- Aucun abonnement -->
        <div v-if="filteredSubscriptions.length === 0" class="text-center py-12">
          <div class="text-gray-400 text-lg">Aucun abonnement trouvé</div>
        </div>
      </div>
    </div>

    <!-- Modal de rejet -->
    <div v-if="showRejectModal" class="fixed inset-0 bg-transparent backdrop-blur-sm flex items-center justify-center p-4 z-50" @click.self="showRejectModal = false">
      <div class="bg-slate-800 rounded-2xl p-8 max-w-md w-full border border-white/20">
        <h3 class="text-xl font-bold text-white mb-4">Rejeter l'abonnement</h3>
        <p class="text-gray-300 mb-6">
          Veuillez indiquer la raison du rejet. Le client recevra cette information.
        </p>

        <!-- Motifs prédéfinis -->
        <div class="space-y-3 mb-4">
          <label class="block text-white font-semibold mb-2">Motif de rejet :</label>
          <div class="space-y-2">
            <label v-for="reason in predefinedReasons" :key="reason.value" class="flex items-center">
              <input 
                type="radio" 
                :value="reason.value" 
                v-model="rejectionReason"
                class="mr-3 text-orange-500"
              >
              <span class="text-gray-300">{{ reason.label }}</span>
            </label>
            <label class="flex items-center">
              <input 
                type="radio" 
                value="custom" 
                v-model="rejectionReason"
                class="mr-3 text-orange-500"
              >
              <span class="text-gray-300">Autre motif</span>
            </label>
          </div>
        </div>

        <!-- Motif personnalisé -->
        <div v-if="rejectionReason === 'custom'" class="mb-6">
          <label class="block text-white font-semibold mb-2">Motif personnalisé :</label>
          <textarea
            v-model="customRejectionReason"
            placeholder="Expliquez la raison du rejet..."
            rows="3"
            class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-gray-400 focus:bg-white/20 focus:border-orange-500 focus:outline-none resize-none"
          ></textarea>
        </div>

        <!-- Actions -->
        <div class="flex gap-3">
          <button 
            @click="closeRejectModal"
            class="flex-1 px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg font-semibold transition-colors duration-200"
          >
            Annuler
          </button>
          <button 
            @click="confirmReject"
            :disabled="!canReject || processing"
            class="flex-1 px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg font-semibold transition-colors duration-200 disabled:opacity-50"
          >
            {{ processing ? 'Traitement...' : 'Confirmer le rejet' }}
          </button>
        </div>
      </div>
    </div>

    <!-- Modal de proposition de prix -->
    <div v-if="showProposePriceModal" class="fixed inset-0 bg-transparent backdrop-blur-sm flex items-center justify-center p-4 z-50" @click.self="showProposePriceModal = false">
      <div class="bg-slate-800 rounded-2xl p-8 max-w-2xl w-full border border-white/20">
        <h3 class="text-xl font-bold text-white mb-4">💰 Proposer un prix pour l'abonnement</h3>
        <p class="text-gray-300 mb-6">
          Proposez un nouveau prix à ce client. Il pourra l'accepter, le refuser ou négocier.
        </p>

        <!-- Détails de l'abonnement -->
        <div v-if="subscriptionToProposePrice" class="bg-white/10 rounded-lg p-4 mb-6">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
            <div>
              <span class="text-gray-400">Client :</span>
              <span class="text-white ml-2">{{ subscriptionToProposePrice.user?.name }}</span>
            </div>
            <div>
              <span class="text-gray-400">Prix initial :</span>
              <span class="text-white ml-2">{{ formatPrice(subscriptionToProposePrice.price_per_month) }} FCFA/mois</span>
            </div>
            <div>
              <span class="text-gray-400">Terrain :</span>
              <span class="text-white ml-2">{{ subscriptionToProposePrice.terrain?.name }}</span>
            </div>
            <div>
              <span class="text-gray-400">Localité :</span>
              <span class="text-white ml-2">{{ subscriptionToProposePrice.terrain?.location?.name }}</span>
            </div>
          </div>
        </div>

        <!-- Formulaire -->
        <div class="space-y-4">
          <!-- Prix proposé -->
          <div>
            <label class="block text-white font-semibold mb-2">Nouveau prix mensuel (FCFA)</label>
            <div class="relative">
              <input
                v-model="proposedPrice"
                type="number"
                min="0"
                class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-gray-400 focus:bg-white/20 focus:border-yellow-500 focus:outline-none"
                placeholder="Entrez le nouveau prix"
              />
              <div class="absolute right-4 top-1/2 transform -translate-y-1/2 text-yellow-400 font-bold">
                FCFA
              </div>
            </div>
          </div>

          <!-- Notes admin -->
          <div>
            <label class="block text-white font-semibold mb-2">Notes internes (optionnel)</label>
            <textarea
              v-model="adminNotes"
              placeholder="Notes pour l'équipe..."
              rows="2"
              class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-gray-400 focus:bg-white/20 focus:border-yellow-500 focus:outline-none resize-none"
            ></textarea>
          </div>

          <!-- Message au client -->
          <div>
            <label class="block text-white font-semibold mb-2">Message au client *</label>
            <textarea
              v-model="clientMessage"
              placeholder="Expliquez pourquoi vous proposez ce prix..."
              rows="3"
              class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-gray-400 focus:bg-white/20 focus:border-yellow-500 focus:outline-none resize-none"
            ></textarea>
          </div>
        </div>

        <!-- Actions -->
        <div class="flex gap-3 mt-6">
          <button 
            @click="closeProposePriceModal"
            class="flex-1 px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg font-semibold transition-colors duration-200"
          >
            Annuler
          </button>
          <button 
            @click="confirmProposePrice"
            :disabled="!canProposePrice || processing"
            class="flex-1 px-4 py-2 bg-yellow-600 hover:bg-yellow-700 text-white rounded-lg font-semibold transition-colors duration-200 disabled:opacity-50"
          >
            {{ processing ? 'Traitement...' : 'Proposer le prix' }}
          </button>
        </div>
      </div>
    </div>
  </div>
  
  <!-- Modal de chat de négociation -->
  <div v-if="showNegotiationChat" class="fixed inset-0 z-50 flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" @click="showNegotiationChat = false"></div>
    <div class="relative bg-slate-900 rounded-2xl border border-white/20 shadow-2xl w-full max-w-5xl h-[90vh] flex flex-col">
      <div class="flex items-center justify-between p-4 border-b border-white/10">
        <h3 class="text-white font-bold text-lg">Négociation d'abonnement</h3>
        <button @click="showNegotiationChat = false" class="text-white/80 hover:text-white">✖</button>
      </div>
      <div class="flex-1 overflow-hidden">
        <SubscriptionNegotiationChat v-if="selectedNegotiation" :subscription-id="selectedNegotiation.id" class="w-full h-full overflow-y-auto" />
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { useRouter, useRoute } from 'vue-router';
import { useToast } from 'vue-toastification';
import api from '@/plugins/axios';
import SubscriptionNegotiationChat from '@/components/SubscriptionNegotiationChat.vue';

const router = useRouter();
const route = useRoute();
const toast = useToast();

// État
const subscriptions = ref([]);
const loading = ref(true);
const processing = ref(false);
const selectedStatus = ref('');
const highlightedSubscriptionId = ref(null);

// Modal de rejet
const showRejectModal = ref(false);
const subscriptionToReject = ref(null);
const rejectionReason = ref('');
const customRejectionReason = ref('');

// Modal de proposition de prix
const showProposePriceModal = ref(false);
const subscriptionToProposePrice = ref(null);
const proposedPrice = ref('');
const adminNotes = ref('');
const clientMessage = ref('');

// Modal chat négociation
const showNegotiationChat = ref(false);
const selectedNegotiation = ref(null);

// Motifs prédéfinis
const predefinedReasons = ref([
  { value: 'terrain_unavailable', label: 'Terrain non disponible pour ces créneaux' },
  { value: 'maintenance', label: 'Terrain en maintenance' },
  { value: 'policy_violation', label: 'Non-conformité aux règles d\'utilisation' },
  { value: 'incomplete_payment', label: 'Informations de paiement incomplètes' },
  { value: 'capacity_exceeded', label: 'Capacité maximale atteinte' },
  { value: 'schedule_conflict', label: 'Conflit d\'horaires avec d\'autres événements' }
]);

// Computed
const filteredSubscriptions = computed(() => {
  if (!selectedStatus.value) return subscriptions.value;
  return subscriptions.value.filter(sub => sub.status === selectedStatus.value);
});

const canReject = computed(() => {
  return rejectionReason.value && (rejectionReason.value !== 'custom' || customRejectionReason.value.trim());
});

const canProposePrice = computed(() => {
  return proposedPrice.value > 0 && clientMessage.value.trim();
});

// Méthodes
onMounted(async () => {
  await fetchSubscriptions();
  // Ouvrir automatiquement la messagerie si demandé
  const openChatId = route.query.openChat;
  if (openChatId) {
    const sub = subscriptions.value.find(s => String(s.id) === String(openChatId));
    if (sub) {
      viewNegotiation(sub);
      router.replace({ query: {} });
    }
  }
  
  // Vérifier si on doit mettre en surbrillance un abonnement
  const highlightId = route.query.highlight;
  if (highlightId) {
    const subscriptionId = parseInt(highlightId);
    
    // Vérifier si l'abonnement existe
    const subscriptionExists = subscriptions.value.some(s => s.id === subscriptionId);
    
    if (subscriptionExists) {
      highlightedSubscriptionId.value = subscriptionId;
      
      // Son de notification
      try {
        const audioContext = new (window.AudioContext || window.webkitAudioContext)();
        const oscillator = audioContext.createOscillator();
        const gainNode = audioContext.createGain();
        
        oscillator.connect(gainNode);
        gainNode.connect(audioContext.destination);
        
        oscillator.frequency.setValueAtTime(900, audioContext.currentTime);
        oscillator.frequency.exponentialRampToValueAtTime(1300, audioContext.currentTime + 0.15);
        
        gainNode.gain.setValueAtTime(0.3, audioContext.currentTime);
        gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.4);
        
        oscillator.start(audioContext.currentTime);
        oscillator.stop(audioContext.currentTime + 0.4);
      } catch (e) {
        console.log('Audio non supporté par ce navigateur');
      }
      
      // Scroll vers l'abonnement en surbrillance
      setTimeout(() => {
        const highlightedElement = document.querySelector('.highlighted-subscription');
        if (highlightedElement) {
          highlightedElement.scrollIntoView({ 
            behavior: 'smooth', 
            block: 'center' 
          });
        }
      }, 100);
      

      
      // Nettoyer l'URL et la surbrillance après 4 secondes
      setTimeout(() => {
        highlightedSubscriptionId.value = null;
        router.replace({ query: {} });
      }, 4000);
    } else {
      // Si l'abonnement n'existe pas, nettoyer l'URL immédiatement
      router.replace({ query: {} });
      toast.warning('Abonnement non trouvé.');
    }
  }
});

async function fetchSubscriptions() {
  loading.value = true;
  try {
    const res = await api.get('/admin/subscriptions');
    subscriptions.value = res.data;
  } catch (error) {
    console.error('Erreur lors du chargement des abonnements:', error);
    toast.error('Erreur lors du chargement des abonnements');
  } finally {
    loading.value = false;
  }
}

async function approveSubscription(subscription) {
  processing.value = true;
  try {
    const res = await api.post(`/admin/subscriptions/${subscription.id}/approve`);
    
    // Mettre à jour l'abonnement dans la liste
    const index = subscriptions.value.findIndex(s => s.id === subscription.id);
    if (index !== -1) {
      subscriptions.value[index] = res.data.subscription;
    }
    
    toast.success('Abonnement approuvé avec succès');
  } catch (error) {
    console.error('Erreur lors de l\'approbation:', error);
    toast.error('Erreur lors de l\'approbation de l\'abonnement');
  } finally {
    processing.value = false;
  }
}

function openRejectModal(subscription) {
  subscriptionToReject.value = subscription;
  rejectionReason.value = '';
  customRejectionReason.value = '';
  showRejectModal.value = true;
}

function closeRejectModal() {
  showRejectModal.value = false;
  subscriptionToReject.value = null;
  rejectionReason.value = '';
  customRejectionReason.value = '';
}

async function confirmReject() {
  if (!canReject.value) return;
  
  processing.value = true;
  try {
    let reason = rejectionReason.value;
    if (reason === 'custom') {
      reason = customRejectionReason.value.trim();
    } else {
      // Trouver le libellé du motif prédéfini
      const predefined = predefinedReasons.value.find(r => r.value === reason);
      reason = predefined ? predefined.label : reason;
    }

    const res = await api.post(`/admin/subscriptions/${subscriptionToReject.value.id}/reject`, {
      rejection_reason: reason
    });
    
    // Mettre à jour l'abonnement dans la liste
    const index = subscriptions.value.findIndex(s => s.id === subscriptionToReject.value.id);
    if (index !== -1) {
      subscriptions.value[index] = res.data.subscription;
    }
    
    toast.success('Abonnement rejeté');
    closeRejectModal();
  } catch (error) {
    console.error('Erreur lors du rejet:', error);
    toast.error('Erreur lors du rejet de l\'abonnement');
  } finally {
    processing.value = false;
  }
}



async function terminateSubscription(subscription) {
  if (!confirm('Êtes-vous sûr de vouloir terminer cet abonnement ?')) return;
  
  processing.value = true;
  try {
    const res = await api.post(`/admin/subscriptions/${subscription.id}/terminate`);
    
    const index = subscriptions.value.findIndex(s => s.id === subscription.id);
    if (index !== -1) {
      subscriptions.value[index] = res.data.subscription;
    }
    
    toast.success('Abonnement terminé');
  } catch (error) {
    console.error('Erreur:', error);
    toast.error('Erreur lors de la terminaison');
  } finally {
    processing.value = false;
  }
}

function viewReservations(subscription) {
  router.push(`/admin/subscriptions/${subscription.id}/reservations`);
}

function viewNegotiation(subscription) {
  selectedNegotiation.value = subscription;
  showNegotiationChat.value = true;
}

// Méthodes pour la proposition de prix
function openProposePriceModal(subscription) {
  subscriptionToProposePrice.value = subscription;
  proposedPrice.value = '';
  adminNotes.value = '';
  clientMessage.value = '';
  showProposePriceModal.value = true;
}

function closeProposePriceModal() {
  showProposePriceModal.value = false;
  subscriptionToProposePrice.value = null;
  proposedPrice.value = '';
  adminNotes.value = '';
  clientMessage.value = '';
}

async function confirmProposePrice() {
  if (!canProposePrice.value) return;
  
  processing.value = true;
  try {
    const res = await api.post(`/subscriptions/${subscriptionToProposePrice.value.id}/propose-price`, {
      proposed_price: parseInt(proposedPrice.value),
      notes: adminNotes.value.trim() || null,
      message: clientMessage.value.trim()
    });
    
    // Mettre à jour l'abonnement dans la liste
    const index = subscriptions.value.findIndex(s => s.id === subscriptionToProposePrice.value.id);
    if (index !== -1) {
      subscriptions.value[index] = res.data.subscription;
    }
    
    toast.success('Prix proposé avec succès ! L\'abonnement est maintenant en négociation.');
    closeProposePriceModal();
  } catch (error) {
    console.error('Erreur lors de la proposition de prix:', error);
    toast.error('Erreur lors de la proposition de prix');
  } finally {
    processing.value = false;
  }
}

// Utilitaires
function getStatusClass(status) {
  const classes = {
    'en attente': 'bg-yellow-500/20 text-yellow-300 border border-yellow-500/30',
    'approuvée': 'bg-green-500/20 text-green-300 border border-green-500/30',
    'rejetée': 'bg-red-500/20 text-red-300 border border-red-500/30',
    'terminée': 'bg-purple-500/20 text-purple-300 border border-purple-500/30',
    'en négociation': 'bg-blue-500/20 text-blue-300 border border-blue-500/30',
    'payée': 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/30',
    'annulée': 'bg-gray-500/20 text-gray-300 border border-gray-500/30'
  };
  return classes[status] || 'bg-gray-500/20 text-gray-300 border border-gray-500/30';
}

function getStatusLabel(status) {
  const labels = {
    'en attente': 'En attente',
    'approuvée': 'Approuvée',
    'rejetée': 'Rejetée',
    'terminée': 'Terminée',
    'en négociation': 'En négociation',
    'payée': 'Payée',
    'annulée': 'Annulée'
  };
  return labels[status] || status;
}

function formatPrice(price) {
  return new Intl.NumberFormat('fr-FR').format(price);
}

function formatDate(date) {
  return new Date(date).toLocaleDateString('fr-FR');
}

function formatSelectedDays(days) {
  const dayNames = ['Dim', 'Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam'];
  return days.map(day => dayNames[day]).join(', ');
}
</script>

<style scoped>
/* Effet de surbrillance pour les abonnements admin */
.highlighted-subscription {
  animation: subscriptionHighlightPulse 4s ease-in-out;
  background: linear-gradient(135deg, rgba(139, 92, 246, 0.2), rgba(99, 102, 241, 0.2)) !important;
  border: 2px solid rgba(139, 92, 246, 0.5) !important;
  box-shadow: 0 0 25px rgba(139, 92, 246, 0.4) !important;
  position: relative;
}

.highlighted-subscription::before {
  content: '🎯';
  position: absolute;
  top: 12px;
  right: 12px;
  font-size: 1.4rem;
  animation: bounce 2s ease-in-out infinite;
}

.highlighted-subscription::after {
  content: '';
  position: absolute;
  top: -2px;
  left: -2px;
  right: -2px;
  bottom: -2px;
  background: linear-gradient(45deg, 
    rgba(139, 92, 246, 0.6), 
    rgba(99, 102, 241, 0.6), 
    rgba(139, 92, 246, 0.6));
  border-radius: 12px;
  z-index: -1;
  animation: borderGlowSub 2s ease-in-out infinite;
}

@keyframes subscriptionHighlightPulse {
  0% {
    background: linear-gradient(135deg, rgba(139, 92, 246, 0.4), rgba(99, 102, 241, 0.4)) !important;
    transform: scale(1.03);
  }
  25% {
    background: linear-gradient(135deg, rgba(139, 92, 246, 0.3), rgba(99, 102, 241, 0.3)) !important;
    transform: scale(1.015);
  }
  50% {
    background: linear-gradient(135deg, rgba(139, 92, 246, 0.2), rgba(99, 102, 241, 0.2)) !important;
    transform: scale(1);
  }
  75% {
    background: linear-gradient(135deg, rgba(139, 92, 246, 0.3), rgba(99, 102, 241, 0.3)) !important;
    transform: scale(1.015);
  }
  100% {
    background: linear-gradient(135deg, rgba(139, 92, 246, 0.2), rgba(99, 102, 241, 0.2)) !important;
    transform: scale(1);
  }
}

@keyframes bounce {
  0%, 20%, 50%, 80%, 100% {
    transform: translateY(0) scale(1);
  }
  40% {
    transform: translateY(-8px) scale(1.1);
  }
  60% {
    transform: translateY(-4px) scale(1.05);
  }
}

@keyframes borderGlowSub {
  0%, 100% {
    opacity: 0.6;
    transform: scale(1);
  }
  50% {
    opacity: 0.9;
    transform: scale(1.02);
  }
}

/* Transitions fluides */
.transition-all {
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}
</style>
