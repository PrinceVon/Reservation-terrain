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
      <input v-model="search" @input="fetchUsers" type="text" placeholder="Recherche nom ou email" class="border rounded px-3 py-2 w-64" />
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
      <div class="bg-white rounded-lg shadow-lg p-8 max-w-sm w-full animate-fade-in">
        <h2 class="text-lg font-bold mb-4 text-purple-700">Confirmation</h2>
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
          <button @click="confirmAction" :class="confirmBtnClass" class="px-4 py-2 rounded font-medium border transition">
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

const showModal = ref(false);
const modalAction = ref('');
const modalUser = ref(null);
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
      await api.patch(`/users/${modalUser.value.id}/deactivate`);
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
  if (!search.value) return users.value;
  const s = search.value.toLowerCase();
  return users.value.filter(u =>
    u.name?.toLowerCase().includes(s) ||
    u.email?.toLowerCase().includes(s)
  );
});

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