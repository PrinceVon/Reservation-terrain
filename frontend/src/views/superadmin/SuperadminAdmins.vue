<template>
  <div class="p-4 md:p-8">
    <div class="flex items-center justify-between mb-6">
      <h1 class="text-2xl font-bold text-purple-700">Gestion des Admins Locaux</h1>
      <button @click="openForm()" class="bg-purple-700 text-white px-4 py-2 rounded font-bold hover:bg-purple-800 transition">Ajouter un admin</button>
    </div>
    <div v-if="loading" class="text-center py-8 text-gray-900 text-lg font-semibold">Chargement...</div>
    <div v-else>
      <div v-if="admins.length === 0" class="text-gray-700">Aucun admin local pour l'instant.</div>
      <div v-else class="overflow-x-auto">
        <table class="min-w-full bg-white rounded shadow">
          <thead>
            <tr class="bg-purple-100 text-purple-800">
              <th class="px-4 py-2">Nom</th>
              <th class="px-4 py-2">Email</th>
              <th class="px-4 py-2">Localité</th>
              <th class="px-4 py-2">Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="admin in admins" :key="admin.id" class="border-b">
              <td class="px-4 py-2">{{ admin.name }}</td>
              <td class="px-4 py-2">{{ admin.email }}</td>
              <td class="px-4 py-2">{{ admin.location?.name || '-' }}</td>
              <td class="px-4 py-2 flex gap-2">
                <button @click="openForm(admin)" class="bg-yellow-500 text-white px-3 py-1 rounded font-bold hover:bg-yellow-600 transition">Éditer</button>
                <button @click="confirmDeleteAdmin(admin.id, admin)" class="bg-red-600 text-white px-3 py-1 rounded font-bold hover:bg-red-700 transition">Supprimer</button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
    <!-- Modal formulaire -->
    <div v-if="showForm" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-40">
      <div class="bg-white rounded shadow-lg w-full max-w-lg p-6 relative">
        <button @click="closeForm" class="absolute top-2 right-2 text-gray-500 hover:text-red-600 text-2xl">&times;</button>
        <h2 class="text-xl font-bold mb-4 text-purple-700">{{ editingAdmin ? 'Éditer l\'admin' : 'Ajouter un admin' }}</h2>
        <form @submit.prevent="submitForm">
          <div class="mb-3">
            <label class="block font-semibold mb-1">Nom</label>
            <input v-model="form.name" type="text" class="w-full border rounded px-3 py-2" required />
          </div>
          <div class="mb-3">
            <label class="block font-semibold mb-1">Email</label>
            <input v-model="form.email" type="email" class="w-full border rounded px-3 py-2" required />
          </div>
          <div class="mb-3">
            <label class="block font-semibold mb-1">Localité</label>
            <select v-model="form.location_id" class="w-full border rounded px-3 py-2" required>
              <option v-for="loc in locations" :key="loc.id" :value="loc.id">{{ loc.name }}</option>
            </select>
          </div>
          <div class="mb-3" v-if="!editingAdmin">
            <label class="block font-semibold mb-1">Mot de passe</label>
            <input v-model="form.password" type="password" class="w-full border rounded px-3 py-2" required />
          </div>
          <div class="mb-3" v-if="editingAdmin">
            <label class="block font-semibold mb-1">Nouveau mot de passe (laisser vide pour ne pas changer)</label>
            <input v-model="form.password" type="password" class="w-full border rounded px-3 py-2" />
          </div>
          <div class="mt-6 flex justify-end gap-2">
            <button type="button" @click="closeForm" class="px-4 py-2 rounded bg-gray-200 text-gray-700 font-bold hover:bg-gray-300">Annuler</button>
            <button type="submit" class="px-4 py-2 rounded bg-purple-700 text-white font-bold hover:bg-purple-800">{{ editingAdmin ? 'Enregistrer' : 'Ajouter' }}</button>
          </div>
        </form>
      </div>
    </div>
    <!-- Modal confirmation suppression -->
    <div v-if="showDeleteModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-40">
      <div class="bg-white rounded shadow-lg p-6 max-w-sm w-full">
        <h2 class="text-lg font-bold mb-4 text-red-700">Confirmer la suppression</h2>
        <p class="mb-6">Voulez-vous vraiment supprimer l'admin <span class="font-semibold">{{ adminToDelete?.name }} ({{ adminToDelete?.email }})</span> ? Cette action est irréversible.</p>
        <div class="flex justify-end gap-2">
          <button @click="showDeleteModal = false" class="px-4 py-2 rounded bg-gray-200 text-gray-700 font-bold hover:bg-gray-300">Annuler</button>
          <button @click="deleteAdmin(deleteAdminId)" class="px-4 py-2 rounded bg-red-600 text-white font-bold hover:bg-red-700">Supprimer</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue';
import api from '@/plugins/axios';
import { useToast } from 'vue-toastification';

const admins = ref([]);
const locations = ref([]);
const loading = ref(true);
const showForm = ref(false);
const editingAdmin = ref(null);
const form = reactive({
  name: '',
  email: '',
  location_id: '',
  password: '',
});

const showDeleteModal = ref(false);
const deleteAdminId = ref(null);
const adminToDelete = ref(null);
const toast = useToast();

function resetForm() {
  form.name = '';
  form.email = '';
  form.location_id = '';
  form.password = '';
  editingAdmin.value = null;
}

function openForm(admin = null) {
  fetchLocations();
  showForm.value = true;
  if (admin) {
    editingAdmin.value = admin;
    form.name = admin.name;
    form.email = admin.email;
    form.location_id = admin.location_id;
    form.password = '';
  } else {
    resetForm();
  }
}
function closeForm() {
  showForm.value = false;
  resetForm();
}

async function fetchAdmins() {
  loading.value = true;
  try {
    const res = await api.get('/admins');
    admins.value = res.data;
  } finally {
    loading.value = false;
  }
}
async function fetchLocations() {
  const res = await api.get('/locations');
  locations.value = res.data;
}

async function submitForm() {
  try {
    if (editingAdmin.value) {
      await api.put(`/admins/${editingAdmin.value.id}`, { ...form });
      toast.success('Admin modifié avec succès !');
    } else {
      await api.post('/admins', { ...form, role: 'admin' });
      toast.success('Admin ajouté avec succès !');
    }
    closeForm();
    fetchAdmins();
  } catch (e) {
    toast.error(e.response?.data?.message || 'Erreur lors de la sauvegarde.');
  }
}

function confirmDeleteAdmin(id, admin) {
  deleteAdminId.value = id;
  adminToDelete.value = admin;
  showDeleteModal.value = true;
}
async function deleteAdmin(id) {
  try {
    await api.delete(`/admins/${id}`);
    toast.success('Admin supprimé avec succès !');
    fetchAdmins();
  } finally {
    showDeleteModal.value = false;
    deleteAdminId.value = null;
    adminToDelete.value = null;
  }
}

onMounted(() => {
  fetchAdmins();
  fetchLocations();
});
</script> 