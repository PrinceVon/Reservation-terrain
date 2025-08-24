<template>
  <div class="client-reservations-wrapper min-h-screen bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900 relative">
    <!-- Background animé -->
    <div class="absolute inset-0 pointer-events-none">
      <div class="absolute inset-0 bg-gradient-to-r from-orange-500/10 to-red-500/10"></div>
      <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?auto=format&fit=crop&w=1200&q=80')] bg-cover bg-center opacity-10"></div>
      <div class="absolute inset-0 bg-black/20"></div>
    </div>

    <!-- Contenu principal -->
    <div class="relative z-20 py-20 px-4 w-full">
      <div class="max-w-7xl mx-auto">
        <!-- Header spectaculaire -->
        <div class="text-center mb-16 animate-fade-in-up">
          <h1 class="text-5xl md:text-6xl font-black text-white mb-6 drop-shadow-2xl">
            Mes <span class="bg-gradient-to-r from-orange-300 to-red-300 bg-clip-text text-transparent">Réservations</span>
          </h1>
          <p class="text-xl text-gray-300 max-w-2xl mx-auto leading-relaxed">
            Gérez vos réservations et suivez leur statut en temps réel
          </p>
          
        </div>

        <!-- Contenu principal avec états conditionnels -->
        <div class="content-wrapper">
          <!-- Loading state -->
          <div v-if="loading" class="text-center py-20">
            <div class="inline-block animate-spin rounded-full h-16 w-16 border-b-2 border-orange-500 mb-4"></div>
            <p class="text-gray-300 text-lg font-medium">Chargement de vos réservations...</p>
          </div>

          <!-- État vide -->
          <div v-else-if="reservations.length === 0" class="text-center py-20">
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-12 border border-white/20 shadow-2xl">
              <div class="text-gray-400 text-8xl mb-6">🏟️</div>
              <h2 class="text-2xl font-bold text-white mb-4">Aucune réservation trouvée</h2>
              <p class="text-gray-300 text-lg mb-8">Vous n'avez pas encore de réservations. Commencez par explorer nos terrains !</p>
              <router-link 
                to="/terrains" 
                class="inline-block px-8 py-4 bg-gradient-to-r from-orange-500 to-red-500 text-white rounded-xl font-semibold hover:from-orange-600 hover:to-red-600 transition-all duration-300 transform hover:scale-105"
              >
                Découvrir les terrains
              </router-link>
            </div>
          </div>

          <!-- Tableau des réservations -->
          <div v-else class="animate-fade-in-up">
          <div class="bg-white/10 backdrop-blur-md rounded-2xl border border-white/20 shadow-2xl overflow-hidden">
            <div class="overflow-x-auto">
              <table class="w-full">
      <thead>
                  <tr class="bg-white/10 border-b border-white/20">
                    <th class="py-6 px-6 text-left text-white font-bold text-lg">Terrain</th>
                    <th class="py-6 px-6 text-left text-white font-bold text-lg">Date</th>
                    <th class="py-6 px-6 text-left text-white font-bold text-lg">Heure</th>
                    <th class="py-6 px-6 text-left text-white font-bold text-lg">Montant</th>
                    <th class="py-6 px-6 text-center text-white font-bold text-lg">Statut</th>
                    <th class="py-6 px-6 text-center text-white font-bold text-lg">Action</th>
        </tr>
      </thead>
      <tbody>
        <tr
          v-for="(r, i) in sortedReservations"
          :key="r.id"
          class="border-b border-white/10 hover:bg-white/5 transition-all duration-300"
        >
          <td :class="['py-6 px-6 text-white font-semibold', highlightedReservationId === r.id ? 'highlighted-reservation' : '']">
            {{ r.terrain?.name || '-' }}
          </td>

          <td :class="['py-6 px-6 text-gray-300', highlightedReservationId === r.id ? 'highlighted-reservation' : '']">
            {{ formatDate(r.date) }}
          </td>

          <td :class="['py-6 px-6 text-gray-300', highlightedReservationId === r.id ? 'highlighted-reservation' : '']">
            {{ formatTime(r.start_time) }} - {{ formatTime(r.end_time) }}
          </td>

          <td :class="['py-6 px-6 text-orange-400 font-bold', highlightedReservationId === r.id ? 'highlighted-reservation' : '']">
            {{ r.price }} FCFA
          </td>

          <td :class="['py-6 px-6 text-center', highlightedReservationId === r.id ? 'highlighted-reservation' : '']">
            <span :class="statusClass(r.status)" class="px-4 py-2 rounded-full text-sm font-semibold">
              {{ r.status }}
            </span>
          </td>

          <td :class="['py-6 px-6 text-center', highlightedReservationId === r.id ? 'highlighted-reservation' : '']">
            <template v-if="r.status === 'approuvée'">
              <button 
                @click="openPayment(r)"
                class="px-6 py-3 bg-gradient-to-r from-purple-500 to-pink-500 text-white rounded-xl font-semibold hover:from-purple-600 hover:to-pink-600 transition-all duration-300 transform hover:scale-105"
              >
                Faire le paiement
              </button>
            </template>

            <template v-else-if="r.status === 'payée'">
              <span class="text-blue-400 font-bold">Payée</span>
              <button 
                @click="openReceipt(r)"
                class="ml-3 px-4 py-2 bg-gradient-to-r from-blue-500 to-cyan-500 text-white rounded-lg font-semibold hover:from-blue-600 hover:to-cyan-600 transition-all duration-300"
              >
                Voir le reçu
              </button>
            </template>

            <template v-else-if="r.status === 'terminée'">
              <span class="text-gray-300 font-bold">Terminée</span>
              <button 
                v-if="!r.has_review" 
                @click="openReviewModal(r)"
                class="ml-3 px-4 py-2 bg-gradient-to-r from-green-500 to-emerald-500 text-white rounded-lg font-semibold hover:from-green-600 hover:to-emerald-600 transition-all duration-300"
              >
                Laisser un avis
              </button>
              <span v-else class="ml-3 text-green-400 font-semibold">✓ Avis déposé</span>
            </template>

            <template v-else-if="r.status === 'en attente'">
              <div class="flex gap-2">
                <button 
                  @click="openEditModal(r)"
                  class="px-4 py-2 bg-gradient-to-r from-blue-500 to-cyan-500 text-white rounded-lg font-semibold hover:from-blue-600 hover:to-cyan-600 transition-all duration-300"
                >
                  ✏️ Modifier
                </button>
                <button 
                  @click="openCancelModal(r)"
                  class="px-4 py-2 bg-gradient-to-r from-red-500 to-pink-500 text-white rounded-lg font-semibold hover:from-red-600 hover:to-pink-600 transition-all duration-300"
                >
                  ❌ Annuler
                </button>
              </div>
            </template>

            <template v-else-if="r.status === 'en négociation'">
              <button 
                @click="openNegotiationChat(r)"
                class="px-6 py-3 bg-gradient-to-r from-purple-500 to-pink-500 text-white rounded-xl font-semibold hover:from-purple-600 hover:to-pink-600 transition-all duration-300 transform hover:scale-105"
              >
                Messagerie
              </button>
            </template>

            <template v-else-if="r.status === 'rejetée'">
              <button 
                @click="showRejectionReason(r)"
                class="px-6 py-3 bg-gradient-to-r from-red-500 to-pink-500 text-white rounded-xl font-semibold hover:from-red-600 hover:to-pink-600 transition-all duration-300 transform hover:scale-105"
              >
                Voir le motif
              </button>
            </template>
          </td>
        </tr>

      </tbody>
    </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

    <!-- Modal moderne pour le paiement FedaPay -->
    <div v-if="showPaymentModal" class="fixed inset-0 z-50 flex items-center justify-center p-4">
      <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" @click="closePaymentModal"></div>
      <div class="relative bg-gradient-to-b from-slate-900 via-slate-800 to-slate-900 rounded-2xl border border-white/20 shadow-2xl max-w-md w-full p-8">
        <div class="text-center mb-8">
          <div class="w-16 h-16 bg-gradient-to-r from-purple-500 to-pink-500 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg">
            <span class="text-3xl">💳</span>
          </div>
          <h2 class="text-2xl font-black text-white mb-2">Paiement Mobile</h2>
          <p class="text-gray-300">Cliquez sur le bouton ci-dessous pour procéder au paiement sécurisé</p>
        </div>

        <div class="space-y-6">
          <div class="bg-gradient-to-r from-purple-500/20 to-pink-500/20 border border-purple-500/30 rounded-xl p-4">
            <div class="flex items-center justify-between">
              <span class="text-gray-300">Montant à payer :</span>
              <span class="text-2xl font-bold text-purple-400">{{ selectedReservation?.price }} FCFA</span>
            </div>
            <div class="mt-2 text-sm text-gray-400">
              Terrain : {{ selectedReservation?.terrain?.name }}
            </div>
          </div>

          <!-- Champ pour le numéro TMoney -->
          <div>
            <label class="block text-lg font-bold text-gray-300 mb-3">Numéro de Téléphone</label>
            <input
              v-model="selectedReservation.tmoney_number"
              type="text"
              placeholder="Entrez votre numéro de téléphone"
              class="w-full px-4 py-3 text-lg border-2 border-purple-400 rounded-xl bg-white/10 text-white placeholder-gray-400 focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition-all duration-300"
            />
            <p class="text-sm text-gray-400 mt-2">Ce numéro sera utilisé pour le paiement mobile</p>
          </div>

          <!-- Bouton FedaPay -->
          <div id="fedapay-container" class="w-full">           
          </div>

          <div class="flex gap-4 pt-4">
            <button
              @click="closePaymentModal"
              class="flex-1 px-6 py-3 bg-white/10 text-gray-300 rounded-xl font-semibold hover:bg-white/20 transition-all duration-300"
            >
              Annuler
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal moderne pour la négociation -->
    <div v-if="showNegotiationChat" class="fixed inset-0 z-50 flex items-center justify-center p-4">
      <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" @click="showNegotiationChat = false"></div>
      <div class="relative bg-gradient-to-b from-slate-900 via-slate-800 to-slate-900 rounded-2xl border border-white/20 shadow-2xl w-full max-w-4xl h-[90vh] flex flex-col">
        <div class="p-6 border-b border-white/10 flex-shrink-0">
          <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
              <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-pink-500 rounded-2xl flex items-center justify-center shadow-lg">
                <span class="text-2xl">💬</span>
              </div>
              <div>
                <h2 class="text-2xl font-black text-white">Messagerie</h2>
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
          <NegotiationChat v-if="selectedNegotiation" :reservation-id="selectedNegotiation.id" class="w-full h-full overflow-y-auto scrollbar-thin scrollbar-thumb-gray-300 scrollbar-track-gray-100" />
        </div>
      </div>
    </div>

    <!-- Modal moderne pour le reçu -->
    <div v-if="showReceiptModal" class="fixed inset-0 z-50 flex items-center justify-center p-4">
      <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" @click="closeReceiptModal"></div>
      <div class="relative bg-gradient-to-b from-slate-900 via-slate-800 to-slate-900 rounded-2xl border border-white/20 shadow-2xl max-w-lg w-full max-h-[90vh] flex flex-col">
        <!-- Header fixe -->
        <div class="p-8 pb-4 flex-shrink-0">
          <div class="text-center">
            <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-cyan-500 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg">
              <span class="text-3xl">📄</span>
            </div>
            <h2 class="text-2xl font-black text-white mb-2">Reçu de paiement</h2>
            <p class="text-gray-300">Détails de votre transaction</p>
          </div>
        </div>

        <!-- Contenu scrollable -->
        <div v-if="receiptReservation" class="flex-1 overflow-y-auto px-8 pb-8">
          <div class="space-y-6">
            <div class="bg-white/10 backdrop-blur-md rounded-xl p-6 border border-white/20">
              <div class="grid grid-cols-1 gap-4">
                <div class="flex justify-between">
                  <span class="text-gray-300">Réservation n° :</span>
                  <span class="text-white font-semibold">{{ receiptReservation.id }}</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-gray-300">Terrain :</span>
                  <span class="text-white font-semibold">{{ receiptReservation.terrain?.name }}</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-gray-300">Localité :</span>
                  <span class="text-white font-semibold">{{ receiptReservation.terrain?.location?.name }}</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-gray-300">Date :</span>
                  <span class="text-white font-semibold">{{ formatDate(receiptReservation.date) }}</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-gray-300">Heure :</span>
                  <span class="text-white font-semibold">{{ formatTime(receiptReservation.start_time) }} - {{ formatTime(receiptReservation.end_time) }}</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-gray-300">Montant payé :</span>
                  <span class="text-orange-400 font-bold text-lg">{{ receiptReservation.price }} FCFA</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-gray-300">Méthode de paiement :</span>
                  <span class="text-white font-semibold">{{ receiptReservation.payment_method === 'fedapay' ? 'Mixx by Yas' : (receiptReservation.tmoney_number ? 'TMoney' : '-') }}</span>
                </div>
                <div v-if="receiptReservation.transaction_id" class="flex justify-between">
                  <span class="text-gray-300">ID Transaction :</span>
                  <span class="text-white font-semibold">{{ receiptReservation.transaction_id }}</span>
                </div>
                <div v-if="receiptReservation.tmoney_number" class="flex justify-between">
                  <span class="text-gray-300">Numéro de téléphone :</span>
                  <span class="text-white font-semibold">{{ receiptReservation.tmoney_number }}</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-gray-300">Statut :</span>
                  <span :class="statusClass(receiptReservation.status)" class="px-3 py-1 rounded-full text-sm font-semibold">
                    {{ receiptReservation.status }}
                  </span>
                </div>
                <div class="flex justify-between">
                  <span class="text-gray-300">Client :</span>
                  <span class="text-white font-semibold">{{ userStore.user?.name }}</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-gray-300">Date du paiement :</span>
                  <span class="text-white font-semibold">{{ new Date().toLocaleString('fr-FR') }}</span>
                </div>
              </div>
            </div>

            <div class="flex justify-center">
              <div id="receipt-qr" class="bg-white p-4 rounded-xl">
                <QrcodeVue :value="qrValue" :size="120" />
              </div>
            </div>
          </div>
        </div>

        <!-- Footer fixe -->
        <div class="p-8 pt-4 flex-shrink-0">
          <div class="flex gap-4">
            <button
              @click="downloadReceiptPDF"
              class="flex-1 px-6 py-3 bg-gradient-to-r from-blue-500 to-cyan-500 text-white rounded-xl font-semibold hover:from-blue-600 hover:to-cyan-600 transition-all duration-300"
            >
              Télécharger PDF
            </button>
            <button
              @click="closeReceiptModal"
              class="flex-1 px-6 py-3 bg-white/10 text-gray-300 rounded-xl font-semibold hover:bg-white/20 transition-all duration-300"
            >
              Fermer
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal moderne pour les avis -->
    <div v-if="showReviewModal" class="fixed inset-0 z-50 flex items-center justify-center p-4">
      <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" @click="closeReviewModal"></div>
      <div class="relative bg-gradient-to-b from-slate-900 via-slate-800 to-slate-900 rounded-2xl border border-white/20 shadow-2xl max-w-lg w-full max-h-[90vh] flex flex-col">
        <!-- Header fixe -->
        <div class="p-8 pb-4 flex-shrink-0">
          <div class="text-center">
            <div class="w-16 h-16 bg-gradient-to-r from-yellow-400 to-orange-400 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg">
              <span class="text-3xl">⭐</span>
            </div>
            <h2 class="text-2xl font-black text-white mb-2">Avis sur la réservation</h2>
            <p class="text-gray-300">Partagez votre expérience</p>
          </div>
        </div>

        <!-- Contenu scrollable -->
        <div class="flex-1 overflow-y-auto px-8 pb-8">
          <div class="space-y-6">
            <div>
              <label class="block text-white font-semibold mb-4">Note</label>
              <div class="flex space-x-3 justify-center">
                <button
                  v-for="star in 5"
                  :key="star"
                  type="button"
                  @click="newReview.rating = star"
                  @mouseenter="hoverRating = star"
                  @mouseleave="hoverRating = 0"
                  class="text-4xl transition-all duration-300 transform hover:scale-110"
                  :style="{
                    color: (hoverRating >= star || newReview.rating >= star) ? '#fbbf24' : '#6b7280',
                    'text-shadow': (hoverRating >= star || newReview.rating >= star) ? '0 0 10px rgba(251, 191, 36, 0.5)' : 'none'
                  }"
                >
                  ★
                </button>
              </div>
              <p class="text-gray-400 text-center mt-2">Cliquez sur les étoiles pour noter</p>
            </div>

            <div>
              <label class="block text-white font-semibold mb-3">Commentaire (optionnel)</label>
              <textarea
                v-model="newReview.comment"
                rows="4"
                class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-white placeholder-gray-400 focus:bg-white/20 focus:border-orange-500 focus:outline-none transition-all duration-300"
                placeholder="Partagez votre expérience avec ce terrain..."
                maxlength="500"
              />
              <p class="text-gray-400 text-sm mt-2">{{ newReview.comment.length }}/500 caractères</p>
            </div>

            <div class="bg-white/10 backdrop-blur-md rounded-xl p-4 border border-white/20">
              <h4 class="font-semibold text-white mb-3">Détails de la réservation</h4>
              <div class="space-y-2 text-sm">
                <p class="text-gray-300">Terrain : <span class="text-white">{{ selectedReservation?.terrain?.name }}</span></p>
                <p class="text-gray-300">Date : <span class="text-white">{{ selectedReservation ? formatDate(selectedReservation.date) : '' }}</span></p>
                <p class="text-gray-300">Heure : <span class="text-white">{{ selectedReservation ? formatTime(selectedReservation.start_time) + ' - ' + formatTime(selectedReservation.end_time) : '' }}</span></p>
              </div>
            </div>
          </div>
        </div>

        <!-- Footer fixe -->
        <div class="p-8 pt-4 flex-shrink-0">
          <div class="flex gap-4">
            <button
              @click="closeReviewModal"
              class="flex-1 px-6 py-3 bg-white/10 text-gray-300 rounded-xl font-semibold hover:bg-white/20 transition-all duration-300"
            >
              Annuler
            </button>
            <button
              @click="submitReview"
              :disabled="!newReview.rating || isSubmittingReview"
              class="flex-1 px-6 py-3 bg-gradient-to-r from-green-500 to-emerald-500 text-white rounded-xl font-semibold hover:from-green-600 hover:to-emerald-600 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-300"
            >
              {{ isSubmittingReview ? 'Envoi...' : 'Publier l\'avis' }}
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal pour afficher la raison de rejet -->
    <div v-if="showRejectionModal" class="fixed inset-0 z-50 flex items-center justify-center p-4">
      <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" @click="closeRejectionModal"></div>
      <div class="relative bg-gradient-to-b from-slate-900 via-slate-800 to-slate-900 rounded-2xl border border-white/20 shadow-2xl max-w-md w-full p-8">
        <div class="text-center mb-8">
          <div class="w-16 h-16 bg-gradient-to-r from-red-500 to-pink-500 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg">
            <span class="text-3xl">❌</span>
          </div>
          <h2 class="text-2xl font-black text-white mb-2">Réservation Rejetée</h2>
          <p class="text-gray-300">Voici le motif du rejet de votre réservation</p>
        </div>

        <div class="space-y-6">
          <div class="bg-gradient-to-r from-red-500/20 to-pink-500/20 border border-red-500/30 rounded-xl p-4">
            <div class="text-sm text-gray-400 mb-2">Détails de la réservation :</div>
            <div class="text-white font-semibold">{{ selectedRejectionReservation?.terrain?.name }}</div>
            <div class="text-gray-300 text-sm">{{ formatDate(selectedRejectionReservation?.date) }} - {{ formatTime(selectedRejectionReservation?.start_time) }} à {{ formatTime(selectedRejectionReservation?.end_time) }}</div>
          </div>

          <div class="bg-red-500/10 border border-red-500/30 rounded-xl p-4">
            <div class="text-red-400 font-semibold mb-2">Motif du rejet :</div>
            <div class="text-red-200 text-sm leading-relaxed">{{ selectedRejectionReservation?.rejection_reason || 'Aucun motif spécifié' }}</div>
          </div>

          <div class="flex gap-4 pt-4">
            <button
              @click="closeRejectionModal"
              class="flex-1 px-6 py-3 bg-white/10 text-gray-300 rounded-xl font-semibold hover:bg-white/20 transition-all duration-300"
            >
              Fermer
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal de modification de réservation -->
    <div v-if="showEditModal" class="fixed inset-0 z-50 flex items-center justify-center p-4">
      <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" @click="closeEditModal"></div>
      <div class="relative bg-gradient-to-b from-slate-900 via-slate-800 to-slate-900 rounded-2xl border border-white/20 shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
        <div class="p-8">
        <div class="text-center mb-8">
          <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-cyan-500 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg">
            <span class="text-3xl">✏️</span>
          </div>
          <h2 class="text-2xl font-bold text-white mb-2">Modifier la réservation</h2>
          <p class="text-gray-300">Modifiez les détails de votre réservation</p>
        </div>

        <form @submit.prevent="submitEditReservation" class="space-y-6">
          <!-- Date -->
          <div>
            <label class="block text-lg font-bold text-white mb-3">📅 Date</label>
            <input
              v-model="editForm.date"
              type="date"
              :min="today"
              required
              class="w-full px-4 py-3 text-lg border-2 border-blue-400 rounded-xl bg-white/10 text-white placeholder-gray-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-300"
            />
          </div>

          <!-- Heure de début -->
          <div>
            <label class="block text-lg font-bold text-white mb-3">🕐 Heure de début</label>
            <input
              v-model="editForm.start_time"
              type="time"
              required
              class="w-full px-4 py-3 text-lg border-2 border-blue-400 rounded-xl bg-white/10 text-white placeholder-gray-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-300"
            />
          </div>

          <!-- Durée -->
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-lg font-bold text-white mb-3">⏱️ Heures</label>
              <select
                v-model="editForm.duration_hours"
                class="w-full px-4 py-3 text-lg border-2 border-blue-400 rounded-xl bg-white/10 text-white focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-300"
              >
                <option value="0">0h</option>
                <option value="1">1h</option>
                <option value="2">2h</option>
                <option value="3">3h</option>
                <option value="4">4h</option>
              </select>
            </div>
            <div>
              <label class="block text-lg font-bold text-white mb-3">⏱️ Minutes</label>
              <select
                v-model="editForm.duration_minutes"
                class="w-full px-4 py-3 text-lg border-2 border-blue-400 rounded-xl bg-white/10 text-white focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-300"
              >
                <option value="0">0min</option>
                <option value="15">15min</option>
                <option value="30">30min</option>
                <option value="45">45min</option>
              </select>
            </div>
          </div>

          <!-- Nouveau prix calculé -->
          <div v-if="editForm.newPrice" class="bg-blue-500/20 backdrop-blur-md rounded-xl p-4 border border-blue-500/30">
            <div class="flex items-center justify-between">
              <span class="text-blue-300">Nouveau prix :</span>
              <span class="text-2xl font-bold text-blue-400">{{ editForm.newPrice }} FCFA</span>
            </div>
          </div>

          <!-- Boutons -->
          <div class="flex gap-4 pt-4">
            <button
              type="button"
              @click="closeEditModal"
              class="flex-1 px-6 py-3 bg-white/10 text-gray-300 rounded-xl font-semibold hover:bg-white/20 transition-all duration-300"
            >
              Annuler
            </button>
            <button
              type="submit"
              :disabled="isSubmittingEdit"
              class="flex-1 px-6 py-3 bg-gradient-to-r from-blue-500 to-cyan-500 text-white rounded-xl font-semibold hover:from-blue-600 hover:to-cyan-600 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-300"
            >
              {{ isSubmittingEdit ? 'Modification...' : 'Modifier la réservation' }}
            </button>
          </div>
        </form>
        </div>
      </div>
    </div>

    <!-- Modal de confirmation d'annulation -->
    <div v-if="showCancelModal" class="fixed inset-0 z-50 flex items-center justify-center p-4">
      <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" @click="closeCancelModal"></div>
      <div class="relative bg-gradient-to-b from-slate-900 via-slate-800 to-slate-900 rounded-2xl border border-white/20 shadow-2xl max-w-md w-full p-8">
        <div class="text-center mb-8">
          <div class="w-16 h-16 bg-gradient-to-r from-red-500 to-pink-500 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg">
            <span class="text-3xl">⚠️</span>
          </div>
          <h2 class="text-2xl font-bold text-white mb-2">Annuler la réservation</h2>
          <p class="text-gray-300">Êtes-vous sûr de vouloir annuler cette réservation ?</p>
        </div>

        <div class="bg-white/10 backdrop-blur-md rounded-xl p-6 border border-white/20 mb-6">
          <h3 class="text-lg font-semibold text-white mb-3">Détails de la réservation</h3>
          <div class="space-y-2 text-gray-300">
            <p><span class="text-white font-semibold">Terrain :</span> {{ selectedReservation?.terrain?.name }}</p>
            <p><span class="text-white font-semibold">Date :</span> {{ selectedReservation ? formatDate(selectedReservation.date) : '' }}</p>
            <p><span class="text-white font-semibold">Heure :</span> {{ selectedReservation ? formatTime(selectedReservation.start_time) + ' - ' + formatTime(selectedReservation.end_time) : '' }}</p>
            <p><span class="text-white font-semibold">Prix :</span> {{ selectedReservation?.price }} FCFA</p>
          </div>
        </div>

        <div class="bg-red-500/20 backdrop-blur-md rounded-xl p-4 border border-red-500/30 mb-6">
          <p class="text-red-300 text-sm">
            <span class="font-semibold">Attention :</span> Cette action est irréversible. La réservation sera définitivement supprimée.
          </p>
        </div>

        <div class="flex gap-4">
          <button
            @click="closeCancelModal"
            class="flex-1 px-6 py-3 bg-white/10 text-gray-300 rounded-xl font-semibold hover:bg-white/20 transition-all duration-300"
          >
            Garder la réservation
          </button>
          <button
            @click="confirmCancelReservation"
            :disabled="isSubmittingCancel"
            class="flex-1 px-6 py-3 bg-gradient-to-r from-red-500 to-pink-500 text-white rounded-xl font-semibold hover:from-red-600 hover:to-pink-600 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-300"
          >
            {{ isSubmittingCancel ? 'Annulation...' : 'Oui, annuler' }}
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed, onUnmounted, nextTick, watch } from 'vue';
import { useRouter, useRoute } from 'vue-router';
import { useUserStore } from '@/store/user';
import api from '@/plugins/axios';
import NegotiationChat from '@/components/NegotiationChat.vue';
import Echo from '@/plugins/echo.js';
import jsPDF from 'jspdf';
import QrcodeVue from 'qrcode.vue';
import QRCode from 'qrcode';
import { useToast } from 'vue-toastification';
import { getFedaPayConfig } from '@/config/fedapay';

const userStore = useUserStore();
const toast = useToast();
const router = useRouter();
const route = useRoute();
const reservations = ref([]);
const loading = ref(true);
// Ajout d'une propriété calculée pour trier les réservations par date décroissante
const sortedReservations = computed(() => {
  return [...reservations.value].sort((a, b) => new Date(b.date) - new Date(a.date));
});
const showPaymentModal = ref(false);
const selectedReservation = ref(null);
const fedapayWidget = ref(null);
const showNegotiationChat = ref(false);
const selectedNegotiation = ref(null);
const showReceiptModal = ref(false);
const receiptReservation = ref(null);
const qrValue = ref('');
const showReviewModal = ref(false);
const isSubmittingReview = ref(false);
const highlightedReservationId = ref(null);
const showRejectionModal = ref(false);
const selectedRejectionReservation = ref(null);

// Variables pour les modals d'édition et d'annulation
const showEditModal = ref(false);
const showCancelModal = ref(false);
const isSubmittingEdit = ref(false);
const isSubmittingCancel = ref(false);

const editForm = ref({
  date: '',
  start_time: '',
  duration_hours: '1',
  duration_minutes: '0',
  newPrice: null
});

const newReview = ref({
  rating: 0,
  comment: ''
});

const hoverRating = ref(0);

// Date d'aujourd'hui pour la validation
const today = computed(() => new Date().toISOString().split('T')[0]);

// Fonction pour jouer un son de notification (optionnel)
function playNotificationSound() {
  try {
    // Créer un contexte audio simple
    const audioContext = new (window.AudioContext || window.webkitAudioContext)();
    const oscillator = audioContext.createOscillator();
    const gainNode = audioContext.createGain();
    
    oscillator.connect(gainNode);
    gainNode.connect(audioContext.destination);
    
    oscillator.frequency.setValueAtTime(800, audioContext.currentTime);
    oscillator.frequency.setValueAtTime(1000, audioContext.currentTime + 0.1);
    oscillator.frequency.setValueAtTime(800, audioContext.currentTime + 0.2);
    
    gainNode.gain.setValueAtTime(0.1, audioContext.currentTime);
    gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.3);
    
    oscillator.start(audioContext.currentTime);
    oscillator.stop(audioContext.currentTime + 0.3);
  } catch (error) {
    // Ignorer les erreurs audio (navigateurs qui ne supportent pas l'API Web Audio)
    console.log('Audio non supporté par ce navigateur');
  }
}

onMounted(async () => {
  await fetchReservations();
  setupEchoListeners();
  
  // Vérifier si on doit ouvrir automatiquement une messagerie
  const openChatId = route.query.openChat;
  if (openChatId) {
    // Trouver la réservation correspondante
    const reservation = reservations.value.find(r => r.id == openChatId && r.status === 'en négociation');
    if (reservation) {
      openNegotiationChat(reservation);
      // Nettoyer l'URL
      router.replace({ query: {} });
    }
  }
  
  // Watchers pour le formulaire d'édition
  watch([() => editForm.value.start_time, () => editForm.value.duration_hours, () => editForm.value.duration_minutes], () => {
    calculateNewPrice();
  });
  
  // Vérifier si on doit ouvrir automatiquement le modal de paiement
  const openPayId = route.query.openPay;
  if (openPayId) {
    // Trouver la réservation correspondante
    const reservation = reservations.value.find(r => r.id == openPayId && r.status === 'approuvée');
    if (reservation) {
      openPayment(reservation);
      // Nettoyer l'URL
      router.replace({ query: {} });
    }
  }
  
  // Vérifier si on doit mettre en surbrillance une réservation
  const highlightId = route.query.highlight;
  if (highlightId) {
    const reservationId = parseInt(highlightId);
    
    // Vérifier si la réservation existe dans la liste
    const reservationExists = reservations.value.some(r => r.id === reservationId);
    
    if (reservationExists) {
      highlightedReservationId.value = reservationId;
      
      // Jouer un son de notification
      playNotificationSound();
      
      // Attendre que les réservations soient chargées puis scroller vers la réservation
      await nextTick();
      setTimeout(() => {
        const highlightedRow = document.querySelector('.highlighted-reservation');
        if (highlightedRow) {
          highlightedRow.scrollIntoView({ 
            behavior: 'smooth', 
            block: 'center' 
          });
        }
      }, 100);
      
      // Nettoyer l'URL après 3 secondes
      setTimeout(() => {
        highlightedReservationId.value = null;
        router.replace({ query: {} });
      }, 3000);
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
  
  // Initialiser FedaPay après que le modal soit ouvert
  nextTick(() => {
    initFedaPay();
  });
}

function closePaymentModal() {
  showPaymentModal.value = false;
  selectedReservation.value = null;
  fedapayWidget.value = null;
}

function initFedaPay() {
  // Charger le script FedaPay s'il n'est pas déjà chargé
  if (!window.FedaPay) {
    const script = document.createElement('script');
    script.src = 'https://cdn.fedapay.com/checkout.js?v=1.1.7';
    script.onload = () => {
      createFedaPayWidget();
    };
    document.head.appendChild(script);
  } else {
    createFedaPayWidget();
  }
}

function createFedaPayWidget() {
  if (!selectedReservation.value || !window.FedaPay) {
    return;
  }
  
  const container = document.getElementById('fedapay-container');
  if (!container) {
    return;
  }
  
  // Nettoyer le conteneur
  container.innerHTML = '';
  
  // Vérifier que le prix est bien défini
  if (!selectedReservation.value.price || selectedReservation.value.price <= 0) {
    toast.error('Prix de la réservation invalide.');
    return;
  }
  
  // Créer le bouton FedaPay
  const button = document.createElement('button');
  button.id = 'fedapay-button';
  button.className = 'w-full px-6 py-4 bg-gradient-to-r from-purple-500 to-pink-500 text-white rounded-xl font-semibold hover:from-purple-600 hover:to-pink-600 transition-all duration-300 transform hover:scale-105';
  button.textContent = `Payer ${selectedReservation.value.price} FCFA`;
  
  container.appendChild(button);
  
  // Initialiser FedaPay avec la configuration
  const config = getFedaPayConfig();
  
  const fedaPayConfig = {
    public_key: config.public_key,
    environment: config.environment,
    transaction: {
      amount: selectedReservation.value.price, // Montant direct en FCFA
      description: `Réservation terrain ${selectedReservation.value.terrain?.name || 'Terrain'}`,
      currency: 'XOF'
    },
    customer: {
      email: userStore.user?.email || '',
      firstname: userStore.user?.name?.split(' ')[0] || '',
      lastname: userStore.user?.name?.split(' ').slice(1).join(' ') || ''
    },
    onComplete: function(reason, transaction) {
      // 🔍 LOGS FEDAPAY - Callback Réservation
      console.group('🔄 FEDAPAY - Callback Paiement Réservation');
      console.log('📨 Raison reçue:', reason);
      console.log('📋 Transaction complète:', transaction);
      
      // Vérifier si le paiement est réussi
      if (reason && reason.reason === 'CHECKOUT COMPLETE' && reason.transaction) {
        // Paiement réussi
        console.log('✅ Paiement réussi !');
        console.log('   • ID Transaction:', reason.transaction.id);
        console.log('   • Montant:', reason.transaction.amount);
        console.log('   • Statut:', reason.transaction.status);
        console.log('   • Devise:', reason.transaction.currency);
        console.groupEnd();
        handlePaymentSuccess(reason.transaction);
      } else if (reason && reason.reason === 'DIALOG DISMISSED') {
        console.log('❌ Paiement annulé par l\'utilisateur');
        console.groupEnd();
        toast.error('Paiement annulé.');
        closePaymentModal();
      } else {
        console.log('❌ Paiement échoué');
        console.log('   • Raison:', reason?.reason);
        console.log('   • Transaction:', reason?.transaction);
        console.groupEnd();
        toast.error('Paiement échoué.');
        closePaymentModal();
      }
    }
  };
  
  // 🔍 LOGS DÉTAILLÉS FEDAPAY - RÉSERVATION
  console.group('🚀 FEDAPAY - Configuration Réservation');
  console.log('📍 Terrain:', selectedReservation.value.terrain?.name);
  console.log('📅 Date:', selectedReservation.value.date);
  console.log('⏰ Heure début:', selectedReservation.value.start_time);
  console.log('⏰ Heure fin:', selectedReservation.value.end_time);
  console.log('💰 Prix (FCFA):', selectedReservation.value.price);
  console.log('');
  console.log('⚙️ Configuration complète FedaPay:');
  console.log('   • Public Key:', config.public_key);
  console.log('   • Environment:', config.environment);
  console.log('   • Montant (FCFA):', selectedReservation.value.price);
  console.log('   • Devise:', fedaPayConfig.transaction.currency);
  console.log('   • Description:', fedaPayConfig.transaction.description);
  console.log('   • Client Email:', fedaPayConfig.customer.email);
  console.log('   • Client Prénom:', fedaPayConfig.customer.firstname);
  console.log('   • Client Nom:', fedaPayConfig.customer.lastname);
  console.log('');
  console.log('📋 Objet fedaPayConfig complet:', fedaPayConfig);
  console.groupEnd();
  
  try {
    fedapayWidget.value = window.FedaPay.init('#fedapay-button', fedaPayConfig);
    console.log('✅ Widget FedaPay initialisé avec succès pour la réservation');
  } catch (error) {
    console.error('❌ Erreur initialisation FedaPay:', error);
    toast.error('Erreur lors de l\'initialisation du paiement.');
  }
}

async function handlePaymentSuccess(transaction) {
  try {
    // 🔍 LOGS FEDAPAY - Traitement Succès
    console.group('🔄 FEDAPAY - Traitement Succès Réservation');
    console.log('📨 Transaction reçue:', transaction);
    console.log('💰 Réservation sélectionnée:', selectedReservation.value);
    
    // Extraire les données de transaction selon la structure FedaPay
    const transactionId = transaction.id || transaction.transaction_id || `fedapay_${Date.now()}`;
    const amount = transaction.amount || selectedReservation.value.price;
    
    console.log('🔍 Données extraites:');
    console.log('   • ID Transaction:', transactionId);
    console.log('   • Montant:', amount);
    console.log('   • Type ID:', typeof transactionId);
    console.log('   • Type Montant:', typeof amount);
    
    // Validation côté frontend
    if (!transactionId) {
      console.error('❌ Erreur: ID de transaction manquant');
      console.groupEnd();
      toast.error('Erreur: ID de transaction manquant.');
      return;
    }
    
    // Convertir en string si c'est un nombre
    const transactionIdString = String(transactionId);
    
    if (!amount || amount <= 0) {
      console.error('❌ Erreur: Montant invalide');
      console.groupEnd();
      toast.error('Erreur: Montant invalide.');
      return;
    }
    
    // Mettre à jour la réservation côté serveur
    const paymentData = {
      transaction_id: transactionIdString,
      amount: amount, // Montant direct de FedaPay
      status: 'payée',
      tmoney_number: selectedReservation.value.tmoney_number || null
    };
    
    console.log('📤 Données envoyées au backend:', paymentData);
    
    await api.post(`/reservations/${selectedReservation.value.id}/pay-fedapay`, paymentData);
    
    console.log('✅ Paiement confirmé par le backend');
    
    // Récupérer la réservation mise à jour
    const res = await api.get(`/reservations/${selectedReservation.value.id}`);
    receiptReservation.value = res.data;
    
    // Afficher le reçu
    showReceiptModal.value = true;
    closePaymentModal();
    
    // Rafraîchir la liste des réservations
    await fetchReservations();
    
    toast.success('Paiement effectué avec succès !');
    console.groupEnd();
  } catch (error) {
    console.error('❌ Erreur lors de la mise à jour de la réservation:', error);
    console.groupEnd();
    toast.error('Erreur lors de la mise à jour de la réservation.');
  }
}

// Fonction payTmoney supprimée car remplacée par FedaPay

function openNegotiationChat(reservation) {
  selectedNegotiation.value = reservation;
  showNegotiationChat.value = true;
}

function openReceipt(reservation) {
  // Récupère la réservation complète pour avoir terrain/localité à jour
  api.get(`/reservations/${reservation.id}`).then(res => {
    receiptReservation.value = res.data;
    // Récupérer le jeton QR chiffré pour le QR code
    api.get(`/reservations/${reservation.id}/qr-token`).then(r => {
      qrValue.value = r.data.token;
    }).catch(() => {
      qrValue.value = JSON.stringify({ id: reservation.id });
    });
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

function showRejectionReason(reservation) {
  selectedRejectionReservation.value = reservation;
  showRejectionModal.value = true;
}

function closeRejectionModal() {
  showRejectionModal.value = false;
  selectedRejectionReservation.value = null;
}

// Fonctions pour l'édition de réservation
function openEditModal(reservation) {
  selectedReservation.value = reservation;
  
  // Calculer la durée actuelle
  const startTime = new Date(`2000-01-01T${reservation.start_time}`);
  const endTime = new Date(`2000-01-01T${reservation.end_time}`);
  const durationMs = endTime - startTime;
  const hours = Math.floor(durationMs / (1000 * 60 * 60));
  const minutes = Math.floor((durationMs % (1000 * 60 * 60)) / (1000 * 60));
  
  editForm.value = {
    date: reservation.date,
    start_time: reservation.start_time,
    duration_hours: hours.toString(),
    duration_minutes: minutes.toString(),
    newPrice: null
  };
  
  calculateNewPrice();
  showEditModal.value = true;
}

function closeEditModal() {
  showEditModal.value = false;
  selectedReservation.value = null;
  editForm.value = {
    date: '',
    start_time: '',
    duration_hours: '1',
    duration_minutes: '0',
    newPrice: null
  };
}

function calculateNewPrice() {
  if (!selectedReservation.value || !editForm.value.start_time || !editForm.value.duration_hours || !editForm.value.duration_minutes) {
    editForm.value.newPrice = null;
    return;
  }
  
  const hours = parseInt(editForm.value.duration_hours) || 0;
  const minutes = parseInt(editForm.value.duration_minutes) || 0;
  
  if (hours === 0 && minutes === 0) {
    editForm.value.newPrice = null;
    return;
  }
  
  // Calculer l'heure de fin
  const startTime = new Date(`2000-01-01T${editForm.value.start_time}`);
  const endTime = new Date(startTime.getTime() + (hours * 60 * 60 * 1000) + (minutes * 60 * 1000));
  const endTimeStr = endTime.toTimeString().slice(0, 5);
  
  // Récupérer le terrain avec ses prix
  const terrain = selectedReservation.value.terrain;
  if (!terrain) {
    editForm.value.newPrice = null;
    return;
  }
  
  // Calculer la durée totale en minutes
  const totalDurationMinutes = (hours * 60) + minutes;
  
  // Déterminer le prix horaire selon l'heure de début
  const [startH] = editForm.value.start_time.split(':').map(Number);
  const hourlyPrice = (startH >= 6 && startH < 18) ? terrain.day_price : terrain.night_price;
  
  let finalPrice = 0;
  
  // Si moins d'une heure, calculer proportionnellement
  if (hours === 0) {
    if (minutes === 15) {
      finalPrice = hourlyPrice / 4; // 15min = 1/4 du prix horaire
    } else if (minutes === 30) {
      finalPrice = hourlyPrice / 2; // 30min = 1/2 du prix horaire
    } else if (minutes === 45) {
      finalPrice = (hourlyPrice * 3) / 4; // 45min = 3/4 du prix horaire
    }
  } else {
    // Pour les heures complètes + minutes
    if (minutes === 15) {
      finalPrice = (hours * hourlyPrice) + (hourlyPrice / 4); // heures + 1/4 d'heure
    } else if (minutes === 30) {
      finalPrice = (hours * hourlyPrice) + (hourlyPrice / 2); // heures + 1/2 d'heure
    } else if (minutes === 45) {
      finalPrice = (hours * hourlyPrice) + ((hourlyPrice * 3) / 4); // heures + 3/4 d'heure
    } else {
      // Heures complètes uniquement
      finalPrice = hours * hourlyPrice;
    }
  }
  
  editForm.value.newPrice = Math.round(finalPrice);
}

async function submitEditReservation() {
  if (!selectedReservation.value) return;
  
  isSubmittingEdit.value = true;
  try {
    const hours = parseInt(editForm.value.duration_hours) || 0;
    const minutes = parseInt(editForm.value.duration_minutes) || 0;
    
    if (hours === 0 && minutes === 0) {
      toast.error('Veuillez sélectionner une durée valide.');
      return;
    }
    
    // Calculer l'heure de fin
    const startTime = new Date(`2000-01-01T${editForm.value.start_time}`);
    const endTime = new Date(startTime.getTime() + (hours * 60 * 60 * 1000) + (minutes * 60 * 1000));
    const endTimeStr = endTime.toTimeString().slice(0, 5);
    
    await api.put(`/reservations/${selectedReservation.value.id}`, {
      date: editForm.value.date,
      start_time: editForm.value.start_time,
      end_time: endTimeStr,
      price: editForm.value.newPrice
    });
    
    toast.success('Réservation modifiée avec succès !');
    closeEditModal();
    await fetchReservations();
  } catch (error) {
    toast.error(error.response?.data?.message || 'Erreur lors de la modification de la réservation.');
  } finally {
    isSubmittingEdit.value = false;
  }
}

// Fonctions pour l'annulation de réservation
function openCancelModal(reservation) {
  selectedReservation.value = reservation;
  showCancelModal.value = true;
}

function closeCancelModal() {
  showCancelModal.value = false;
  selectedReservation.value = null;
}

async function confirmCancelReservation() {
  if (!selectedReservation.value) return;
  
  isSubmittingCancel.value = true;
  try {
    await api.delete(`/reservations/${selectedReservation.value.id}`);
    
    toast.success('Réservation annulée avec succès !');
    closeCancelModal();
    await fetchReservations();
  } catch (error) {
    toast.error(error.response?.data?.message || 'Erreur lors de l\'annulation de la réservation.');
  } finally {
    isSubmittingCancel.value = false;
  }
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
  // S'assurer que le token QR chiffré est disponible et identique à celui du reçu
  try {
    if (!qrValue.value) {
      const tok = await api.get(`/reservations/${r.id}/qr-token`);
      qrValue.value = tok.data.token;
    }
  } catch (e) {
    // Fallback si token indisponible (rare)
    qrValue.value = JSON.stringify({ id: r.id });
  }
  const doc = new jsPDF();
  
  // Configuration des couleurs
  const primaryColor = [15, 23, 42]; // slate-900
  const accentColor = [249, 115, 22]; // orange-500
  const textColor = [51, 65, 85]; // slate-700
  const lightTextColor = [100, 116, 139]; // slate-500
  
  // En-tête avec logo et titre
  doc.setFillColor(...primaryColor);
  doc.rect(0, 0, 210, 40, 'F');
  
  // Logo (texte stylisé)
  doc.setTextColor(255, 255, 255);
  doc.setFontSize(24);
  doc.setFont('helvetica', 'bold');
  doc.text('FIVE CITY SPORTS', 20, 25);
  
  // Sous-titre
  doc.setFontSize(12);
  doc.setFont('helvetica', 'normal');
  doc.text('Réservation de terrains de sport', 20, 35);
  
  // Titre principal
  doc.setTextColor(...accentColor);
  doc.setFontSize(20);
  doc.setFont('helvetica', 'bold');
  doc.text('REÇU DE PAIEMENT', 20, 60);
  
  // Ligne de séparation
  doc.setDrawColor(...accentColor);
  doc.setLineWidth(0.5);
  doc.line(20, 65, 190, 65);
  
  // Informations de la réservation
  let y = 85;
  doc.setTextColor(...textColor);
  doc.setFontSize(12);
  doc.setFont('helvetica', 'bold');
  
  // Numéro de réservation
  doc.text('Réservation n° :', 20, y);
  doc.setFont('helvetica', 'normal');
  doc.text(r.id.toString(), 80, y);
  y += 15;
  
  // Terrain
  doc.setFont('helvetica', 'bold');
  doc.text('Terrain :', 20, y);
  doc.setFont('helvetica', 'normal');
  // Limiter la largeur du texte du terrain pour éviter l'interférence
  const terrainName = r.terrain?.name || '-';
  const maxTerrainWidth = 110; // Largeur maximale avant le QR code
  if (doc.getTextWidth(terrainName) > maxTerrainWidth) {
    // Tronquer le texte si nécessaire
    let truncatedName = terrainName;
    while (doc.getTextWidth(truncatedName + '...') > maxTerrainWidth && truncatedName.length > 0) {
      truncatedName = truncatedName.slice(0, -1);
    }
    doc.text(truncatedName + '...', 80, y);
  } else {
    doc.text(terrainName, 80, y);
  }
  y += 15;
  
  // Localité
  doc.setFont('helvetica', 'bold');
  doc.text('Localité :', 20, y);
  doc.setFont('helvetica', 'normal');
  // Limiter la largeur du texte de la localité
  const locationName = r.terrain?.location?.name || '-';
  if (doc.getTextWidth(locationName) > maxTerrainWidth) {
    let truncatedLocation = locationName;
    while (doc.getTextWidth(truncatedLocation + '...') > maxTerrainWidth && truncatedLocation.length > 0) {
      truncatedLocation = truncatedLocation.slice(0, -1);
    }
    doc.text(truncatedLocation + '...', 80, y);
  } else {
    doc.text(locationName, 80, y);
  }
  y += 15;
  
  // Date
  doc.setFont('helvetica', 'bold');
  doc.text('Date :', 20, y);
  doc.setFont('helvetica', 'normal');
  doc.text(formatDate(r.date), 80, y);
  y += 15;
  
  // Heure
  doc.setFont('helvetica', 'bold');
  doc.text('Heure :', 20, y);
  doc.setFont('helvetica', 'normal');
  doc.text(`${formatTime(r.start_time)} - ${formatTime(r.end_time)}`, 80, y);
  y += 20;
  
  // Montant (mis en évidence)
  doc.setFillColor(...accentColor);
  doc.rect(20, y - 5, 170, 15, 'F');
  doc.setTextColor(255, 255, 255);
  doc.setFontSize(16);
  doc.setFont('helvetica', 'bold');
  doc.text('Montant payé :', 25, y + 5);
  doc.text(`${r.price} FCFA`, 120, y + 5);
  y += 25;
  
  // Informations de paiement
  doc.setTextColor(...textColor);
  doc.setFontSize(12);
  doc.setFont('helvetica', 'bold');
  doc.text('Informations de paiement :', 20, y);
  y += 15;
  
  // Numéro TMoney
  doc.setFont('helvetica', 'bold');
  doc.text('Numéro TMoney :', 20, y);
  doc.setFont('helvetica', 'normal');
  doc.text(r.tmoney_number || '-', 80, y);
  y += 15;
  
  // Statut
  doc.setFont('helvetica', 'bold');
  doc.text('Statut :', 20, y);
  doc.setFont('helvetica', 'normal');
  doc.text(r.status, 80, y);
  y += 15;
  
  // Client
  doc.setFont('helvetica', 'bold');
  doc.text('Client :', 20, y);
  doc.setFont('helvetica', 'normal');
  doc.text(userStore.user?.name || '-', 80, y);
  y += 15;
  
  // Date du paiement
  doc.setFont('helvetica', 'bold');
  doc.text('Date du paiement :', 20, y);
  doc.setFont('helvetica', 'normal');
  doc.text(new Date().toLocaleString('fr-FR'), 80, y);
  y += 25;
  
  // QR Code pour le PDF: utiliser en priorité l'image du reçu (exactement identique)
  try {
    const qrCanvas = document.querySelector('#receipt-qr canvas');
    if (qrCanvas) {
      const qrDataUrl = qrCanvas.toDataURL('image/png');
      // Taille réduite pour une meilleure détection
      doc.addImage(qrDataUrl, 'PNG', 145, 90, 45, 45);
    } else {
      // Fallback: régénérer le QR avec le même token
      const qrToken = qrValue.value || JSON.stringify({ id: r.id });
      const qrDataUrl = await QRCode.toDataURL(qrToken, {
        width: 90,
        margin: 4,
        color: { dark: '#000000', light: '#ffffff' }
      });
      doc.addImage(qrDataUrl, 'PNG', 145, 90, 45, 45);
    }
    
    // Légende QR Code
    doc.setTextColor(...lightTextColor);
    doc.setFontSize(10);
    doc.setFont('helvetica', 'normal');
    doc.text('Code QR pour vérification', 140, 140);
  } catch (e) {
    console.error('Erreur génération QR code:', e);
  }
  
  // Pied de page
  doc.setFillColor(...primaryColor);
  doc.rect(0, 270, 210, 30, 'F');
  
  doc.setTextColor(255, 255, 255);
  doc.setFontSize(10);
  doc.setFont('helvetica', 'normal');
  doc.text('FIVE CITY SPORTS - Réservation de terrains de sport', 20, 280);
  doc.text('Merci de votre confiance !', 20, 290);
  
  // Ligne de séparation en bas
  doc.setDrawColor(...accentColor);
  doc.setLineWidth(0.3);
  doc.line(20, 285, 190, 285);
  
  // Informations légales
  doc.setTextColor(...lightTextColor);
  doc.setFontSize(8);
  doc.text('Ce document est généré automatiquement et fait foi de paiement.', 20, 300);
  doc.text(`Document généré le ${new Date().toLocaleString('fr-FR')}`, 20, 305);
  
  doc.save(`recu_reservation_${r.id}_${new Date().toISOString().split('T')[0]}.pdf`);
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

/* Classes d'animation */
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

.bg-gradient-to-r.from-orange-400.to-red-400 {
  background: linear-gradient(135deg, #fb923c 0%, #f87171 100%);
}

.bg-gradient-to-r.from-yellow-500.to-orange-500 {
  background: linear-gradient(135deg, #eab308 0%, #f97316 100%);
}

.bg-gradient-to-r.from-blue-500.to-cyan-500 {
  background: linear-gradient(135deg, #3b82f6 0%, #06b6d4 100%);
}

.bg-gradient-to-r.from-green-500.to-emerald-500 {
  background: linear-gradient(135deg, #22c55e 0%, #10b981 100%);
}

.bg-gradient-to-r.from-purple-500.to-pink-500 {
  background: linear-gradient(135deg, #a855f7 0%, #ec4899 100%);
}

.bg-gradient-to-r.from-yellow-400.to-orange-400 {
  background: linear-gradient(135deg, #facc15 0%, #fb923c 100%);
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
.hover\:bg-white\/5:hover {
  background-color: rgba(255, 255, 255, 0.05);
}

.hover\:bg-white\/10:hover {
  background-color: rgba(255, 255, 255, 0.1);
}

.hover\:bg-white\/20:hover {
  background-color: rgba(255, 255, 255, 0.2);
}

.hover\:scale-105:hover {
  transform: scale(1.05);
}

.hover\:scale-110:hover {
  transform: scale(1.1);
}

/* Background effects */
.bg-white\/10 {
  background-color: rgba(255, 255, 255, 0.1);
}

.bg-black\/20 {
  background-color: rgba(0, 0, 0, 0.2);
}

.bg-black\/60 {
  background-color: rgba(0, 0, 0, 0.6);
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

.z-50 {
  z-index: 50;
}

/* Optimisations de performance */
* {
  will-change: auto;
}

.hover\:bg-white\/5:hover {
  will-change: background-color;
}

/* Animations d'entrée pour les sections */
.animate-fade-in-up:nth-child(1) { animation-delay: 0.1s; }
.animate-fade-in-up:nth-child(2) { animation-delay: 0.2s; }
.animate-fade-in-up:nth-child(3) { animation-delay: 0.3s; }

/* Wrapper pour les transitions */
.client-reservations-wrapper {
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

/* Effet de surbrillance pour les réservations */
.highlighted-reservation {
  animation: highlightPulse 3s ease-in-out;
  background: linear-gradient(135deg, rgba(249, 115, 22, 0.2), rgba(239, 68, 68, 0.2)) !important;
  box-shadow: 0 0 20px rgba(249, 115, 22, 0.3);
  position: relative;
}

.highlighted-reservation::before {
  content: '';
  position: absolute;
  top: 0;
  left: -4px;
  right: -2px;
  bottom: 0;
  background: linear-gradient(135deg, rgba(249, 115, 22, 0.1), rgba(239, 68, 68, 0.1));
  border-radius: 8px;
  z-index: -1;
  animation: glowPulse 1.5s ease-in-out infinite;
}

.highlighted-reservation::after {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  width: 4px;
  height: 100%;
  background: #f97316;
  animation: borderGlow 1.5s ease-in-out infinite;
}

@keyframes highlightPulse {
  0% {
    background: linear-gradient(135deg, rgba(249, 115, 22, 0.4), rgba(239, 68, 68, 0.4));
    transform: scale(1);
    box-shadow: 0 0 30px rgba(249, 115, 22, 0.5);
  }
  50% {
    background: linear-gradient(135deg, rgba(249, 115, 22, 0.2), rgba(239, 68, 68, 0.2));
    transform: scale(1.02);
    box-shadow: 0 0 20px rgba(249, 115, 22, 0.3);
  }
  100% {
    background: linear-gradient(135deg, rgba(249, 115, 22, 0.1), rgba(239, 68, 68, 0.1));
    transform: scale(1);
    box-shadow: 0 0 10px rgba(249, 115, 22, 0.2);
  }
}

@keyframes glowPulse {
  0%, 100% {
    opacity: 0.3;
    transform: scale(1);
  }
  50% {
    opacity: 0.6;
    transform: scale(1.01);
  }
}

@keyframes borderGlow {
  0%, 100% {
    opacity: 0.8;
    box-shadow: 0 0 5px rgba(249, 115, 22, 0.5);
  }
  50% {
    opacity: 1;
    box-shadow: 0 0 15px rgba(249, 115, 22, 0.8);
  }
}
</style> 