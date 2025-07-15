<template>
  <div class="p-8">
    <h1 class="text-2xl font-bold mb-4 text-green-700">Dashboard Client</h1>
    <div v-if="loading" class="text-center py-8 text-gray-900 text-lg font-semibold">Chargement...</div>
    <div v-else>
      <!-- Notifications -->
      <div class="mb-8">
        <h2 class="text-xl font-semibold mb-4 text-gray-900">Notifications</h2>
        <div v-if="notifications.length === 0" class="text-gray-700">Aucune notification reçue.</div>
        <ul v-else class="space-y-2">
          <li v-for="n in notifications" :key="n.id" class="bg-white rounded shadow p-4 flex items-center justify-between">
            <div>
              <div class="font-semibold text-gray-900">{{ n.data?.title || n.type }}</div>
              <div class="text-sm text-gray-700">{{ n.data?.message || n.data?.body || '' }}</div>
              <div class="text-xs text-gray-500">{{ formatDate(n.created_at) }}</div>
            </div>
            <button @click="deleteNotification(n.id)" class="ml-4 px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600">Supprimer</button>
          </li>
        </ul>
      </div>
      <div class="mb-8 grid grid-cols-1 md:grid-cols-5 gap-6">
        <div class="bg-white rounded shadow p-6 flex flex-col items-center">
          <div class="text-3xl font-bold text-blue-700">{{ reservations.length }}</div>
          <div class="text-gray-900 font-semibold">Réservations totales</div>
        </div>
        <div class="bg-white rounded shadow p-6 flex flex-col items-center">
          <div class="text-3xl font-bold text-green-700">{{ reservationsAVenir.length }}</div>
          <div class="text-gray-900 font-semibold">À venir</div>
        </div>
        <div class="bg-white rounded shadow p-6 flex flex-col items-center">
          <div class="text-3xl font-bold text-purple-700">{{ avis.length }}</div>
          <div class="text-gray-900 font-semibold">Avis laissés</div>
        </div>
        <div class="bg-white rounded shadow p-6 flex flex-col items-center">
          <div class="text-3xl font-bold text-yellow-600">{{ annulees }}</div>
          <div class="text-gray-900 font-semibold">Annulées</div>
        </div>
        <div class="bg-white rounded shadow p-6 flex flex-col items-center">
          <div class="text-3xl font-bold text-gray-800">{{ terminees }}</div>
          <div class="text-gray-900 font-semibold">Terminées</div>
        </div>
      </div>
      <div class="mb-8 grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white rounded shadow p-6">
          <h2 class="text-xl font-semibold mb-4 text-gray-900">Montant total dépensé</h2>
          <div class="text-2xl font-bold text-green-700">{{ totalDepense }} FCFA</div>
        </div>
        <div class="bg-white rounded shadow p-6">
          <h2 class="text-xl font-semibold mb-4 text-gray-900">Messages envoyés</h2>
          <div class="text-2xl font-bold text-blue-700">{{ nbMessages }}</div>
        </div>
      </div>
      <div class="mb-8">
        <h2 class="text-xl font-semibold mb-4 text-gray-900">Prochaine réservation</h2>
        <div v-if="!prochaine">
          <span class="text-gray-700">Aucune réservation à venir.</span>
        </div>
        <div v-else class="bg-white rounded shadow p-4 flex flex-col md:flex-row md:items-center md:justify-between">
          <div>
            <div class="font-semibold text-gray-900">{{ prochaine.terrain?.name || '-' }}</div>
            <div class="text-sm text-gray-700 mb-1">{{ formatDate(prochaine.date) }}</div>
            <div class="text-gray-900">Statut : <span :class="statusClass(prochaine.status)">{{ prochaine.status }}</span></div>
          </div>
          <router-link :to="`/terrains/${prochaine.terrain?.id}`" class="mt-2 md:mt-0 px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">Voir le terrain</router-link>
        </div>
      </div>
      <div class="mb-8">
        <h2 class="text-xl font-semibold mb-4 text-gray-900">Dernières réservations</h2>
        <div v-if="reservations.length === 0" class="text-gray-700">Aucune réservation pour l'instant.</div>
        <table v-else class="min-w-full bg-white rounded shadow overflow-hidden">
          <thead>
            <tr class="bg-gray-100">
              <th class="py-2 px-4 text-left text-gray-900 font-bold">Terrain</th>
              <th class="py-2 px-4 text-left text-gray-900 font-bold">Date</th>
              <th class="py-2 px-4 text-left text-gray-900 font-bold">Statut</th>
              <th class="py-2 px-4 text-left text-gray-900 font-bold">Prix</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="r in reservations.slice(0,5)" :key="r.id" class="border-b text-gray-900">
              <td class="py-2 px-4">{{ r.terrain?.name || '-' }}</td>
              <td class="py-2 px-4">{{ formatDate(r.date) }}</td>
              <td class="py-2 px-4">
                <span :class="statusClass(r.status)">{{ r.status }}</span>
              </td>
              <td class="py-2 px-4">{{ r.price }} FCFA</td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="mb-8">
        <h2 class="text-xl font-semibold mb-4 text-gray-900">Mes avis</h2>
        <div v-if="avis.length === 0" class="text-gray-700">Aucun avis laissé pour l'instant.</div>
        <ul v-else class="space-y-2">
          <li v-for="a in avis.slice(0,3)" :key="a.id" class="bg-white rounded shadow p-4">
            <div class="font-semibold text-gray-900">{{ a.terrain?.name || '-' }}</div>
            <div class="text-sm text-gray-700 mb-1">{{ formatDate(a.created_at) }}</div>
            <div class="text-gray-900">{{ a.comment }}</div>
          </li>
        </ul>
      </div>
      <!-- Historique de paiement -->
      <div class="mb-8">
        <h2 class="text-xl font-semibold mb-4 text-gray-900">Historique de paiement</h2>
        <div v-if="paiements.length === 0" class="text-gray-700">Aucun paiement enregistré.</div>
        <table v-else class="min-w-full bg-white rounded shadow overflow-hidden">
          <thead>
            <tr class="bg-gray-100">
              <th class="py-2 px-4 text-left text-gray-900 font-bold">Terrain</th>
              <th class="py-2 px-4 text-left text-gray-900 font-bold">Date</th>
              <th class="py-2 px-4 text-left text-gray-900 font-bold">Heure</th>
              <th class="py-2 px-4 text-left text-gray-900 font-bold">Montant</th>
              <th class="py-2 px-4 text-left text-gray-900 font-bold">Statut</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="p in paiements" :key="p.id" class="border-b text-gray-900">
              <td class="py-2 px-4">{{ p.terrain?.name || '-' }}</td>
              <td class="py-2 px-4">{{ formatDate(p.date) }}</td>
              <td class="py-2 px-4">{{ formatTime(p.start_time) }} - {{ formatTime(p.end_time) }}</td>
              <td class="py-2 px-4">{{ p.price }} FCFA</td>
              <td class="py-2 px-4"><span :class="statusClass(p.status)">{{ p.status }}</span></td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="flex flex-wrap gap-4 mt-8">
        <router-link to="/client/reservations" class="px-6 py-3 bg-blue-600 text-white rounded hover:bg-blue-700 transition font-bold">Mes réservations</router-link>
        <router-link to="/terrains" class="px-6 py-3 bg-green-600 text-white rounded hover:bg-green-700 transition font-bold">Réserver un terrain</router-link>
        <router-link to="/client/messages" class="px-6 py-3 bg-yellow-500 text-white rounded hover:bg-yellow-600 transition font-bold">Messagerie</router-link>
        <router-link to="/profile" class="px-6 py-3 bg-gray-700 text-white rounded hover:bg-gray-800 transition font-bold">Profil</router-link>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import api from '@/plugins/axios';
import { useUserStore } from '@/store/user';

const userStore = useUserStore();
const reservations = ref([]);
const avis = ref([]);
const annulees = ref(0);
const terminees = ref(0);
const totalDepense = ref(0);
const prochaine = ref(null);
const nbMessages = ref(0);
const paiements = ref([]);
const notifications = ref([]);
const loading = ref(true);

onMounted(async () => {
  loading.value = true;
  try {
    const [dashboardRes, notifRes] = await Promise.all([
      api.get('/dashboard/client'),
      api.get('/notifications'),
    ]);
    const res = dashboardRes.data;
    reservations.value = res.reservations || [];
    avis.value = res.avis || [];
    annulees.value = res.annulees || 0;
    terminees.value = res.terminees || 0;
    totalDepense.value = res.total_depense || 0;
    prochaine.value = res.prochaine || null;
    nbMessages.value = res.nb_messages || 0;
    paiements.value = res.paiements || [];
    notifications.value = notifRes.data || [];
  } catch (e) {
    reservations.value = [];
    avis.value = [];
    annulees.value = 0;
    terminees.value = 0;
    totalDepense.value = 0;
    prochaine.value = null;
    nbMessages.value = 0;
    paiements.value = [];
    notifications.value = [];
  } finally {
    loading.value = false;
  }
});

const reservationsAVenir = computed(() =>
  reservations.value.filter(r => {
    const now = new Date();
    const date = new Date(r.date);
    return date >= now && (!r.status || r.status === 'à venir' || r.status === 'confirmée');
  })
);

function formatDate(dateStr) {
  if (!dateStr) return '-';
  const d = new Date(dateStr);
  return d.toLocaleDateString('fr-FR', { year: 'numeric', month: 'short', day: 'numeric' });
}

function formatTime(timeStr) {
  if (!timeStr) return '-';
  // Format HH:mm:ss or HH:mm
  return timeStr.slice(0, 5);
}

function statusClass(status) {
  if (!status) return 'text-gray-500';
  if (status === 'confirmée' || status === 'à venir') return 'text-green-700 font-semibold';
  if (status === 'en attente') return 'text-yellow-600 font-semibold';
  if (status === 'annulée') return 'text-red-600 font-semibold';
  return 'text-gray-700';
}

async function deleteNotification(id) {
  try {
    await api.delete(`/notifications/${id}`);
    notifications.value = notifications.value.filter(n => n.id !== id);
  } catch (e) {
    // Optionnel : afficher une erreur
  }
}
</script> 