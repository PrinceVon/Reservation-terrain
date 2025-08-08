<template>
  <div class="client-subscriptions-wrapper min-h-screen bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900 relative">
    <!-- Background animé -->
    <div class="absolute inset-0 pointer-events-none">
      <div class="absolute inset-0 bg-gradient-to-r from-orange-500/10 to-red-500/10"></div>
      <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?auto=format&fit=crop&w=1200&q=80')] bg-cover bg-center opacity-10"></div>
      <div class="absolute inset-0 bg-black/20"></div>
    </div>

    <!-- Contenu principal -->
    <div class="relative z-20 py-20 px-4 w-full">
      <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="text-center mb-16 animate-fade-in-up">
          <h1 class="text-5xl md:text-6xl font-black text-white mb-6 drop-shadow-2xl">
            Mes <span class="bg-gradient-to-r from-orange-300 to-red-300 bg-clip-text text-transparent">Abonnements</span>
          </h1>
          <p class="text-xl text-gray-300 max-w-2xl mx-auto leading-relaxed">
            Gérez vos abonnements mensuels et profitez de tarifs avantageux
          </p>
        </div>

        <!-- Contenu principal -->
        <div class="content-wrapper">
          <!-- Loading state -->
          <div v-if="loading" class="text-center py-20">
            <div class="inline-block animate-spin rounded-full h-16 w-16 border-b-2 border-orange-500 mb-4"></div>
            <p class="text-gray-300 text-lg font-medium">Chargement de vos abonnements...</p>
          </div>

          <!-- État vide -->
          <div v-else-if="subscriptions.length === 0" class="text-center py-20">
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-12 border border-white/20 shadow-2xl">
              <div class="text-gray-400 text-8xl mb-6">📅</div>
              <h2 class="text-2xl font-bold text-white mb-4">Aucun abonnement trouvé</h2>
              <p class="text-gray-300 text-lg mb-8">Vous n'avez pas encore d'abonnements. Créez votre premier abonnement mensuel !</p>
              <button 
                @click="showCreateModal = true"
                class="inline-block px-8 py-4 bg-gradient-to-r from-orange-500 to-red-500 text-white rounded-xl font-semibold hover:from-orange-600 hover:to-red-600 transition-all duration-300 transform hover:scale-105"
              >
                Créer un abonnement
              </button>
            </div>
          </div>

          <!-- Liste des abonnements -->
          <div v-else class="animate-fade-in-up">
            <div class="bg-white/10 backdrop-blur-md rounded-2xl border border-white/20 shadow-2xl overflow-hidden">
              <div class="p-6 border-b border-white/20">
                <div class="flex justify-between items-center">
                  <h2 class="text-2xl font-bold text-white">Vos Abonnements</h2>
                  <button 
                    @click="showCreateModal = true"
                    class="px-6 py-3 bg-gradient-to-r from-orange-500 to-red-500 text-white rounded-xl font-semibold hover:from-orange-600 hover:to-red-600 transition-all duration-300"
                  >
                    Nouvel Abonnement
                  </button>
                </div>
              </div>
              
                             <div class="p-6">
                 <div class="space-y-4">
                   <div 
                     v-for="subscription in subscriptions" 
                     :key="subscription.id"
                     class="bg-white/5 backdrop-blur-md rounded-xl p-6 border border-white/10 hover:bg-white/10 transition-all duration-300"
                   >
                     <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                                               <!-- Informations principales -->
                        <div class="flex-1">
                          <div class="flex items-start justify-between mb-4">
                            <div class="flex items-start space-x-4">
                              <!-- Icône du terrain -->
                              <div class="w-12 h-12 bg-gradient-to-br from-orange-500 to-red-500 rounded-xl flex items-center justify-center flex-shrink-0 shadow-lg">
                                <span class="text-white text-lg font-bold">
                                  {{ getTerrainInitial(subscription.terrain?.name) }}
                                </span>
                              </div>
                              
                              <!-- Informations du terrain -->
                              <div>
                                <h3 class="text-xl font-bold text-white mb-1">
                                  {{ subscription.terrain?.name }}
                                </h3>
                                <div class="flex items-center space-x-3 text-sm">
                                  <span class="text-gray-300">
                                    📍 {{ subscription.terrain?.location?.name }}
                                  </span>
                                  <span class="text-orange-400 font-medium">
                                    ⚽ {{ subscription.terrain?.type || 'Football' }}
                                  </span>
                                </div>
                                <!-- Prix par heure -->
                                <div class="mt-2 text-xs text-gray-400">
                                  <span class="bg-white/10 px-2 py-1 rounded-full">
                                    {{ subscription.terrain?.day_price || 0 }} FCFA/jour • {{ subscription.terrain?.night_price || 0 }} FCFA/nuit
                                  </span>
                                </div>
                              </div>
                            </div>
                            
                            <!-- Prix mensuel -->
                            <div class="text-right">
                              <div class="text-2xl font-bold text-orange-400">
                                {{ formatPrice(subscription.price_per_month) }} FCFA
                              </div>
                              <div class="text-sm text-gray-400">/mois</div>
                              <!-- Économie estimée -->
                              <div class="text-xs text-green-400 mt-1">
                                💰 Économie ~{{ calculateSavings(subscription) }} FCFA
                              </div>
                            </div>
                          </div>

                                                   <!-- Détails de l'abonnement -->
                          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-4">
                            <div class="bg-white/5 rounded-lg p-3 border border-white/10">
                              <div class="flex items-center space-x-2 mb-2">
                                <span class="text-orange-400">📅</span>
                                <div class="text-gray-400 text-sm">Jours</div>
                              </div>
                              <div class="text-white font-medium">
                                {{ formatSelectedDays(subscription.selected_days) }}
                              </div>
                            </div>
                            <div class="bg-white/5 rounded-lg p-3 border border-white/10">
                              <div class="flex items-center space-x-2 mb-2">
                                <span class="text-orange-400">🕐</span>
                                <div class="text-gray-400 text-sm">Horaires</div>
                              </div>
                              <div class="text-white font-medium">
                                {{ subscription.start_time }} - {{ subscription.end_time }}
                              </div>
                            </div>
                            <div class="bg-white/5 rounded-lg p-3 border border-white/10">
                              <div class="flex items-center space-x-2 mb-2">
                                <span class="text-orange-400">🎯</span>
                                <div class="text-gray-400 text-sm">Date de début</div>
                              </div>
                              <div class="text-white font-medium">
                                {{ formatDate(subscription.start_date) }}
                              </div>
                            </div>
                            <div class="bg-white/5 rounded-lg p-3 border border-white/10">
                              <div class="flex items-center space-x-2 mb-2">
                                <span class="text-orange-400">📊</span>
                                <div class="text-gray-400 text-sm">Statut</div>
                              </div>
                              <div class="flex items-center">
                                <span 
                                  :class="[
                                    'px-3 py-1 rounded-full text-xs font-semibold',
                                    subscription.status === 'active' ? 'bg-green-500/20 text-green-400 border border-green-500/30' : '',
                                    subscription.status === 'inactive' ? 'bg-gray-500/20 text-gray-400 border border-gray-500/30' : '',
                                    subscription.status === 'cancelled' ? 'bg-red-500/20 text-red-400 border border-red-500/30' : ''
                                  ]"
                                >
                                  {{ getStatusLabel(subscription.status) }}
                                </span>
                              </div>
                            </div>
                          </div>

                                                   <!-- Notes -->
                          <div v-if="subscription.notes" class="mb-4">
                            <div class="bg-gradient-to-r from-orange-500/10 to-red-500/10 rounded-lg p-4 border border-orange-500/20">
                              <div class="flex items-center space-x-2 mb-2">
                                <span class="text-orange-400">📝</span>
                                <div class="text-gray-300 text-sm font-medium">Notes</div>
                              </div>
                              <div class="text-white text-sm leading-relaxed">
                                {{ subscription.notes }}
                              </div>
                            </div>
                          </div>
                       </div>

                       <!-- Actions -->
                       <div class="flex flex-col sm:flex-row gap-2 lg:flex-col">
                         <button
                           @click="editSubscription(subscription)"
                           class="px-4 py-2 bg-blue-500/20 text-blue-400 rounded-lg font-semibold hover:bg-blue-500/30 transition-all duration-300"
                         >
                           Modifier
                         </button>
                         <button
                           v-if="subscription.status === 'active'"
                           @click="toggleSubscriptionStatus(subscription.id, 'inactive')"
                           class="px-4 py-2 bg-yellow-500/20 text-yellow-400 rounded-lg font-semibold hover:bg-yellow-500/30 transition-all duration-300"
                         >
                           Pause
                         </button>
                         <button
                           v-else-if="subscription.status === 'inactive'"
                           @click="toggleSubscriptionStatus(subscription.id, 'active')"
                           class="px-4 py-2 bg-green-500/20 text-green-400 rounded-lg font-semibold hover:bg-green-500/30 transition-all duration-300"
                         >
                           Reprendre
                         </button>
                         <button
                           @click="deleteSubscription(subscription.id)"
                           class="px-4 py-2 bg-red-500/20 text-red-400 rounded-lg font-semibold hover:bg-red-500/30 transition-all duration-300"
                         >
                           Supprimer
                         </button>
                       </div>
                     </div>
                   </div>
                 </div>
               </div>
            </div>
          </div>
                 </div>
       </div>
     </div>

     <!-- Modal de création d'abonnement -->
     <div v-if="showCreateModal" class="fixed inset-0 z-50 flex items-center justify-center p-4">
       <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" @click="closeCreateModal"></div>
       <div class="relative bg-gradient-to-b from-slate-900 via-slate-800 to-slate-900 rounded-2xl border border-white/20 shadow-2xl max-w-2xl w-full max-h-[90vh] flex flex-col">
         <!-- Header -->
         <div class="p-8 pb-4 flex-shrink-0">
           <div class="text-center">
             <div class="w-16 h-16 bg-gradient-to-r from-orange-500 to-red-500 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg">
               <span class="text-3xl">📅</span>
             </div>
             <h2 class="text-2xl font-black text-white mb-2">Nouvel Abonnement</h2>
             <p class="text-gray-300">Créez votre abonnement mensuel</p>
           </div>
         </div>

         <!-- Contenu scrollable -->
         <div class="flex-1 overflow-y-auto px-8 pb-8">
           <div class="space-y-6">
             <!-- Sélection du terrain -->
             <div>
               <label class="block text-white font-semibold mb-3">Terrain</label>
                               <select 
                  v-model="newSubscription.terrain_id"
                  @change="onTerrainChange"
                  class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white focus:bg-white/20 focus:border-orange-500 focus:outline-none transition-all duration-300"
                >
                  <option value="" class="text-gray-300">Sélectionnez un terrain</option>
                  <option v-for="terrain in terrains" :key="terrain.id" :value="terrain.id" class="text-gray-800 bg-white">
                    {{ terrain.name }} - {{ terrain.location?.name }}
                  </option>
                </select>
             </div>

                           <!-- Sélection du mois -->
              <div>
                <label class="block text-white font-semibold mb-3">Mois d'abonnement</label>
                <input
                  v-model="newSubscription.month"
                  type="month"
                  :min="minMonth"
                  @change="calculatePrice"
                  class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white focus:bg-white/20 focus:border-orange-500 focus:outline-none transition-all duration-300"
                />
              </div>

             <!-- Sélection des jours -->
             <div>
               <label class="block text-white font-semibold mb-3">Jours de la semaine</label>
               <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                 <label v-for="(day, index) in weekDays" :key="index" class="flex items-center space-x-3 cursor-pointer">
                   <input
                     type="checkbox"
                     :value="index"
                     v-model="newSubscription.selected_days"
                     @change="calculatePrice"
                     class="w-5 h-5 text-orange-500 bg-white/10 border-white/20 rounded focus:ring-orange-500 focus:ring-2"
                   />
                   <span class="text-white">{{ day }}</span>
                 </label>
               </div>
             </div>

                                                       <!-- Heures -->
               <div class="grid grid-cols-1 gap-4">
                 <div>
                   <label class="block text-white font-semibold mb-3">Heure de début</label>
                   <input
                     v-model="newSubscription.start_time"
                     type="time"
                     @change="calculatePrice"
                     class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white focus:bg-white/20 focus:border-orange-500 focus:outline-none transition-all duration-300"
                   />
                 </div>
                 <div>
                   <label class="block text-white font-semibold mb-3">Durée</label>
                   <div class="flex gap-3 items-center">
                     <select 
                       v-model="newSubscription.duration_hours" 
                       @change="calculatePrice"
                       class="flex-1 px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white focus:bg-white/20 focus:border-orange-500 focus:outline-none transition-all duration-300"
                     >
                       <option value="0" class="text-gray-800 bg-white">0h</option>
                       <option value="1" class="text-gray-800 bg-white">1h</option>
                       <option value="2" class="text-gray-800 bg-white">2h</option>
                       <option value="3" class="text-gray-800 bg-white">3h</option>
                       <option value="4" class="text-gray-800 bg-white">4h</option>
                       <option value="5" class="text-gray-800 bg-white">5h</option>
                       <option value="6" class="text-gray-800 bg-white">6h</option>
                       <option value="7" class="text-gray-800 bg-white">7h</option>
                       <option value="8" class="text-gray-800 bg-white">8h</option>
                       <option value="9" class="text-gray-800 bg-white">9h</option>
                       <option value="10" class="text-gray-800 bg-white">10h</option>
                       <option value="11" class="text-gray-800 bg-white">11h</option>
                       <option value="12" class="text-gray-800 bg-white">12h</option>
                     </select>
                     <span class="text-white font-bold">et</span>
                     <select 
                       v-model="newSubscription.duration_minutes" 
                       @change="calculatePrice"
                       class="flex-1 px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white focus:bg-white/20 focus:border-orange-500 focus:outline-none transition-all duration-300"
                     >
                       <option value="0" class="text-gray-800 bg-white">0min</option>
                       <option value="15" class="text-gray-800 bg-white">15min</option>
                       <option value="30" class="text-gray-800 bg-white">30min</option>
                     </select>
                   </div>
                 </div>
               </div>

                                         <!-- Calcul du prix -->
               <div v-if="priceCalculation" class="bg-white/10 backdrop-blur-md rounded-xl p-6 border border-white/20">
                 <h4 class="font-semibold text-white mb-4">Calcul du prix ({{ priceCalculation.month_name }})</h4>
                 <div class="space-y-3">
                   <!-- Informations de base -->
                   <div class="flex justify-between">
                     <span class="text-gray-300">Période :</span>
                     <span class="text-white font-semibold">{{ priceCalculation.time_type }} ({{ priceCalculation.time_type_price }} FCFA/h)</span>
                   </div>
                   <div class="flex justify-between">
                     <span class="text-gray-300">Durée par séance :</span>
                     <span class="text-white font-semibold">{{ priceCalculation.hours_per_day }}h</span>
                   </div>
                   <div class="flex justify-between">
                     <span class="text-gray-300">Nombre de séances :</span>
                     <span class="text-white font-semibold">{{ priceCalculation.total_occurrences }}</span>
                   </div>
                   
                   <!-- Période d'abonnement -->
                   <div class="bg-white/5 rounded-lg p-3 border border-white/10">
                     <div class="text-gray-300 text-sm mb-2">Période d'abonnement :</div>
                     <div class="text-white text-sm">
                       Du {{ priceCalculation.start_date }} au {{ priceCalculation.end_date }}
                     </div>
                   </div>
                   
                   <!-- Détail par jour -->
                   <div class="mt-4 pt-3 border-t border-white/20">
                     <div class="text-gray-300 text-sm mb-2">Détail par jour :</div>
                     <div class="space-y-1">
                       <div v-for="(dayData, dayIndex) in priceCalculation.breakdown" :key="dayIndex" class="flex justify-between text-xs">
                         <span class="text-gray-400">{{ dayData.name }} :</span>
                         <span class="text-white">{{ dayData.dates.length }} fois</span>
                       </div>
                     </div>
                   </div>
                   
                   <!-- Calcul détaillé -->
                   <div class="bg-gradient-to-r from-orange-500/10 to-red-500/10 rounded-lg p-3 border border-orange-500/20">
                     <div class="text-gray-300 text-sm mb-2">Calcul :</div>
                     <div class="text-white text-sm">
                       {{ priceCalculation.time_type_price }} FCFA/h × {{ priceCalculation.hours_per_day }}h × {{ priceCalculation.total_occurrences }} séances
                     </div>
                   </div>
                   
                   <div class="border-t border-white/20 pt-3">
                     <div class="flex justify-between">
                       <span class="text-orange-400 font-bold text-lg">Prix mensuel :</span>
                       <span class="text-orange-400 font-bold text-lg">{{ formatPrice(priceCalculation.monthly_price) }} FCFA</span>
                     </div>
                   </div>
                 </div>
               </div>

             <!-- Notes -->
             <div>
               <label class="block text-white font-semibold mb-3">Notes (optionnel)</label>
               <textarea
                 v-model="newSubscription.notes"
                 rows="3"
                 class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-gray-400 focus:bg-white/20 focus:border-orange-500 focus:outline-none transition-all duration-300"
                 placeholder="Ajoutez des notes pour votre abonnement..."
               />
             </div>
           </div>
         </div>

         <!-- Footer -->
         <div class="p-8 pt-4 flex-shrink-0">
           <div class="flex gap-4">
             <button
               @click="closeCreateModal"
               class="flex-1 px-6 py-3 bg-white/10 text-gray-300 rounded-xl font-semibold hover:bg-white/20 transition-all duration-300"
             >
               Annuler
             </button>
             <button
               @click="createSubscription"
               :disabled="!canCreateSubscription || isCreating"
               class="flex-1 px-6 py-3 bg-gradient-to-r from-orange-500 to-red-500 text-white rounded-xl font-semibold hover:from-orange-600 hover:to-red-600 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-300"
             >
               {{ isCreating ? 'Création...' : 'Créer l\'abonnement' }}
             </button>
           </div>
         </div>
       </div>
     </div>
   </div>
 </template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import { useUserStore } from '@/store/user';
import { useToast } from 'vue-toastification';
import api from '@/plugins/axios';

const userStore = useUserStore();
const toast = useToast();

const subscriptions = ref([]);
const loading = ref(true);
const showCreateModal = ref(false);
const terrains = ref([]);
const priceCalculation = ref(null);
const isCreating = ref(false);

// Formulaire d'abonnement
const newSubscription = ref({
  terrain_id: '',
  month: '',
  selected_days: [],
  start_time: '',
  duration_hours: 1,
  duration_minutes: 0,
  notes: ''
});

// Jours de la semaine
const weekDays = ['Dimanche', 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'];

// Mois minimal (mois actuel)
const minMonth = computed(() => {
  const today = new Date();
  return today.toISOString().slice(0, 7); // Format YYYY-MM
});

// Vérifier si on peut créer l'abonnement
const canCreateSubscription = computed(() => {
  return newSubscription.value.terrain_id &&
         newSubscription.value.month &&
         newSubscription.value.selected_days.length > 0 &&
         newSubscription.value.start_time &&
         newSubscription.value.duration_hours > 0;
});

onMounted(async () => {
  await Promise.all([
    fetchSubscriptions(),
    fetchTerrains()
  ]);
});

async function fetchSubscriptions() {
  loading.value = true;
  try {
    const res = await api.get('/subscriptions');
    subscriptions.value = res.data;
  } catch (e) {
    subscriptions.value = [];
  } finally {
    loading.value = false;
  }
}

async function fetchTerrains() {
  try {
    const res = await api.get('/terrains');
    terrains.value = res.data;
  } catch (e) {
    terrains.value = [];
  }
}

function onTerrainChange() {
  calculatePrice();
}

async function calculatePrice() {
  if (!canCreateSubscription.value) {
    priceCalculation.value = null;
    return;
  }

  // Calculer l'heure de fin à partir de la durée
  const startTime = new Date(`2000-01-01T${newSubscription.value.start_time}`);
  const durationMs = (newSubscription.value.duration_hours * 60 + newSubscription.value.duration_minutes) * 60 * 1000;
  const endTime = new Date(startTime.getTime() + durationMs);
  const endTimeString = endTime.toTimeString().slice(0, 5);

  // Utiliser la date d'aujourd'hui si elle est dans le mois sélectionné, sinon le 1er du mois
  const today = new Date();
  const [year, month] = newSubscription.value.month.split('-');
  const selectedMonth = new Date(year, month - 1, 1);
  const endOfMonth = new Date(year, month, 0);
  
  let startDate;
  if (today >= selectedMonth && today <= endOfMonth) {
    // Si on est dans le mois sélectionné, commencer à partir d'aujourd'hui
    startDate = today.toISOString().split('T')[0];
  } else {
    // Sinon, commencer le 1er du mois
    startDate = `${year}-${month}-01`;
  }

  try {
    const res = await api.post('/subscriptions/calculate-price', {
      terrain_id: newSubscription.value.terrain_id,
      selected_days: newSubscription.value.selected_days,
      start_time: newSubscription.value.start_time,
      end_time: endTimeString,
      start_date: startDate
    });
    
    priceCalculation.value = res.data;
  } catch (e) {
    console.error('Erreur lors du calcul du prix:', e);
    priceCalculation.value = null;
  }
}

function closeCreateModal() {
  showCreateModal.value = false;
  resetForm();
}

function resetForm() {
  newSubscription.value = {
    terrain_id: '',
    month: '',
    selected_days: [],
    start_time: '',
    duration_hours: 1,
    duration_minutes: 0,
    notes: ''
  };
  priceCalculation.value = null;
}

async function createSubscription() {
  if (!canCreateSubscription.value) return;

  // Calculer l'heure de fin à partir de la durée
  const startTime = new Date(`2000-01-01T${newSubscription.value.start_time}`);
  const durationMs = (newSubscription.value.duration_hours * 60 + newSubscription.value.duration_minutes) * 60 * 1000;
  const endTime = new Date(startTime.getTime() + durationMs);
  const endTimeString = endTime.toTimeString().slice(0, 5);

  // Utiliser la date d'aujourd'hui si elle est dans le mois sélectionné, sinon le 1er du mois
  const today = new Date();
  const [year, month] = newSubscription.value.month.split('-');
  const selectedMonth = new Date(year, month - 1, 1);
  const endOfMonth = new Date(year, month, 0);
  
  let startDate;
  if (today >= selectedMonth && today <= endOfMonth) {
    // Si on est dans le mois sélectionné, commencer à partir d'aujourd'hui
    startDate = today.toISOString().split('T')[0];
  } else {
    // Sinon, commencer le 1er du mois
    startDate = `${year}-${month}-01`;
  }

  const subscriptionData = {
    terrain_id: newSubscription.value.terrain_id,
    selected_days: newSubscription.value.selected_days,
    start_time: newSubscription.value.start_time,
    end_time: endTimeString,
    start_date: startDate,
    notes: newSubscription.value.notes
  };

  isCreating.value = true;
  try {
    const res = await api.post('/subscriptions', subscriptionData);
    subscriptions.value.unshift(res.data);
    toast.success('Abonnement créé avec succès !');
    closeCreateModal();
  } catch (e) {
    if (e.response?.status === 409) {
      toast.error('Conflits détectés avec des réservations existantes');
    } else {
      toast.error('Erreur lors de la création de l\'abonnement');
    }
  } finally {
    isCreating.value = false;
  }
}

// Fonctions utilitaires
function formatSelectedDays(selectedDays) {
  const dayNames = ['Dim', 'Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam'];
  return selectedDays.map(day => dayNames[day]).join(', ');
}

function formatDate(dateString) {
  return new Date(dateString).toLocaleDateString('fr-FR', {
    day: 'numeric',
    month: 'long',
    year: 'numeric'
  });
}

function getStatusLabel(status) {
  const labels = {
    'active': 'Actif',
    'inactive': 'En pause',
    'cancelled': 'Annulé'
  };
  return labels[status] || status;
}

// Nouvelles fonctions pour l'amélioration de l'affichage
function getTerrainInitial(terrainName) {
  if (!terrainName) return 'T';
  return terrainName.charAt(0).toUpperCase();
}

function formatPrice(price) {
  return new Intl.NumberFormat('fr-FR').format(price);
}

function calculateSavings(subscription) {
  if (!subscription.terrain || !subscription.price_per_month) return 0;
  
  // Calculer le prix normal pour le même nombre de séances
  const dayPrice = subscription.terrain.day_price || 0;
  const nightPrice = subscription.terrain.night_price || 0;
  
  // Déterminer si c'est jour ou nuit (simplifié)
  const startHour = parseInt(subscription.start_time.split(':')[0]);
  const isNight = startHour >= 18 || startHour < 6;
  const pricePerSession = isNight ? nightPrice : dayPrice;
  
  // Calculer le prix total sans abonnement
  const totalWithoutSubscription = pricePerSession * subscription.selected_days.length * 4; // 4 semaines
  
  // Calculer l'économie
  const savings = totalWithoutSubscription - subscription.price_per_month;
  
  return Math.max(0, Math.round(savings));
}

// Actions sur les abonnements
function editSubscription(subscription) {
  // TODO: Implémenter la modification
  toast.info('Fonctionnalité de modification à venir');
}

async function toggleSubscriptionStatus(subscriptionId, newStatus) {
  try {
    const res = await api.patch(`/subscriptions/${subscriptionId}`, {
      status: newStatus
    });
    
    // Mettre à jour l'abonnement dans la liste
    const index = subscriptions.value.findIndex(s => s.id === subscriptionId);
    if (index !== -1) {
      subscriptions.value[index] = res.data;
    }
    
    const statusLabel = getStatusLabel(newStatus);
    toast.success(`Abonnement ${statusLabel.toLowerCase()}`);
  } catch (e) {
    toast.error('Erreur lors de la modification du statut');
  }
}

async function deleteSubscription(subscriptionId) {
  if (!confirm('Êtes-vous sûr de vouloir supprimer cet abonnement ?')) {
    return;
  }
  
  try {
    await api.delete(`/subscriptions/${subscriptionId}`);
    
    // Retirer l'abonnement de la liste
    const index = subscriptions.value.findIndex(s => s.id === subscriptionId);
    if (index !== -1) {
      subscriptions.value.splice(index, 1);
    }
    
    toast.success('Abonnement supprimé avec succès');
  } catch (e) {
    toast.error('Erreur lors de la suppression de l\'abonnement');
  }
}
</script>

<style scoped>
/* Animations personnalisées */
@keyframes fadeInUp {
  from {
    opacity: 0;
    transform: translateY(30px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.animate-fade-in-up {
  animation: fadeInUp 0.4s ease-out forwards;
}

/* Glassmorphism */
.backdrop-blur-md {
  backdrop-filter: blur(12px);
  -webkit-backdrop-filter: blur(12px);
}

/* Gradients personnalisés */
.bg-gradient-to-r.from-orange-500.to-red-500 {
  background: linear-gradient(135deg, #f97316 0%, #ef4444 100%);
}

/* Ombres personnalisées */
.shadow-2xl {
  box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
}

/* Transitions optimisées */
.transition-all {
  transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
}

.transition-transform {
  transition: transform 0.2s cubic-bezier(0.4, 0, 0.2, 1);
}

/* Effets de texte */
.bg-clip-text {
  -webkit-background-clip: text;
  background-clip: text;
}

.drop-shadow-2xl {
  filter: drop-shadow(0 25px 25px rgba(0, 0, 0, 0.15));
}

/* Hover effects */
.hover\:scale-105:hover {
  transform: scale(1.05);
}

/* Background effects */
.bg-white\/10 {
  background-color: rgba(255, 255, 255, 0.1);
}

.bg-black\/20 {
  background-color: rgba(0, 0, 0, 0.2);
}

/* Border effects */
.border-white\/10 {
  border-color: rgba(255, 255, 255, 0.1);
}

.border-white\/20 {
  border-color: rgba(255, 255, 255, 0.2);
}

/* Loading spinner */
.animate-spin {
  animation: spin 1s linear infinite;
}

@keyframes spin {
  from {
    transform: rotate(0deg);
  }
  to {
    transform: rotate(360deg);
  }
}

/* Responsive design */
@media (max-width: 768px) {
  .text-5xl {
    font-size: 3rem;
  }
  
  .text-6xl {
    font-size: 3.5rem;
  }
}

/* Z-index management */
.z-20 {
  z-index: 20;
}

/* Wrapper pour les transitions */
.client-subscriptions-wrapper {
  position: relative;
  width: 100%;
  min-height: 100vh;
  overflow-x: hidden;
}

.content-wrapper {
  position: relative;
  width: 100%;
  min-height: 100vh;
}
</style>
