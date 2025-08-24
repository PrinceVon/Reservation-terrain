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
                     :ref="el => setSubscriptionRef(el, subscription.id)"
                     :class="['bg-white/5 backdrop-blur-md rounded-xl p-6 border border-white/10 hover:bg-white/10 transition-all duration-300', highlightedSubscriptionId === subscription.id ? 'highlighted-subscription' : '']"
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
                              <!-- Économie estimée
                              <div class="text-xs text-green-400 mt-1">
                                💰 Économie ~{{ calculateSavings(subscription) }} FCFA
                              </div> -->
                          <div class="mt-3 space-y-2">
                            <div v-if="subscription.status === 'approuvée'">
                              <button @click="openPayModal(subscription)" class="px-4 py-2 bg-gradient-to-r from-purple-500 to-pink-500 text-white rounded-lg font-semibold hover:from-purple-600 hover:to-pink-600 transition-all duration-300">
                                Payer l'abonnement
                              </button>
                            </div>
                            <div v-if="subscription.status === 'payée'">
                              <button @click="openReceipt(subscription)" class="px-4 py-2 bg-gradient-to-r from-blue-500 to-cyan-500 text-white rounded-lg font-semibold hover:from-blue-600 hover:to-cyan-600 transition-all duration-300">
                                Voir le reçu
                              </button>
                            </div>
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
                                    subscription.status === 'en attente' ? 'bg-yellow-500/20 text-yellow-400 border border-yellow-500/30' : '',
                                    subscription.status === 'approuvée' ? 'bg-green-500/20 text-green-400 border border-green-500/30' : '',
                                    subscription.status === 'rejetée' ? 'bg-red-500/20 text-red-400 border border-red-500/30' : '',
                                    subscription.status === 'terminée' ? 'bg-purple-500/20 text-purple-400 border border-purple-500/30' : '',
                                    subscription.status === 'en négociation' ? 'bg-blue-500/20 text-blue-400 border border-blue-500/30' : '',
                                    subscription.status === 'payée' ? 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30' : '',
                                    subscription.status === 'annulée' ? 'bg-gray-500/20 text-gray-400 border border-gray-500/30' : ''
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

                          <!-- Motif de rejet -->
                          <div v-if="subscription.status === 'rejetée' && subscription.rejection_reason" class="mb-4">
                            <div class="bg-red-500/20 border border-red-500/30 rounded-lg p-3">
                              <div class="flex items-start space-x-2">
                                <span class="text-red-400 text-lg">❌</span>
                                <div class="flex-1">
                                  <div class="text-red-300 font-semibold text-sm mb-1">Motif du rejet :</div>
                                  <div class="text-red-200 text-sm leading-relaxed">{{ subscription.rejection_reason }}</div>
                                </div>
                              </div>
                            </div>
                          </div>
                       </div>

                       <!-- Actions -->
                        <div class="flex flex-col sm:flex-row gap-2 lg:flex-col">
                         <!-- Bouton de négociation pour les abonnements en négociation -->
                         <button
                           v-if="subscription.status === 'en négociation'"
                           @click="openNegotiationChat(subscription)"
                           class="px-4 py-2 bg-blue-500/20 text-blue-400 rounded-lg font-semibold hover:bg-blue-500/30 transition-all duration-300"
                         >
                           💬 Négocier
                         </button>
                         
                         <!-- <button
                           @click="editSubscription(subscription)"
                           class="px-4 py-2 bg-blue-500/20 text-blue-400 rounded-lg font-semibold hover:bg-blue-500/30 transition-all duration-300"
                         >
                           Modifier
                         </button> -->
                         
                         <button
                           @click="openDeleteModal(subscription)"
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
                     <span class="text-white font-semibold">{{ formatDuration(priceCalculation.hours_per_day) }}</span>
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

      <!-- Modal de paiement abonnement -->
      <div v-if="showPayModal" class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" @click="closePayModal"></div>
        <div class="relative bg-gradient-to-b from-slate-900 via-slate-800 to-slate-900 rounded-2xl border border-white/20 shadow-2xl max-w-md w-full p-8">
          <div class="text-center mb-6">
            <div class="w-16 h-16 bg-gradient-to-r from-purple-500 to-pink-500 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg">
              <span class="text-3xl">💳</span>
            </div>
            <h2 class="text-2xl font-black text-white mb-2">Paiement de l'abonnement</h2>
            <p class="text-gray-300">Montant: <span class="text-purple-400 font-bold">{{ formatPrice(selectedSubscription?.price_per_month || 0) }} FCFA</span></p>
          </div>
          <div class="space-y-4">
            <div>
              <label class="block text-lg font-bold text-gray-300 mb-3">Numéro de Téléphone (TMoney)</label>
              <input v-model="tmoneyNumber" type="text" placeholder="Entrez votre numéro TMoney" class="w-full px-4 py-3 text-lg border-2 border-purple-400 rounded-xl bg-white/10 text-white placeholder-gray-400 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all duration-300" />
              <p class="text-sm text-gray-400 mt-2">Ce numéro sera enregistré avec le paiement</p>
            </div>
            <div id="subscription-fedapay" class="w-full"></div>
          </div>
          <div class="flex gap-4 pt-6">
            <button @click="closePayModal" class="flex-1 px-6 py-3 bg-white/10 text-gray-300 rounded-xl font-semibold hover:bg-white/20 transition-all duration-300">Annuler</button>
          </div>
        </div>
      </div>

      <!-- Modal reçu abonnement -->
      <div v-if="showReceiptModal" class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" @click="closeReceiptModal"></div>
        <div class="relative bg-gradient-to-b from-slate-900 via-slate-800 to-slate-900 rounded-2xl border border-white/20 shadow-2xl max-w-lg w-full max-h-[90vh] flex flex-col">
          <div class="p-8 pb-4 flex-shrink-0">
            <div class="text-center">
              <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-cyan-500 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg">
                <span class="text-3xl">📄</span>
              </div>
              <h2 class="text-2xl font-black text-white mb-2">Reçu d'abonnement</h2>
              <p class="text-gray-300">Détails de votre inscription</p>
            </div>
          </div>
          <div v-if="receiptSubscription" class="flex-1 overflow-y-auto px-8 pb-8">
            <div class="space-y-6">
              <div class="bg-white/10 backdrop-blur-md rounded-xl p-6 border border-white/20">
                <div class="grid grid-cols-1 gap-4">
                  <div class="flex justify-between"><span class="text-gray-300">Abonnement n° :</span><span class="text-white font-semibold">{{ receiptSubscription.id }}</span></div>
                  <div class="flex justify-between"><span class="text-gray-300">Terrain :</span><span class="text-white font-semibold">{{ receiptSubscription.terrain?.name }}</span></div>
                  <div class="flex justify-between"><span class="text-gray-300">Localité :</span><span class="text-white font-semibold">{{ receiptSubscription.terrain?.location?.name }}</span></div>
                  <div class="flex justify-between"><span class="text-gray-300">Période :</span><span class="text-white font-semibold">{{ formatDate(receiptSubscription.start_date) }} - fin du mois</span></div>
                  <div class="flex justify-between"><span class="text-gray-300">Jours :</span><span class="text-white font-semibold">{{ formatSelectedDays(receiptSubscription.selected_days || []) }}</span></div>
                  <div class="flex justify-between"><span class="text-gray-300">Heures :</span><span class="text-white font-semibold">{{ receiptSubscription.start_time }} - {{ receiptSubscription.end_time }}</span></div>
                  <div class="flex justify-between"><span class="text-gray-300">Montant payé :</span><span class="text-orange-400 font-bold text-lg">{{ formatPrice(receiptSubscription.price_per_month) }} FCFA</span></div>
                  <div class="flex justify-between" v-if="receiptTmoney"><span class="text-gray-300">Numéro TMoney :</span><span class="text-white font-semibold">{{ receiptTmoney }}</span></div>
                  <div class="flex justify-between"><span class="text-gray-300">Statut :</span><span class="px-3 py-1 rounded-full text-sm font-semibold bg-emerald-500/20 text-emerald-400 border border-emerald-500/30">{{ getStatusLabel(receiptSubscription.status) }}</span></div>
                </div>
              </div>
              <div class="flex justify-center">
                <div class="bg-white p-4 rounded-xl">
                  <QrcodeVue :value="receiptQrToken" :size="120" />
                </div>
              </div>
            </div>
          </div>
          <div class="p-8 pt-4 flex-shrink-0">
            <div class="flex gap-4">
              <button @click="downloadSubscriptionReceiptPDF" class="flex-1 px-6 py-3 bg-gradient-to-r from-blue-500 to-cyan-500 text-white rounded-xl font-semibold hover:from-blue-600 hover:to-cyan-600 transition-all duration-300">Télécharger PDF</button>
              <button @click="closeReceiptModal" class="flex-1 px-6 py-3 bg-white/10 text-gray-300 rounded-xl font-semibold hover:bg-white/20 transition-all duration-300">Fermer</button>
            </div>
          </div>
        </div>
      </div>

      <!-- Modal de suppression d'abonnement -->
     <div v-if="showDeleteModal" class="fixed inset-0 z-50 flex items-center justify-center p-4">
       <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" @click="closeDeleteModal"></div>
       <div class="relative bg-gradient-to-b from-slate-900 via-slate-800 to-slate-900 rounded-2xl border border-white/20 shadow-2xl max-w-md w-full animate-fade-in-up">
         <!-- Header -->
         <div class="p-8 pb-4 flex-shrink-0">
           <div class="text-center">
             <div class="w-20 h-20 bg-gradient-to-r from-red-500 to-red-600 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-lg">
               <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
               </svg>
             </div>
             <h2 class="text-2xl font-black text-white mb-3">Supprimer l'abonnement</h2>
             <p class="text-gray-300 leading-relaxed">
               Êtes-vous sûr de vouloir supprimer cet abonnement ? Cette action est irréversible.
             </p>
           </div>
         </div>

         <!-- Contenu -->
         <div class="px-8 pb-4">
           <div v-if="subscriptionToDelete" class="bg-white/5 rounded-xl p-4 border border-white/10">
             <div class="flex items-center justify-between mb-3">
               <span class="text-gray-300 font-medium">Terrain :</span>
               <span class="text-white font-semibold">{{ subscriptionToDelete.terrain?.name }}</span>
             </div>
             <div class="flex items-center justify-between mb-3">
               <span class="text-gray-300 font-medium">Jours :</span>
               <span class="text-white font-semibold">{{ formatSelectedDays(subscriptionToDelete.selected_days) }}</span>
             </div>
             <div class="flex items-center justify-between mb-3">
               <span class="text-gray-300 font-medium">Horaire :</span>
               <span class="text-white font-semibold">{{ subscriptionToDelete.start_time }} - {{ subscriptionToDelete.end_time }}</span>
             </div>
             <div class="flex items-center justify-between mb-3">
               <span class="text-gray-300 font-medium">Prix mensuel :</span>
               <span class="text-white font-semibold">{{ formatPrice(subscriptionToDelete.price_per_month) }} FCFA</span>
             </div>
             
             <!-- Montant restant à payer -->
             <!-- <div v-if="calculateRemainingAmount(subscriptionToDelete) > 0" class="mt-4 p-3 bg-orange-500/10 border border-orange-500/20 rounded-lg">
               <div class="flex items-center justify-between">
                 <span class="text-orange-300 font-medium">Montant restant :</span>
                 <span class="text-orange-400 font-bold text-lg">{{ formatPrice(calculateRemainingAmount(subscriptionToDelete)) }} FCFA</span>
               </div>
               <p class="text-orange-300 text-sm mt-1">
                 Ce montant sera facturé pour les jours restants du mois en cours.
               </p>
             </div> -->
           </div>
         </div>

         <!-- Footer -->
         <div class="p-8 pt-4 flex-shrink-0">
           <div class="flex gap-4">
             <button
               @click="closeDeleteModal"
               :disabled="isDeleting"
               class="flex-1 px-6 py-3 bg-white/10 text-gray-300 rounded-xl font-semibold hover:bg-white/20 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-300"
             >
               Annuler
             </button>
             <button
               @click="deleteSubscription"
               :disabled="isDeleting"
               class="flex-1 px-6 py-3 bg-gradient-to-r from-red-500 to-red-600 text-white rounded-xl font-semibold hover:from-red-600 hover:to-red-700 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-300 flex items-center justify-center gap-2"
             >
               <div v-if="isDeleting" class="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin"></div>
               {{ isDeleting ? 'Suppression...' : 'Supprimer définitivement' }}
             </button>
           </div>
         </div>
       </div>
     </div>

     <!-- Modal de conflits -->
     <div v-if="showConflictModal" class="fixed inset-0 z-50 flex items-center justify-center p-4">
       <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" @click="closeConflictModal"></div>
       <div class="relative bg-gradient-to-b from-slate-900 via-slate-800 to-slate-900 rounded-2xl border border-white/20 shadow-2xl max-w-4xl w-full max-h-[90vh] flex flex-col animate-fade-in-up">
         <!-- Header -->
         <div class="p-8 pb-4 flex-shrink-0">
           <div class="text-center">
             <div class="w-20 h-20 bg-gradient-to-r from-red-500 to-red-600 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-lg">
               <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
               </svg>
             </div>
             <h2 class="text-2xl font-black text-white mb-3">Conflits Détectés</h2>
             <p class="text-gray-300 leading-relaxed">
               Des conflits ont été détectés avec des réservations existantes. Veuillez modifier vos paramètres ou choisir d'autres créneaux.
             </p>
           </div>
         </div>

         <!-- Contenu scrollable -->
         <div class="flex-1 overflow-y-auto px-8 pb-8">
           <div v-if="conflictDetails" class="space-y-6">
             <!-- Résumé des conflits -->
             <div class="bg-red-500/10 border border-red-500/20 rounded-xl p-4">
               <div class="flex items-center space-x-2 mb-2">
                 <span class="text-red-400">⚠️</span>
                 <span class="text-red-300 font-semibold">Résumé des conflits</span>
               </div>
               <div class="text-white text-sm">
                 <p>• {{ conflictDetails.length }} jour(s) avec conflit(s)</p>
                 <p>• {{ conflictDetails.reduce((total, day) => total + day.total_conflicts, 0) }} conflit(s) total</p>
               </div>
             </div>

             <!-- Détail par jour -->
             <div v-for="(dayConflict, dayIndex) in conflictDetails" :key="dayIndex" class="bg-white/5 rounded-xl p-6 border border-white/10">
               <!-- En-tête du jour -->
               <div class="flex items-center justify-between mb-4">
                 <div class="flex items-center space-x-3">
                   <div class="w-10 h-10 bg-gradient-to-r from-orange-500 to-red-500 rounded-lg flex items-center justify-center">
                     <span class="text-white font-bold text-sm">{{ dayConflict.day_name.charAt(0) }}</span>
                   </div>
                   <div>
                     <h3 class="text-lg font-bold text-white">{{ dayConflict.day_name }}</h3>
                     <p class="text-gray-300 text-sm">{{ dayConflict.date }}</p>
                   </div>
                 </div>
                 <div class="text-right">
                   <span class="px-3 py-1 bg-red-500/20 text-red-400 rounded-full text-sm font-semibold">
                     {{ dayConflict.total_conflicts }} conflit(s)
                   </span>
                 </div>
               </div>

               <!-- Liste des conflits -->
               <div class="space-y-3">
                 <div v-for="(conflict, conflictIndex) in dayConflict.conflicts" :key="conflictIndex" class="bg-white/5 rounded-lg p-4 border border-white/10">
                   <div class="flex items-start justify-between mb-3">
                     <div class="flex items-center space-x-2">
                       <span :class="`px-2 py-1 rounded-full text-xs font-semibold border ${getConflictTypeColor(conflict.conflict_type)}`">
                         {{ getConflictTypeLabel(conflict.conflict_type) }}
                       </span>
                       <span class="text-gray-400 text-sm">#{{ conflict.reservation_id }}</span>
                     </div>
                     <div class="text-right">
                       <div class="text-white font-semibold">{{ conflict.start_time }} - {{ conflict.end_time }}</div>
                       <div class="text-gray-400 text-xs">{{ conflict.user_name }}</div>
                     </div>
                   </div>
                   
                   <!-- Raison du conflit -->
                   <div class="bg-white/5 rounded-lg p-3 border border-white/10">
                     <div class="flex items-start space-x-2">
                       <span class="text-orange-400 mt-0.5">💡</span>
                       <div>
                         <div class="text-gray-300 text-sm font-medium mb-1">Raison du conflit :</div>
                         <div class="text-white text-sm leading-relaxed">
                           {{ conflict.conflict_reason }}
                         </div>
                       </div>
                     </div>
                   </div>

                   <!-- Statut de la réservation -->
                   <div class="mt-3 flex items-center justify-between">
                     <span class="text-gray-400 text-sm">Statut :</span>
                     <span :class="`px-2 py-1 rounded-full text-xs font-semibold ${
                       conflict.status === 'approuvée' ? 'bg-green-500/20 text-green-400 border border-green-500/30' :
                       conflict.status === 'en attente' ? 'bg-yellow-500/20 text-yellow-400 border border-yellow-500/30' :
                       conflict.status === 'payée' ? 'bg-blue-500/20 text-blue-400 border border-blue-500/30' :
                       'bg-gray-500/20 text-gray-400 border border-gray-500/30'
                     }`">
                       {{ conflict.status }}
                     </span>
                   </div>
                 </div>
               </div>
             </div>

             <!-- Suggestions -->
             <div class="bg-gradient-to-r from-blue-500/10 to-purple-500/10 rounded-xl p-6 border border-blue-500/20">
               <div class="flex items-center space-x-2 mb-3">
                 <span class="text-blue-400">💡</span>
                 <span class="text-blue-300 font-semibold">Suggestions pour résoudre les conflits</span>
               </div>
               <div class="text-white text-sm space-y-2">
                 <p>• Modifiez les jours sélectionnés pour éviter les conflits</p>
                 <p>• Changez l'heure de début ou la durée de vos séances</p>
                 <p>• Considérez un autre terrain disponible</p>
                 <p>• Contactez l'administrateur pour plus d'options</p>
               </div>
             </div>
           </div>
         </div>

         <!-- Footer -->
         <div class="p-8 pt-4 flex-shrink-0">
           <div class="flex gap-4">
             <button
               @click="closeConflictModal"
               class="flex-1 px-6 py-3 bg-white/10 text-gray-300 rounded-xl font-semibold hover:bg-white/20 transition-all duration-300"
             >
               Fermer
             </button>
             <button
               @click="closeConflictModal"
               class="flex-1 px-6 py-3 bg-gradient-to-r from-blue-500 to-purple-500 text-white rounded-xl font-semibold hover:from-blue-600 hover:to-purple-600 transition-all duration-300"
             >
               Modifier l'abonnement
             </button>
           </div>
         </div>
       </div>
     </div>
   </div>

   <!-- Modal de chat de négociation -->
   <div v-if="showNegotiationChat" class="fixed inset-0 z-50 flex items-center justify-center p-4">
     <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" @click="showNegotiationChat = false"></div>
     <div class="relative bg-gradient-to-b from-slate-900 via-slate-800 to-slate-900 rounded-2xl border border-white/20 shadow-2xl w-full max-w-4xl h-[90vh] flex flex-col">
       <div class="p-6 border-b border-white/10 flex-shrink-0">
         <div class="flex items-center justify-between">
           <div class="flex items-center gap-4">
             <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-emerald-500 rounded-2xl flex items-center justify-center shadow-lg">
               <span class="text-2xl">💬</span>
             </div>
             <div>
               <h2 class="text-2xl font-black text-white">Négociation d'abonnement</h2>
               <p class="text-gray-300">Négociez avec l'administrateur</p>
             </div>
           </div>
           <button
             @click="showNegotiationChat = false"
             class="w-10 h-10 bg-white/10 rounded-xl flex items-center justify-center text-gray-300 hover:text-white hover:bg-white/20 transition-all duration-300"
           >
             <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
               <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
             </svg>
           </button>
         </div>
       </div>
       <div class="flex-1 overflow-hidden">
         <SubscriptionNegotiationChat v-if="selectedNegotiation" :subscription-id="selectedNegotiation.id" class="w-full h-full overflow-y-auto scrollbar-thin scrollbar-thumb-gray-300 scrollbar-track-gray-100" />
       </div>
     </div>
   </div>
 </template>

<script setup>
import { ref, onMounted, computed, nextTick, onUnmounted } from 'vue';
import { useUserStore } from '@/store/user';
import { useToast } from 'vue-toastification';
import { useRoute, useRouter } from 'vue-router';
import api from '@/plugins/axios';
import QrcodeVue from 'qrcode.vue';
import { getFedaPayConfig } from '@/config/fedapay';
import jsPDF from 'jspdf';
import QRCode from 'qrcode';
import logoImg from '@/assets/images/Five_city_logo-modified_2.png';
import SubscriptionNegotiationChat from '@/components/SubscriptionNegotiationChat.vue';
import Echo from '@/plugins/echo.js';

const userStore = useUserStore();
const toast = useToast();
const route = useRoute();
const router = useRouter();

const subscriptions = ref([]);
const loading = ref(true);
const showPayModal = ref(false);
const selectedSubscription = ref(null);
const fedapayWidget = ref(null);
const subscriptionQrTokens = ref({});
const tmoneyNumber = ref('');
const showReceiptModal = ref(false);
const receiptSubscription = ref(null);
const receiptQrToken = ref('');
const receiptTmoney = ref('');
const receiptPaidAt = ref('');
const showCreateModal = ref(false);
const showDeleteModal = ref(false);
const showConflictModal = ref(false);
const subscriptionToDelete = ref(null);
const terrains = ref([]);

// Chat de négociation
const showNegotiationChat = ref(false);
const selectedNegotiation = ref(null);
const priceCalculation = ref(null);
const conflictDetails = ref(null);
const isCreating = ref(false);
const isDeleting = ref(false);

const highlightedSubscriptionId = ref(null);
const subscriptionRefs = ref({});
function setSubscriptionRef(el, id) {
  if (!el) return;
  subscriptionRefs.value[id] = el;
}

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
  const hours = parseInt(newSubscription.value.duration_hours) || 0;
  const minutes = parseInt(newSubscription.value.duration_minutes) || 0;
  const hasDuration = hours > 0 || minutes > 0;
  
  return newSubscription.value.terrain_id &&
         newSubscription.value.month &&
         newSubscription.value.selected_days.length > 0 &&
         newSubscription.value.start_time &&
         hasDuration;
});

onMounted(async () => {
  await Promise.all([
    fetchSubscriptions(),
    fetchTerrains()
  ]);
  // Ouvrir automatiquement une messagerie d'abonnement si demandé
  const openChat = route.query.openChat;
  if (openChat) {
    const sub = subscriptions.value.find(s => String(s.id) === String(openChat));
    if (sub) {
      openNegotiationChat(sub);
      router.replace({ query: {} });
    }
  }

  // Surbrillance via query param
  const highlight = route.query.highlight;
  if (highlight) {
    const id = parseInt(String(highlight));
    const exists = subscriptions.value.some(s => s.id === id);
    if (exists) {
      highlightedSubscriptionId.value = id;
      await nextTick();
      const el = subscriptionRefs.value[id];
      if (el && el.scrollIntoView) {
        el.scrollIntoView({ behavior: 'smooth', block: 'center' });
      }
      setTimeout(() => {
        highlightedSubscriptionId.value = null;
        router.replace({ query: {} });
      }, 4000);
    } else {
      router.replace({ query: {} });
    }
  }

  // Configurer les listeners Echo pour les notifications en temps réel
  setupEchoListeners();
});

onUnmounted(() => {
  // Nettoyer les listeners Echo
  if (window.Echo) {
    // Nettoyer les canaux d'abonnements
    subscriptions.value.forEach(subscription => {
      if (subscription.status === 'en négociation') {
        window.Echo.leaveChannel(`subscription.${subscription.id}`);
      }
    });
  }
});

function setupEchoListeners() {
  if (!window.Echo || !userStore.user) return;

  // Écouter les messages de négociation pour les abonnements de l'utilisateur
  subscriptions.value.forEach(subscription => {
    if (subscription.status === 'en négociation') {
      window.Echo.private(`subscription.${subscription.id}`)
        .listen('NewMessageEvent', (e) => {
          console.log('Nouveau message d\'abonnement reçu:', e);
          // Rafraîchir les abonnements pour mettre à jour l'interface
          fetchSubscriptions();
          
          // Si c'est un message de l'admin (proposition de prix), mettre en surbrillance
          if (e.message.user.role === 'admin' || e.message.user.role === 'superadmin') {
            highlightedSubscriptionId.value = subscription.id;
            setTimeout(() => {
              highlightedSubscriptionId.value = null;
            }, 4000);
          }
        });
    }
  });
}

async function fetchSubscriptions() {
  loading.value = true;
  try {
    const res = await api.get('/subscriptions');
    subscriptions.value = res.data;
    // Charger les jetons QR pour les abonnements payés
    for (const s of subscriptions.value) {
      if (s.status === 'payée') {
        try {
          const tok = await api.get(`/subscriptions/${s.id}/qr-token`);
          subscriptionQrTokens.value[s.id] = tok.data.token;
        } catch {}
      }
    }
    
    // Mettre à jour les listeners Echo après avoir chargé les abonnements
    setupEchoListeners();
  } catch (e) {
    subscriptions.value = [];
  } finally {
    loading.value = false;
  }
}

function openReceipt(subscription) {
  receiptSubscription.value = subscription;
  showReceiptModal.value = true;
  api.get(`/subscriptions/${subscription.id}/qr-token`).then(r => {
    receiptQrToken.value = r.data.token;
  }).catch(() => {
    receiptQrToken.value = '';
  });
  // Charger le tmoney_number depuis une réservation liée payée (si présente)
  api.get('/reservations', { params: { subscription_id: subscription.id } }).then(r => {
    const withTmoney = (r.data || []).find(x => x.tmoney_number);
    receiptTmoney.value = withTmoney ? withTmoney.tmoney_number : '';
    const withPaidAt = (r.data || []).find(x => x.paid_at);
    receiptPaidAt.value = withPaidAt ? new Date(withPaidAt.paid_at).toLocaleString('fr-FR') : '';
  }).catch(() => { receiptTmoney.value = ''; });
}
function closeReceiptModal() {
  showReceiptModal.value = false;
  receiptSubscription.value = null;
  receiptQrToken.value = '';
}

async function downloadSubscriptionReceiptPDF() {
  if (!receiptSubscription.value) return;
  const s = receiptSubscription.value;
  const doc = new jsPDF();
  // Couleurs identiques au reçu réservation
  const primaryColor = [15, 23, 42]; // slate-900
  const accentColor = [249, 115, 22]; // orange-500
  const textColor = [51, 65, 85]; // slate-700
  const lightTextColor = [100, 116, 139]; // slate-500

  // En-tête avec fond et logo
  doc.setFillColor(...primaryColor);
  doc.rect(0, 0, 210, 40, 'F');
  try {
    const res = await fetch(logoImg);
    const blob = await res.blob();
    const dataUrl = await new Promise((resolve) => { const reader = new FileReader(); reader.onload = () => resolve(reader.result); reader.readAsDataURL(blob); });
    doc.addImage(dataUrl, 'PNG', 20, 8, 24, 24);
  } catch {}
  doc.setTextColor(255, 255, 255);
  doc.setFontSize(24); doc.setFont('helvetica', 'bold'); doc.text('FIVE CITY SPORTS', 50, 25);
  doc.setFontSize(12); doc.setFont('helvetica', 'normal'); doc.text('Réservation de terrains de sport', 50, 35);

  // Titre
  doc.setTextColor(...accentColor);
  doc.setFontSize(20); doc.setFont('helvetica', 'bold'); doc.text('REÇU D\'ABONNEMENT', 20, 60);
  doc.setDrawColor(...accentColor); doc.setLineWidth(0.5); doc.line(20, 65, 190, 65);

  // Informations
  let y = 85;
  doc.setTextColor(...textColor); doc.setFontSize(12);
  doc.setFont('helvetica', 'bold'); doc.text('Abonnement n° :', 20, y); doc.setFont('helvetica', 'normal'); doc.text(String(s.id), 80, y); y += 15;
  doc.setFont('helvetica', 'bold'); doc.text('Client :', 20, y); doc.setFont('helvetica', 'normal'); doc.text(userStore.user?.name || '-', 80, y); y += 15;
  doc.setFont('helvetica', 'bold'); doc.text('Email :', 20, y); doc.setFont('helvetica', 'normal'); doc.text(userStore.user?.email || '-', 80, y); y += 20;
  doc.setFont('helvetica', 'bold'); doc.text('Terrain :', 20, y); doc.setFont('helvetica', 'normal'); doc.text(s.terrain?.name || '-', 80, y); y += 15;
  doc.setFont('helvetica', 'bold'); doc.text('Localité :', 20, y); doc.setFont('helvetica', 'normal'); doc.text(s.terrain?.location?.name || '-', 80, y); y += 15;
  doc.setFont('helvetica', 'bold'); doc.text('Période :', 20, y); doc.setFont('helvetica', 'normal'); doc.text(`${formatDate(s.start_date)} - fin du mois`, 80, y); y += 15;
  doc.setFont('helvetica', 'bold'); doc.text('Jours :', 20, y); doc.setFont('helvetica', 'normal'); doc.text(formatSelectedDays(s.selected_days || []), 80, y); y += 15;
  doc.setFont('helvetica', 'bold'); doc.text('Heures :', 20, y); doc.setFont('helvetica', 'normal'); doc.text(`${s.start_time} - ${s.end_time}`, 80, y); y += 15;
  doc.setFont('helvetica', 'bold'); doc.text('Montant payé :', 20, y); doc.setFont('helvetica', 'normal'); doc.text(`${formatPrice(s.price_per_month)} FCFA`, 80, y); y += 15;
  if (receiptPaidAt.value) { doc.setFont('helvetica', 'bold'); doc.text('Payé le :', 20, y); doc.setFont('helvetica', 'normal'); doc.text(receiptPaidAt.value, 80, y); y += 15; }
  if (receiptTmoney.value) { doc.setFont('helvetica', 'bold'); doc.text('Numéro TMoney :', 20, y); doc.setFont('helvetica', 'normal'); doc.text(receiptTmoney.value, 80, y); y += 15; }
  doc.setFont('helvetica', 'bold'); doc.text('Statut :', 20, y); doc.setFont('helvetica', 'normal'); doc.text(getStatusLabel(s.status), 80, y); y += 20;
 

  // QR code (token chiffré)
  try {
    const token = receiptQrToken.value || '';
    const qrDataUrl = await QRCode.toDataURL(token || '');
    doc.addImage(qrDataUrl, 'PNG', 140, 85, 45, 45);
    doc.setTextColor(...lightTextColor); doc.setFontSize(10); doc.setFont('helvetica', 'normal'); doc.text('Code QR pour vérification', 140, 135);
  } catch {}

  // Pied de page identique au reçu réservation
  doc.setFillColor(...primaryColor);
  doc.rect(0, 270, 210, 30, 'F');
  doc.setTextColor(255, 255, 255); doc.setFontSize(10); doc.setFont('helvetica', 'normal');
  doc.text('FIVE CITY SPORTS - Réservation de terrains de sport', 20, 280);
  doc.text('Merci de votre confiance !', 20, 290);
  doc.setDrawColor(...accentColor); doc.setLineWidth(0.3); doc.line(20, 285, 190, 285);
  doc.setTextColor(...lightTextColor); doc.setFontSize(8);
  doc.text('Ce document est généré automatiquement et fait foi de paiement.', 20, 300);
  doc.text(`Document généré le ${new Date().toLocaleString('fr-FR')}`, 20, 305);

  doc.save(`recu_abonnement_${s.id}_${new Date().toISOString().split('T')[0]}.pdf`);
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
  // Convertir en nombres pour s'assurer du bon calcul
  const hours = parseInt(newSubscription.value.duration_hours) || 0;
  const minutes = parseInt(newSubscription.value.duration_minutes) || 0;
  
  // Vérifier que la durée totale n'est pas 0
  if (hours === 0 && minutes === 0) {
    priceCalculation.value = null;
    return;
  }
  
  const durationMs = (hours * 60 + minutes) * 60 * 1000;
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

function openPayModal(subscription) {
  selectedSubscription.value = subscription;
  showPayModal.value = true;
  nextTick(() => initSubscriptionPayment());
}

function closePayModal() {
  showPayModal.value = false;
  selectedSubscription.value = null;
  fedapayWidget.value = null;
}

function initSubscriptionPayment() {
  if (!window.FedaPay) {
    const script = document.createElement('script');
    script.src = 'https://cdn.fedapay.com/checkout.js?v=1.1.7';
    script.onload = () => createSubscriptionWidget();
    document.head.appendChild(script);
  } else {
    createSubscriptionWidget();
  }
}

function createSubscriptionWidget() {
  if (!selectedSubscription.value || !window.FedaPay) return;
  const container = document.getElementById('subscription-fedapay');
  if (!container) return;
  container.innerHTML = '';
  const button = document.createElement('button');
  button.id = 'subscription-fedapay-button';
  button.className = 'w-full px-6 py-4 bg-gradient-to-r from-purple-500 to-pink-500 text-white rounded-xl font-semibold hover:from-purple-600 hover:to-pink-600 transition-all duration-300';
  button.textContent = `Payer ${formatPrice(selectedSubscription.value.price_per_month)} FCFA`;
  container.appendChild(button);
  const cfg = getFedaPayConfig();
  
  const config = { 
    public_key: cfg.public_key, 
    environment: cfg.environment, 
    transaction: { 
      amount: Math.round(selectedSubscription.value.price_per_month), // Prix en entier (sans .00)
      description: `Abonnement ${selectedSubscription.value.terrain?.name || ''}`, 
      currency: 'XOF' 
    }, 
    customer: {
      email: userStore.user?.email || '',
      firstname: userStore.user?.name?.split(' ')[0] || '',
      lastname: userStore.user?.name?.split(' ').slice(1).join(' ') || ''
    },
    onComplete: handleSubscriptionPaymentComplete 
  };
  

  
  try {
    fedapayWidget.value = window.FedaPay.init('#subscription-fedapay-button', config);
    console.log('✅ Widget FedaPay initialisé avec succès pour l\'abonnement');
  } catch (e) {
    console.error('❌ Erreur initialisation FedaPay:', e);
    toast.error('Erreur initialisation paiement');
  }
}

async function handleSubscriptionPaymentComplete(reason) {
  if (!(reason && reason.reason === 'CHECKOUT COMPLETE' && reason.transaction)) {
    toast.error('Paiement annulé ou échoué');
    closePayModal();
    return;
  }
  
  try {
    const transactionId = String(reason.transaction.id || `fedapay_${Date.now()}`);
    const amount = reason.transaction.amount || selectedSubscription.value.price_per_month;
    
    console.log('🔍 Données FedaPay Abonnement:');
    console.log('   • ID Transaction:', transactionId);
    console.log('   • Montant:', amount);
    console.log('   • Prix attendu (FCFA):', selectedSubscription.value.price_per_month);
    
    await api.post(`/subscriptions/${selectedSubscription.value.id}/pay-fedapay`, { 
      transaction_id: transactionId, 
      amount: amount, // Montant direct de FedaPay
      status: 'payée', 
      tmoney_number: tmoneyNumber.value || null 
    });
    

    toast.success('Abonnement payé avec succès');
    closePayModal();
    await fetchSubscriptions();
  } catch (e) {
    console.error('❌ Erreur backend:', e.response?.data || e.message);
    toast.error(e.response?.data?.message || 'Erreur paiement abonnement');
  }
}

async function createSubscription() {
  if (!canCreateSubscription.value) return;

  // Calculer l'heure de fin à partir de la durée
  const startTime = new Date(`2000-01-01T${newSubscription.value.start_time}`);
  // Convertir en nombres pour s'assurer du bon calcul
  const hours = parseInt(newSubscription.value.duration_hours) || 0;
  const minutes = parseInt(newSubscription.value.duration_minutes) || 0;
  
  // Vérifier que la durée totale n'est pas 0
  if (hours === 0 && minutes === 0) {
    toast.error('La durée doit être supérieure à 0');
    return;
  }
  
  const durationMs = (hours * 60 + minutes) * 60 * 1000;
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
      conflictDetails.value = e.response.data.conflicts;
      showConflictModal.value = true;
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

function formatDuration(hours) {
  if (!hours) return '0h';
  
  const wholeHours = Math.floor(hours);
  const minutes = Math.round((hours - wholeHours) * 60);
  
  if (wholeHours === 0) {
    return `${minutes}min`;
  } else if (minutes === 0) {
    return `${wholeHours}h`;
  } else {
    return `${wholeHours}h ${minutes}min`;
  }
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

function openDeleteModal(subscription) {
  subscriptionToDelete.value = subscription;
  showDeleteModal.value = true;
}

// Chat de négociation
function openNegotiationChat(subscription) {
  selectedNegotiation.value = subscription;
  showNegotiationChat.value = true;
}

function closeDeleteModal() {
  showDeleteModal.value = false;
  subscriptionToDelete.value = null;
}

function closeConflictModal() {
  showConflictModal.value = false;
  conflictDetails.value = null;
}

function getConflictTypeLabel(conflictType) {
  const labels = {
    'complete_overlap': 'Conflit complet',
    'start_overlap': 'Conflit de début',
    'end_overlap': 'Conflit de fin',
    'encapsulation': 'Conflit d\'encapsulation',
    'unknown': 'Conflit inconnu'
  };
  return labels[conflictType] || conflictType;
}

function getConflictTypeColor(conflictType) {
  const colors = {
    'complete_overlap': 'bg-red-500/20 text-red-400 border-red-500/30',
    'start_overlap': 'bg-orange-500/20 text-orange-400 border-orange-500/30',
    'end_overlap': 'bg-yellow-500/20 text-yellow-400 border-yellow-500/30',
    'encapsulation': 'bg-purple-500/20 text-purple-400 border-purple-500/30',
    'unknown': 'bg-gray-500/20 text-gray-400 border-gray-500/30'
  };
  return colors[conflictType] || colors.unknown;
}

async function deleteSubscription() {
  if (!subscriptionToDelete.value) return;
  
  isDeleting.value = true;
  try {
    await api.delete(`/subscriptions/${subscriptionToDelete.value.id}`);
    
    // Retirer l'abonnement de la liste
    const index = subscriptions.value.findIndex(s => s.id === subscriptionToDelete.value.id);
    if (index !== -1) {
      subscriptions.value.splice(index, 1);
    }
    
    toast.success('Abonnement supprimé avec succès');
    closeDeleteModal();
  } catch (e) {
    toast.error('Erreur lors de la suppression de l\'abonnement');
  } finally {
    isDeleting.value = false;
  }
}

// Calculer le montant restant à payer pour l'abonnement
function calculateRemainingAmount(subscription) {
  if (!subscription || !subscription.price_per_month) return 0;
  
  const today = new Date();
  const startDate = new Date(subscription.start_date);
  const endOfMonth = new Date(startDate.getFullYear(), startDate.getMonth() + 1, 0);
  
  // Si l'abonnement a commencé ce mois-ci
  if (startDate.getMonth() === today.getMonth() && startDate.getFullYear() === today.getFullYear()) {
    // Calculer le nombre de jours restants dans le mois
    const daysInMonth = endOfMonth.getDate();
    const daysRemaining = daysInMonth - today.getDate() + 1;
    const totalDaysInMonth = endOfMonth.getDate();
    
    // Calculer le montant proportionnel
    const remainingAmount = (subscription.price_per_month / totalDaysInMonth) * daysRemaining;
    return Math.max(0, Math.round(remainingAmount));
  }
  
  return 0; // Pas de montant restant si l'abonnement n'a pas commencé ce mois-ci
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

/* Ajout: effet de surbrillance pour un abonnement */
.highlighted-subscription {
  animation: subPulse 4s ease-in-out;
  background: linear-gradient(135deg, rgba(234, 88, 12, 0.15), rgba(239, 68, 68, 0.15)) !important;
  border-color: rgba(234, 88, 12, 0.6) !important;
  box-shadow: 0 0 20px rgba(234, 88, 12, 0.3) !important;
  position: relative;
}

.highlighted-subscription::before {
  content: '🎯';
  position: absolute;
  top: 10px; right: 10px;
  font-size: 1.2rem;
}

@keyframes subPulse {
  0% { transform: scale(1); }
  50% { transform: scale(1.01); }
  100% { transform: scale(1); }
}
</style>
