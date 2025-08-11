<template>
  <div class="p-8 max-w-5xl mx-auto">
    <h1 class="text-2xl font-bold text-purple-700 mb-8">Gestion des Utilisateurs</h1>
    <div class="flex flex-col md:flex-row gap-4 mb-6 items-end">
      <div>
        <label class="block text-sm font-semibold mb-1">Filtrer par rôle</label>
        <select v-model="role" @change="fetchUsers" class="border rounded px-3 py-2 w-48">
          <option value="">Tous</option>
          <option value="client">Client</option>
          <option value="admin">Admin</option>
          <option value="superadmin">Superadmin</option>
        </select>
      </div>
      <div class="flex-1">
        <label class="block text-sm font-semibold mb-1">Recherche</label>
        <div class="relative">
          <input 
            v-model="search" 
            @input="handleSearch" 
            type="text" 
            placeholder="Rechercher par nom, email ou téléphone..." 
            class="border rounded px-3 py-2 w-full pl-10 focus:ring-2 focus:ring-purple-500 focus:border-purple-500" 
          />
          <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
          </div>
        </div>
      </div>
      <div class="text-sm text-gray-600">
        {{ filteredUsers.length }} utilisateur(s) trouvé(s)
      </div>
    </div>
    <div class="overflow-x-auto rounded-lg shadow">
      <table class="w-full min-w-[700px] border border-gray-200 bg-white">
        <thead>
          <tr class="bg-gray-50">
            <th class="p-3 text-left">#</th>
            <th class="p-3 text-left">Nom</th>
            <th class="p-3 text-left">Email</th>
            <th class="p-3 text-left">Rôle</th>
            <th class="p-3 text-left">Statut</th>
            <th class="p-3 text-left">Motif de désactivation</th>
            <th class="p-3 text-left">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="(user, idx) in filteredUsers" :key="user.id" class="hover:bg-purple-50 transition">
            <td class="p-3 text-gray-500">{{ idx + 1 }}</td>
            <td class="p-3">{{ user.name }}</td>
            <td class="p-3">{{ user.email }}</td>
            <td class="p-3 capitalize">{{ user.role }}</td>
            <td class="p-3">
              <span v-if="user.deleted_at" class="text-red-600 font-semibold">Supprimé</span>
              <span v-else-if="!user.is_active" class="text-yellow-600 font-semibold">Désactivé</span>
              <span v-else class="text-green-700 font-semibold">Actif</span>
            </td>
            <td class="p-3">
              <div v-if="!user.is_active && user.deactivation_reason" class="max-w-xs">
                <div class="text-sm text-gray-600 mb-1">
                  <span class="font-medium">Motif:</span> {{ user.deactivation_reason }}
                </div>
                <div class="text-xs text-gray-500">
                  <span class="font-medium">Date:</span> {{ formatDate(user.deactivated_at) }}
                </div>
              </div>
              <span v-else-if="user.is_active" class="text-gray-400">-</span>
              <span v-else class="text-gray-400">-</span>
            </td>
            <td class="p-3 flex gap-2">
              <button v-if="!user.deleted_at && user.is_active" @click="openConfirm('deactivate', user)" class="px-3 py-1 rounded bg-yellow-100 text-yellow-800 font-medium hover:bg-yellow-200 border border-yellow-200 transition">Désactiver</button>
              <button v-if="!user.deleted_at && !user.is_active" @click="openConfirm('activate', user)" class="px-3 py-1 rounded bg-green-100 text-green-800 font-medium hover:bg-green-200 border border-green-200 transition">Réactiver</button>
              <button v-if="!user.deleted_at" @click="openConfirm('delete', user)" class="px-3 py-1 rounded bg-red-100 text-red-800 font-medium hover:bg-red-200 border border-red-200 transition">Supprimer</button>
              <button v-if="user.deleted_at" @click="openConfirm('restore', user)" class="px-3 py-1 rounded bg-blue-100 text-blue-800 font-medium hover:bg-blue-200 border border-blue-200 transition">Restaurer</button>
            </td>
          </tr>
          <tr v-if="filteredUsers.length === 0">
            <td colspan="6" class="text-center text-gray-400 py-6">Aucun utilisateur trouvé.</td>
          </tr>
        </tbody>
      </table>
    </div>
    <div v-if="error" class="text-red-600 mt-4">{{ error }}</div>

    <!-- Modale de confirmation -->
    <div v-if="showModal" class="fixed inset-0 z-70 flex items-center justify-center bg-transparent backdrop-blur-sm" @click.self="showModal = false">
      <div class="bg-white rounded-lg shadow-lg p-8 max-w-md w-full animate-fade-in">
        <h2 class="text-lg font-bold mb-4 text-purple-700">Confirmation</h2>
        
        <!-- Champ motif de désactivation -->
        <div v-if="modalAction === 'deactivate'" class="mb-4">
          <label class="block text-sm font-semibold mb-2 text-gray-700">Motif de désactivation *</label>
          <textarea 
            v-model="deactivationReason" 
            placeholder="Expliquez pourquoi ce compte est désactivé..."
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 resize-none"
            rows="3"
            maxlength="1000"
          ></textarea>
          <div class="text-xs text-gray-500 mt-1">{{ deactivationReason.length }}/1000 caractères</div>
        </div>
        
        <p class="mb-6">
          <template v-if="modalAction === 'activate'">
            Voulez-vous vraiment réactiver le compte <span class="font-semibold">{{ modalUser?.name }} ({{ modalUser?.email }})</span> ?
          </template>
          <template v-else-if="modalAction === 'deactivate'">
            Voulez-vous vraiment désactiver le compte <span class="font-semibold">{{ modalUser?.name }} ({{ modalUser?.email }})</span> ?
          </template>
          <template v-else-if="modalAction === 'delete'">
            Voulez-vous vraiment supprimer le compte <span class="font-semibold">{{ modalUser?.name }} ({{ modalUser?.email }})</span> ? Cette action est irréversible.
          </template>
          <template v-else-if="modalAction === 'restore'">
            Voulez-vous vraiment restaurer le compte <span class="font-semibold">{{ modalUser?.name }} ({{ modalUser?.email }})</span> ?
          </template>
        </p>
        
        <div class="flex justify-end gap-3">
          <button @click="closeModal" class="px-4 py-2 rounded bg-gray-100 text-gray-700 font-medium hover:bg-gray-200 border border-gray-200 transition">Annuler</button>
          <button 
            @click="confirmAction" 
            :disabled="modalAction === 'deactivate' && !deactivationReason.trim()"
            :class="confirmBtnClass" 
            class="px-4 py-2 rounded font-medium border transition disabled:opacity-50 disabled:cursor-not-allowed"
          >
            {{ confirmBtnText }}
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import api from '@/plugins/axios';
import { useToast } from 'vue-toastification';

const users = ref([]);
const role = ref('');
const search = ref('');
const error = ref('');
const searchTimeout = ref(null);

const showModal = ref(false);
const modalAction = ref('');
const modalUser = ref(null);
const deactivationReason = ref('');
const toast = useToast();

const openConfirm = (action, user) => {
  modalAction.value = action;
  modalUser.value = user;
  showModal.value = true;
};
const closeModal = () => {
  showModal.value = false;
  modalAction.value = '';
  modalUser.value = null;
  deactivationReason.value = '';
};
const confirmBtnText = computed(() => {
  switch (modalAction.value) {
    case 'activate': return 'Réactiver';
    case 'deactivate': return 'Désactiver';
    case 'delete': return 'Supprimer';
    case 'restore': return 'Restaurer';
    default: return '';
  }
});
const confirmBtnClass = computed(() => {
  switch (modalAction.value) {
    case 'activate': return 'bg-green-600 hover:bg-green-700 text-white';
    case 'deactivate': return 'bg-yellow-500 hover:bg-yellow-600 text-white';
    case 'delete': return 'bg-red-600 hover:bg-red-700 text-white';
    case 'restore': return 'bg-blue-600 hover:bg-blue-700 text-white';
    default: return '';
  }
});
const confirmAction = async () => {
  if (!modalUser.value) return;
  try {
    if (modalAction.value === 'activate') {
      await api.patch(`/users/${modalUser.value.id}/activate`);
      toast.success('Compte réactivé avec succès !');
    } else if (modalAction.value === 'deactivate') {
      await api.patch(`/users/${modalUser.value.id}/deactivate`, { 
        deactivation_reason: deactivationReason.value 
      });
      toast.success('Compte désactivé avec succès !');
    } else if (modalAction.value === 'delete') {
      await api.delete(`/users/${modalUser.value.id}`);
      toast.success('Compte supprimé avec succès !');
    } else if (modalAction.value === 'restore') {
      await api.patch(`/users/${modalUser.value.id}/restore`);
      toast.success('Compte restauré avec succès !');
    }
    fetchUsers();
    closeModal();
  } catch (e) {
    error.value = e.response?.data?.message || 'Erreur lors de l’action.';
    toast.error(error.value);
    closeModal();
  }
};

const fetchUsers = async () => {
  try {
    const params = {};
    if (role.value) params.role = role.value;
    const res = await api.get('/users', { params });
    users.value = res.data;
  } catch (e) {
    error.value = e.response?.data?.message || "Erreur lors du chargement des utilisateurs.";
  }
};

const filteredUsers = computed(() => {
  if (!search.value.trim()) return users.value;
  
  const searchTerms = search.value.toLowerCase().trim().split(' ').filter(term => term.length > 0);
  
  return users.value.filter(user => {
    const userText = [
      user.name || '',
      user.email || '',
      user.phone || '',
      user.role || ''
    ].join(' ').toLowerCase();
    
    // Recherche par mots-clés multiples
    return searchTerms.every(term => userText.includes(term));
  });
});

// Fonction de recherche avec debounce
const handleSearch = () => {
  if (searchTimeout.value) {
    clearTimeout(searchTimeout.value);
  }
  searchTimeout.value = setTimeout(() => {
    // La recherche se fait automatiquement via computed
  }, 300);
};

const formatDate = (timestamp) => {
  if (!timestamp) return '-';
  const date = new Date(timestamp);
  return date.toLocaleDateString('fr-FR', { month: 'numeric', day: 'numeric', hour: 'numeric', minute: 'numeric' });
};

onMounted(fetchUsers);
</script>

<style scoped>
@keyframes fade-in {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}
.animate-fade-in {
  animation: fade-in 0.2s ease;
}
</style> 