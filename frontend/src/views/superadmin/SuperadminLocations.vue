<template>
  <div class="p-8 max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold text-purple-700 mb-8">Gestion des Localités (Superadmin)</h1>
    <div class="mb-8 flex items-center gap-4">
      <input v-model="newLocation" type="text" placeholder="Nouvelle localité"
        class="border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-purple-400 transition w-64 bg-white shadow-sm disabled:bg-gray-100" :disabled="loadingAdd" />
      <button @click="addLocation" :disabled="loadingAdd || !newLocation.trim()"
        class="bg-gradient-to-r from-purple-600 to-purple-400 text-white px-6 py-2 rounded-lg font-semibold shadow hover:from-purple-700 hover:to-purple-500 transition disabled:opacity-50 disabled:cursor-not-allowed">
        Ajouter
      </button>
    </div>
    <div class="overflow-x-auto rounded-lg shadow">
      <table class="w-full min-w-[400px] border border-gray-200 bg-white">
        <thead>
          <tr class="bg-gray-50">
            <th class="p-3 text-left font-semibold text-gray-700 w-12">#</th>
            <th class="p-3 text-left font-semibold text-gray-700">Nom</th>
            <th class="p-3 text-left font-semibold text-gray-700">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="(location, idx) in locations" :key="location.id" class="hover:bg-purple-50 transition">
            <td class="p-3 text-gray-500">{{ idx + 1 }}</td>
            <td class="p-3">
              <div v-if="editId !== location.id">{{ location.name }}</div>
              <div v-else>
                <input v-model="editName" type="text"
                  class="border border-gray-300 rounded px-2 py-1 focus:outline-none focus:ring-2 focus:ring-purple-300 transition w-48" />
              </div>
            </td>
            <td class="p-3">
              <div v-if="editId !== location.id" class="flex gap-2">
                <button @click="startEdit(location)" title="Modifier"
                  class="px-3 py-1 rounded bg-blue-50 text-blue-700 font-medium hover:bg-blue-100 border border-blue-200 transition">
                  Modifier
                </button>
                <button @click="confirmDelete(location)" title="Supprimer"
                  class="px-3 py-1 rounded bg-red-50 text-red-700 font-medium hover:bg-red-100 border border-red-200 transition">
                  Supprimer
                </button>
              </div>
              <div v-else class="flex gap-2">
                <button @click="saveEdit(location.id)" title="Enregistrer"
                  class="px-3 py-1 rounded bg-green-50 text-green-700 font-medium hover:bg-green-100 border border-green-200 transition">
                  Enregistrer
                </button>
                <button @click="cancelEdit" title="Annuler"
                  class="px-3 py-1 rounded bg-gray-50 text-gray-700 font-medium hover:bg-gray-100 border border-gray-200 transition">
                  Annuler
                </button>
              </div>
            </td>
          </tr>
          <tr v-if="locations.length === 0">
            <td colspan="3" class="text-center text-gray-400 py-6">Aucune localité enregistrée.</td>
          </tr>
        </tbody>
      </table>
    </div>
    <div v-if="error" class="text-red-600 mt-4">{{ error }}</div>

    <!-- Modale de confirmation de suppression -->
    <div v-if="showModal" class="fixed inset-0 z-70 flex items-center justify-center bg-transparent backdrop-blur-sm" @click.self="showModal = false">
      <div class="bg-white rounded-lg shadow-lg p-8 max-w-sm w-full animate-fade-in">
        <h2 class="text-lg font-bold mb-4 text-red-700">Confirmer la suppression</h2>
        <p class="mb-6">Voulez-vous vraiment supprimer la localité <span class="font-semibold">{{ locationToDelete?.name }}</span> ?</p>
        <div class="flex justify-end gap-3">
          <button @click="showModal = false"
            class="px-4 py-2 rounded bg-gray-100 text-gray-700 font-medium hover:bg-gray-200 border border-gray-200 transition">
            Annuler
          </button>
          <button @click="deleteLocation(locationToDelete.id)"
            class="px-4 py-2 rounded bg-red-600 text-white font-medium hover:bg-red-700 border border-red-600 transition">
            Supprimer
          </button>
        </div>
      </div>
    </div>
  </div>
</template> 

<script setup>
import { ref, onMounted } from 'vue';
import api from '@/plugins/axios';
import { useToast } from 'vue-toastification';

const locations = ref([]);
const newLocation = ref('');
const editId = ref(null);
const editName = ref('');
const error = ref('');
const loadingAdd = ref(false);
const showModal = ref(false);
const locationToDelete = ref(null);
const toast = useToast();

const fetchLocations = async () => {
  try {
    const res = await api.get('/locations');
    locations.value = res.data;
  } catch (e) {
    error.value = "Erreur lors du chargement des localités.";
  }
};

const addLocation = async () => {
  if (!newLocation.value.trim()) return;
  loadingAdd.value = true;
  try {
    const res = await api.post('/locations', { name: newLocation.value });
    locations.value.push(res.data);
    newLocation.value = '';
    error.value = '';
    toast.success('Localité ajoutée avec succès !');
  } catch (e) {
    error.value = e.response?.data?.message || "Erreur lors de l'ajout.";
    toast.error('Erreur lors de l\'ajout de la localité.');
  } finally {
    loadingAdd.value = false;
  }
};

const startEdit = (location) => {
  editId.value = location.id;
  editName.value = location.name;
  error.value = '';
};

const saveEdit = async (id) => {
  if (!editName.value.trim()) return;
  try {
    const res = await api.put(`/locations/${id}`, { name: editName.value });
    const idx = locations.value.findIndex(l => l.id === id);
    if (idx !== -1) locations.value[idx] = res.data;
    editId.value = null;
    editName.value = '';
    error.value = '';
    toast.success('Localité modifiée avec succès !');
  } catch (e) {
    error.value = e.response?.data?.message || "Erreur lors de la modification.";
    toast.error('Erreur lors de la modification de la localité.');
  }
};

const cancelEdit = () => {
  editId.value = null;
  editName.value = '';
  error.value = '';
};

const confirmDelete = (location) => {
  locationToDelete.value = location;
  showModal.value = true;
};

const deleteLocation = async (id) => {
  try {
    await api.delete(`/locations/${id}`);
    locations.value = locations.value.filter(l => l.id !== id);
    error.value = '';
    showModal.value = false;
    locationToDelete.value = null;
    toast.success('Localité supprimée avec succès !');
  } catch (e) {
    error.value = e.response?.data?.message || "Erreur lors de la suppression.";
    showModal.value = false;
    locationToDelete.value = null;
    toast.error('Erreur lors de la suppression de la localité.');
  }
};

onMounted(fetchLocations);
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