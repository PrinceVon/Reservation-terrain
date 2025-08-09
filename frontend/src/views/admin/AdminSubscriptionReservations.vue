<template>
  <div class="w-full p-6">
    <!-- Header avec navigation -->
    <div class="mb-8">
      <div class="flex items-center gap-4 mb-4">
        <button 
          @click="$router.go(-1)"
          class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg font-semibold transition-colors duration-200"
        >
          ← Retour
        </button>
        <h1 class="text-3xl font-bold text-gray-900">Réservations de l'Abonnement</h1>
      </div>
      
      <!-- Informations de l'abonnement -->
      <div v-if="subscription" class="bg-white rounded-xl shadow-lg p-6 border border-gray-200">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
          <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Client</h3>
            <p class="text-gray-700">{{ subscription.user?.name || 'N/A' }}</p>
            <p class="text-sm text-gray-500">{{ subscription.user?.email || 'N/A' }}</p>
          </div>
          
          <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Terrain</h3>
            <p class="text-gray-700">{{ subscription.terrain?.name || 'N/A' }}</p>
            <p class="text-sm text-gray-500">{{ subscription.terrain?.location?.name || 'N/A' }}</p>
          </div>
          
          <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Statut</h3>
            <span :class="getStatusClass(subscription.status)" class="px-3 py-1 rounded-full text-sm font-semibold">
              {{ getStatusLabel(subscription.status) }}
            </span>
          </div>
          
          <div>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Prix</h3>
            <p class="text-2xl font-bold text-green-600">{{ formatPrice(subscription.price) }} FCFA</p>
            <p class="text-sm text-gray-500">{{ subscription.sessions_count }} séances</p>
          </div>
        </div>
        
        <!-- Détails de l'abonnement -->
        <div class="mt-6 pt-6 border-t border-gray-200">
          <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
              <h4 class="font-semibold text-gray-900 mb-1">Date de début</h4>
              <p class="text-gray-700">{{ formatDate(subscription.start_date) }}</p>
            </div>
            <div>
              <h4 class="font-semibold text-gray-900 mb-1">Date de fin</h4>
              <p class="text-gray-700">{{ formatDate(subscription.end_date) }}</p>
            </div>
            <div>
              <h4 class="font-semibold text-gray-900 mb-1">Durée par séance</h4>
              <p class="text-gray-700">{{ formatDuration(subscription.duration_hours, subscription.duration_minutes) }}</p>
            </div>
          </div>
          
          <!-- Raison de rejet si applicable -->
          <div v-if="subscription.status === 'rejetée' && subscription.rejection_reason" class="mt-4 p-4 bg-red-50 border border-red-200 rounded-lg">
            <h4 class="font-semibold text-red-900 mb-1">Motif du rejet</h4>
            <p class="text-red-700">{{ subscription.rejection_reason }}</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Filtres et statistiques -->
    <div class="mb-6">
      <div class="flex flex-wrap items-center justify-between gap-4">
        <!-- Filtres -->
        <div class="flex flex-wrap items-center gap-4">
          <select 
            v-model="statusFilter" 
            class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
          >
            <option value="">Tous les statuts</option>
            <option value="en attente">En attente</option>
            <option value="approuvée">Approuvée</option>
            <option value="rejetée">Rejetée</option>
            <option value="terminée">Terminée</option>
            <option value="en négociation">En négociation</option>
            <option value="payée">Payée</option>
            <option value="annulée">Annulée</option>
          </select>
          
          <select 
            v-model="dateFilter" 
            class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
          >
            <option value="">Toutes les dates</option>
            <option value="past">Passées</option>
            <option value="today">Aujourd'hui</option>
            <option value="future">À venir</option>
          </select>
        </div>
        
        <!-- Statistiques -->
        <div class="flex items-center gap-6 text-sm">
          <div class="text-center">
            <div class="text-2xl font-bold text-blue-600">{{ totalReservations }}</div>
            <div class="text-gray-600">Total</div>
          </div>
          <div class="text-center">
            <div class="text-2xl font-bold text-green-600">{{ completedReservations }}</div>
            <div class="text-gray-600">Terminées</div>
          </div>
          <div class="text-center">
            <div class="text-2xl font-bold text-yellow-600">{{ pendingReservations }}</div>
            <div class="text-gray-600">En attente</div>
          </div>
        </div>
      </div>
    </div>

    <!-- Liste des réservations -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Date</th>
              <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Heure</th>
              <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Prix</th>
              <th class="px-6 py-4 text-center text-sm font-semibold text-gray-900">Statut</th>
              <th class="px-6 py-4 text-center text-sm font-semibold text-gray-900">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">
            <tr 
              v-for="reservation in filteredReservations" 
              :key="reservation.id"
              class="hover:bg-gray-50 transition-colors duration-200"
            >
              <td class="px-6 py-4 text-sm text-gray-900">
                {{ formatDate(reservation.date) }}
              </td>
              <td class="px-6 py-4 text-sm text-gray-900">
                {{ formatTime(reservation.start_time) }} - {{ formatTime(reservation.end_time) }}
              </td>
              <td class="px-6 py-4 text-sm font-semibold text-green-600">
                {{ formatPrice(reservation.price) }} FCFA
              </td>
              <td class="px-6 py-4 text-center">
                <span :class="getStatusClass(reservation.status)" class="px-3 py-1 rounded-full text-xs font-semibold">
                  {{ getStatusLabel(reservation.status) }}
                </span>
              </td>
              <td class="px-6 py-4 text-center">
                <div class="flex items-center justify-center gap-2">
                  <!-- Voir les détails -->
                  <button 
                    @click="viewReservationDetails(reservation)"
                    class="px-3 py-1 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-semibold transition-colors duration-200"
                  >
                    Détails
                  </button>
                  
                  <!-- Actions selon le statut -->
                  <template v-if="reservation.status === 'en attente'">
                    <button 
                      @click="approveReservation(reservation)"
                      :disabled="processing"
                      class="px-3 py-1 bg-green-600 hover:bg-green-700 text-white rounded-lg text-xs font-semibold transition-colors duration-200 disabled:opacity-50"
                    >
                      Approuver
                    </button>
                    <button 
                      @click="openRejectModal(reservation)"
                      :disabled="processing"
                      class="px-3 py-1 bg-red-600 hover:bg-red-700 text-white rounded-lg text-xs font-semibold transition-colors duration-200 disabled:opacity-50"
                    >
                      Rejeter
                    </button>
                  </template>
                  
                  <template v-else-if="reservation.status === 'approuvée'">
                    <button 
                      @click="markCompleted(reservation)"
                      :disabled="processing"
                      class="px-3 py-1 bg-purple-600 hover:bg-purple-700 text-white rounded-lg text-xs font-semibold transition-colors duration-200 disabled:opacity-50"
                    >
                      Terminer
                    </button>
                  </template>
                  
                  <template v-else-if="reservation.status === 'payée'">
                    <button 
                      @click="markCompleted(reservation)"
                      :disabled="processing"
                      class="px-3 py-1 bg-purple-600 hover:bg-purple-700 text-white rounded-lg text-xs font-semibold transition-colors duration-200 disabled:opacity-50"
                    >
                      Terminer
                    </button>
                  </template>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
      
      <!-- État vide -->
      <div v-if="filteredReservations.length === 0" class="text-center py-12">
        <div class="text-gray-400 text-lg">Aucune réservation trouvée</div>
      </div>
    </div>
  </div>

  <!-- Modal de rejet -->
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
          :disabled="!rejectionReason || (rejectionReason === 'custom' && !customRejectionReason.trim()) || processing"
          class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg font-semibold transition-colors duration-200 disabled:opacity-50"
        >
          <span v-if="processing">Traitement...</span>
          <span v-else>Rejeter</span>
        </button>
      </div>
    </div>
  </div>

  <!-- Modal de détails de réservation -->
  <div v-if="showDetailsModal" class="fixed inset-0 bg-transparent backdrop-blur-sm flex items-center justify-center p-4 z-50" @click.self="showDetailsModal = false">
    <div class="bg-white rounded-2xl p-8 max-w-2xl w-full border border-gray-200">
      <div class="flex items-center justify-between mb-6">
        <h3 class="text-xl font-bold text-gray-900">Détails de la Réservation</h3>
        <button @click="closeDetailsModal" class="text-gray-400 hover:text-gray-600">
          <span class="text-2xl">×</span>
        </button>
      </div>

      <div v-if="selectedReservation" class="space-y-6">
        <!-- Informations de base -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div>
            <h4 class="font-semibold text-gray-900 mb-2">Terrain</h4>
            <p class="text-gray-700">{{ selectedReservation.terrain?.name }}</p>
            <p class="text-sm text-gray-500">{{ selectedReservation.terrain?.location?.name }}</p>
          </div>
          
          <div>
            <h4 class="font-semibold text-gray-900 mb-2">Client</h4>
            <p class="text-gray-700">{{ selectedReservation.user?.name }}</p>
            <p class="text-sm text-gray-500">{{ selectedReservation.user?.email }}</p>
          </div>
          
          <div>
            <h4 class="font-semibold text-gray-900 mb-2">Date et Heure</h4>
            <p class="text-gray-700">{{ formatDate(selectedReservation.date) }}</p>
            <p class="text-gray-700">{{ formatTime(selectedReservation.start_time) }} - {{ formatTime(selectedReservation.end_time) }}</p>
          </div>
          
          <div>
            <h4 class="font-semibold text-gray-900 mb-2">Prix</h4>
            <p class="text-2xl font-bold text-green-600">{{ formatPrice(selectedReservation.price) }} FCFA</p>
          </div>
        </div>

        <!-- Statut -->
        <div>
          <h4 class="font-semibold text-gray-900 mb-2">Statut</h4>
          <span :class="getStatusClass(selectedReservation.status)" class="px-3 py-1 rounded-full text-sm font-semibold">
            {{ getStatusLabel(selectedReservation.status) }}
          </span>
        </div>

        <!-- Raison de rejet si applicable -->
        <div v-if="selectedReservation.status === 'rejetée' && selectedReservation.rejection_reason" class="p-4 bg-red-50 border border-red-200 rounded-lg">
          <h4 class="font-semibold text-red-900 mb-2">Motif du rejet</h4>
          <p class="text-red-700">{{ selectedReservation.rejection_reason }}</p>
        </div>

        <!-- Informations de paiement si applicable -->
        <div v-if="selectedReservation.status === 'payée'" class="p-4 bg-green-50 border border-green-200 rounded-lg">
          <h4 class="font-semibold text-green-900 mb-2">Informations de paiement</h4>
          <p class="text-green-700">Paiement effectué le {{ formatDate(selectedReservation.paid_at) }}</p>
          <p class="text-green-700">Méthode: {{ selectedReservation.payment_method || 'N/A' }}</p>
        </div>

        <!-- Date de création -->
        <div class="text-sm text-gray-500">
          Réservation créée le {{ formatDate(selectedReservation.created_at) }}
        </div>
      </div>

      <div class="flex justify-end mt-6">
        <button
          @click="closeDetailsModal"
          class="px-6 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg font-semibold transition-colors duration-200"
        >
          Fermer
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { useUserStore } from '@/store/user';
import { useToast } from 'vue-toastification';
import api from '@/plugins/axios';

const route = useRoute();
const router = useRouter();
const userStore = useUserStore();
const toast = useToast();

// Données réactives
const subscription = ref(null);
const reservations = ref([]);
const loading = ref(true);
const processing = ref(false);

// Filtres
const statusFilter = ref('');
const dateFilter = ref('');

// Modal de rejet
const showRejectModal = ref(false);
const selectedReservationForRejection = ref(null);
const rejectionReason = ref('');
const customRejectionReason = ref('');
const predefinedReasons = [
  { value: 'terrain_indisponible', label: 'Terrain indisponible à cette date/heure' },
  { value: 'maintenance', label: 'Maintenance prévue' },
  { value: 'evenement', label: 'Événement spécial' },
  { value: 'horaires', label: 'Horaire non autorisé' },
  { value: 'capacite', label: 'Capacité dépassée' }
];

// Modal de détails
const showDetailsModal = ref(false);
const selectedReservation = ref(null);

// Computed properties
const filteredReservations = computed(() => {
  let filtered = reservations.value;

  // Filtre par statut
  if (statusFilter.value) {
    filtered = filtered.filter(r => r.status === statusFilter.value);
  }

  // Filtre par date
  if (dateFilter.value) {
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    
    filtered = filtered.filter(r => {
      const reservationDate = new Date(r.date);
      reservationDate.setHours(0, 0, 0, 0);
      
      switch (dateFilter.value) {
        case 'past':
          return reservationDate < today;
        case 'today':
          return reservationDate.getTime() === today.getTime();
        case 'future':
          return reservationDate > today;
        default:
          return true;
      }
    });
  }

  return filtered.sort((a, b) => new Date(a.date) - new Date(b.date));
});

const totalReservations = computed(() => reservations.value.length);
const completedReservations = computed(() => reservations.value.filter(r => r.status === 'terminée').length);
const pendingReservations = computed(() => reservations.value.filter(r => r.status === 'en attente').length);

// Méthodes
async function fetchSubscription() {
  try {
    const subscriptionId = route.params.subscriptionId;
    const response = await api.get(`/admin/subscriptions/${subscriptionId}`);
    subscription.value = response.data.subscription;
  } catch (error) {
    console.error('Erreur lors du chargement de l\'abonnement:', error);
    toast.error('Erreur lors du chargement de l\'abonnement');
  }
}

async function fetchReservations() {
  try {
    const subscriptionId = route.params.subscriptionId;
    const response = await api.get(`/admin/subscriptions/${subscriptionId}/reservations`);
    reservations.value = response.data;
  } catch (error) {
    console.error('Erreur lors du chargement des réservations:', error);
    toast.error('Erreur lors du chargement des réservations');
  } finally {
    loading.value = false;
  }
}

async function approveReservation(reservation) {
  processing.value = true;
  try {
    await api.post(`/reservations/${reservation.id}/approve`);
    await fetchReservations();
    toast.success('Réservation approuvée avec succès !');
  } catch (error) {
    console.error('Erreur lors de l\'approbation:', error);
    toast.error('Erreur lors de l\'approbation de la réservation');
  } finally {
    processing.value = false;
  }
}

function openRejectModal(reservation) {
  selectedReservationForRejection.value = reservation;
  showRejectModal.value = true;
}

function closeRejectModal() {
  showRejectModal.value = false;
  selectedReservationForRejection.value = null;
  rejectionReason.value = '';
  customRejectionReason.value = '';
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
    const reason = predefinedReasons.find(r => r.value === rejectionReason.value);
    finalReason = reason ? reason.label : rejectionReason.value;
  }

  processing.value = true;
  try {
    await api.post(`/reservations/${selectedReservationForRejection.value.id}/reject`, {
      rejection_reason: finalReason
    });
    await fetchReservations();
    toast.success('Réservation rejetée avec succès !');
    closeRejectModal();
  } catch (error) {
    console.error('Erreur:', error);
    if (error.response?.data?.errors) {
      toast.error(Object.values(error.response.data.errors).flat().join(', '));
    } else {
      toast.error('Erreur lors du rejet de la réservation');
    }
  } finally {
    processing.value = false;
  }
}

async function markCompleted(reservation) {
  processing.value = true;
  try {
    await api.post(`/reservations/${reservation.id}/mark-completed`);
    await fetchReservations();
    toast.success('Réservation marquée comme terminée !');
  } catch (error) {
    console.error('Erreur lors de la terminaison:', error);
    toast.error('Erreur lors de la terminaison de la réservation');
  } finally {
    processing.value = false;
  }
}

function viewReservationDetails(reservation) {
  selectedReservation.value = reservation;
  showDetailsModal.value = true;
}

function closeDetailsModal() {
  showDetailsModal.value = false;
  selectedReservation.value = null;
}

// Utilitaires
function getStatusClass(status) {
  const classes = {
    'en attente': 'bg-yellow-500/20 text-yellow-700 border border-yellow-500/30',
    'approuvée': 'bg-green-500/20 text-green-700 border border-green-500/30',
    'rejetée': 'bg-red-500/20 text-red-700 border border-red-500/30',
    'terminée': 'bg-purple-500/20 text-purple-700 border border-purple-500/30',
    'en négociation': 'bg-blue-500/20 text-blue-700 border border-blue-500/30',
    'payée': 'bg-emerald-500/20 text-emerald-700 border border-emerald-500/30',
    'annulée': 'bg-gray-500/20 text-gray-700 border border-gray-500/30'
  };
  return classes[status] || 'bg-gray-500/20 text-gray-700 border border-gray-500/30';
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

function formatDate(dateString) {
  if (!dateString) return 'N/A';
  const date = new Date(dateString);
  return date.toLocaleDateString('fr-FR');
}

function formatTime(timeString) {
  if (!timeString) return 'N/A';
  return timeString;
}

function formatDuration(hours, minutes) {
  if (!hours && !minutes) return 'N/A';
  
  let duration = '';
  if (hours > 0) {
    duration += `${hours}h`;
  }
  if (minutes > 0) {
    if (duration) duration += ' ';
    duration += `${minutes}min`;
  }
  return duration || 'N/A';
}

// Lifecycle
onMounted(async () => {
  await Promise.all([fetchSubscription(), fetchReservations()]);
});
</script>
