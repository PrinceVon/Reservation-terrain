<template>
  <div class="p-8 max-w-6xl mx-auto">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
      <h1 class="text-2xl font-bold text-purple-700">Gestion des Terrains (Superadmin)</h1>
      <div class="flex items-center gap-3">
        <label class="text-sm font-semibold text-gray-700">Localité</label>
        <select v-model="selectedLocationId" @change="onChangeLocation" class="border rounded px-3 py-2 text-sm">
          <option value="" class="bg-white text-blue-900">Toutes</option>
          <option v-for="loc in locations" :key="loc.id" :value="loc.id" class="bg-white text-blue-900">{{ loc.name }}</option>
        </select>
        <button @click="openForm()" class="bg-purple-700 text-white px-4 py-2 rounded font-bold hover:bg-purple-800 transition">Ajouter un terrain</button>
      </div>
    </div>
    <div class="overflow-x-auto rounded-lg shadow mb-8">
      <table class="w-full min-w-[1000px] border border-gray-200 bg-white">
        <thead>
          <tr class="bg-gray-50">
            <th class="p-3 text-left">Nom</th>
            <th class="p-3 text-left">Localité</th>
            <th class="p-3 text-left">Tarif jour</th>
            <th class="p-3 text-left">Tarif nuit</th>
            <th class="p-3 text-left">Disponibilité</th>
            <th class="p-3 text-left">Images</th>
            <th class="p-3 text-left">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="terrain in terrains" :key="terrain.id" class="hover:bg-purple-50 transition">
            <td class="p-3 font-semibold">{{ terrain.name }}</td>
            <td class="p-3">{{ terrain.location?.name }}</td>
            <td class="p-3">{{ terrain.day_price.toLocaleString() }} FCFA</td>
            <td class="p-3">{{ terrain.night_price.toLocaleString() }} FCFA</td>
            <td class="p-3">
              <div class="flex items-center gap-3">
                <label class="inline-flex items-center cursor-pointer select-none">
                  <input type="checkbox" class="sr-only" :checked="terrain.is_available" @change="onToggleAvailability(terrain, $event.target.checked)" />
                  <span class="w-10 h-5 flex items-center bg-gray-300 rounded-full p-1 duration-300" :class="terrain.is_available ? 'bg-green-500' : 'bg-gray-300'">
                    <span class="bg-white w-4 h-4 rounded-full shadow transform duration-300" :class="terrain.is_available ? 'translate-x-5' : ''"></span>
                  </span>
                </label>
                <span :class="terrain.is_available ? 'text-green-700' : 'text-red-600'" class="text-sm font-semibold">
                  {{ terrain.is_available ? 'Disponible' : 'Indisponible' }}
                </span>
              </div>
            </td>
            <td class="p-3">
              <div v-if="terrain.images_urls && terrain.images_urls.length">
                <div class="flex gap-2 items-center">
                  <img v-for="(img, idx) in terrain.images_urls.slice(0,2)" :key="idx" :src="img" class="w-14 h-14 object-cover rounded shadow" />
                  <span v-if="terrain.images_urls.length > 2" class="text-xs text-gray-500">+{{ terrain.images_urls.length - 2 }}</span>
                </div>
              </div>
              <div v-else class="text-gray-400 italic">Aucune image</div>
            </td>
            <td class="p-3 flex gap-2">
              <button @click="openForm(terrain)" class="px-3 py-1 rounded bg-yellow-100 text-yellow-800 font-medium hover:bg-yellow-200 border border-yellow-200 transition">Éditer</button>
              <button @click="confirmDelete(terrain)" class="px-3 py-1 rounded bg-red-100 text-red-800 font-medium hover:bg-red-200 border border-red-200 transition">Supprimer</button>
            </td>
          </tr>
          <tr v-if="terrains.length === 0">
            <td colspan="6" class="text-center text-gray-400 py-6">Aucun terrain enregistré.</td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Modal formulaire -->
    <div v-if="showForm" class="fixed inset-0 z-70 flex items-center justify-center bg-transparent backdrop-blur-sm p-4" @click.self="closeForm">
      <div class="bg-white rounded shadow-lg w-full max-w-lg max-h-[90vh] flex flex-col">
        <div class="p-6 border-b border-gray-200 flex-shrink-0">
          <button @click="closeForm" class="absolute top-2 right-2 text-gray-500 hover:text-red-600 text-2xl">&times;</button>
          <h2 class="text-xl font-bold text-purple-700">{{ editingTerrain ? 'Éditer le terrain' : 'Ajouter un terrain' }}</h2>
        </div>
        <div class="p-6 overflow-y-auto flex-1">
          <form @submit.prevent="submitForm">
            <div class="mb-3">
              <label class="block font-semibold mb-1">Nom</label>
              <input v-model="form.name" type="text" class="w-full border rounded px-3 py-2" required />
            </div>
            <div class="mb-3">
              <label class="block font-semibold mb-1">Description</label>
              <textarea v-model="form.description" class="w-full border rounded px-3 py-2" required></textarea>
            </div>
            <div class="mb-3">
              <label class="block font-semibold mb-1">Localité</label>
              <select v-model="form.location_id" class="w-full border rounded px-3 py-2" required>
                <option v-for="loc in locations" :key="loc.id" :value="loc.id">{{ loc.name }}</option>
              </select>
            </div>
            <div class="mb-3 flex gap-4">
              <div class="flex-1">
                <label class="block font-semibold mb-1">Tarif jour (FCFA)</label>
                <input v-model.number="form.day_price" type="number" min="0" class="w-full border rounded px-3 py-2" required />
              </div>
              <div class="flex-1">
                <label class="block font-semibold mb-1">Tarif nuit (FCFA)</label>
                <input v-model.number="form.night_price" type="number" min="0" class="w-full border rounded px-3 py-2" required />
              </div>
            </div>
            <div class="mb-3">
              <label class="block font-semibold mb-1">Ajouter des photos</label>
              <input type="file" multiple @change="handlePhotoUpload" class="w-full" />
              <div class="flex gap-2 mt-2">
                <img v-for="(photo, idx) in form.photosPreview" :key="idx" :src="photo" class="w-16 h-16 object-cover rounded" />
              </div>
            </div>
            
            <!-- Section pour les photos existantes lors de l'édition -->
            <div v-if="editingTerrain && editingTerrain.images_urls && editingTerrain.images_urls.length > 0" class="mb-3">
              <label class="block font-semibold mb-1">Photos existantes</label>
              <div class="grid grid-cols-4 gap-2">
                <div v-for="(image, idx) in editingTerrain.images_urls" :key="idx" class="relative group">
                  <img :src="image" class="w-16 h-16 object-cover rounded border-2 border-gray-200" />
                  <button
                    type="button"
                    @click.prevent.stop="deleteExistingImage(idx, image)"
                    class="absolute -top-1 -right-1 bg-red-500 text-white rounded-full w-5 h-5 flex items-center justify-center text-xs hover:bg-red-600 transition-colors duration-200"
                    title="Supprimer cette photo"
                  >
                    ×
                  </button>
                </div>
              </div>
              <p class="text-xs text-gray-500 mt-1">Cliquez sur la croix rouge pour supprimer une photo</p>
            </div>
          </form>
        </div>
        <div class="p-6 border-t border-gray-200 flex-shrink-0">
          <div class="flex justify-end gap-2">
            <button type="button" @click="closeForm" class="px-4 py-2 rounded bg-gray-200 text-gray-700 font-bold hover:bg-gray-300">Annuler</button>
            <button @click="submitForm" class="px-4 py-2 rounded bg-purple-600 text-white font-bold hover:bg-purple-700">{{ editingTerrain ? 'Enregistrer' : 'Ajouter' }}</button>
          </div>
        </div>
      </div>
    </div>
    <!-- Modal confirmation suppression -->
    <div v-if="showDeleteModal" class="fixed inset-0 z-70 flex items-center justify-center bg-transparent backdrop-blur-sm" @click.self="showDeleteModal = false">
      <div class="bg-white rounded shadow-lg p-6 max-w-sm w-full">
        <h2 class="text-lg font-bold mb-4 text-red-700">Confirmer la suppression</h2>
        <p class="mb-6">Voulez-vous vraiment supprimer ce terrain ? Cette action est irréversible.</p>
        <div class="flex justify-end gap-2">
          <button @click="showDeleteModal = false" class="px-4 py-2 rounded bg-gray-200 text-gray-700 font-bold hover:bg-gray-300">Annuler</button>
          <button @click="deleteTerrain(deleteTerrainId)" class="px-4 py-2 rounded bg-red-600 text-white font-bold hover:bg-red-700">Supprimer</button>
        </div>
      </div>
    </div>
    <!-- Modal confirmation suppression image -->
    <div v-if="showImageDeleteModal" class="fixed inset-0 z-70 flex items-center justify-center bg-transparent backdrop-blur-sm" @click.self="showImageDeleteModal = false">
      <div class="bg-white rounded shadow-lg p-6 max-w-sm w-full">
        <h2 class="text-lg font-bold mb-4 text-red-700">Confirmer la suppression</h2>
        <p class="mb-6">Voulez-vous vraiment supprimer cette image ? Cette action est irréversible.</p>
        <div class="flex justify-end gap-2">
          <button @click="showImageDeleteModal = false" class="px-4 py-2 rounded bg-gray-200 text-gray-700 font-bold hover:bg-gray-300">Annuler</button>
          <button @click="deleteImage(deleteImageTerrainId, deleteImageUrl)" class="px-4 py-2 rounded bg-red-600 text-white font-bold hover:bg-red-700">Supprimer</button>
        </div>
      </div>
    </div>
  </div>
</template> 

<script setup>
import { ref, reactive, onMounted } from 'vue';
import api from '@/plugins/axios';
import { useToast } from 'vue-toastification';

const terrains = ref([]);
const locations = ref([]);
const selectedLocationId = ref('');
const showForm = ref(false);
const editingTerrain = ref(null);
const form = reactive({
  name: '',
  description: '',
  location_id: '',
  day_price: '',
  night_price: '',
  photos: [], // fichiers à uploader
  photosPreview: [], // aperçus des images
  images: [], // images existantes (pour édition)
});
const showDeleteModal = ref(false);
const terrainToDelete = ref(null);
const deleteTerrainId = ref(null);
const showImageDeleteModal = ref(false);
const imageToDelete = ref(null);
const toast = useToast();

const fetchTerrains = async () => {
  try {
    const params = { _t: Date.now(), onlyAvailable: false };
    if (selectedLocationId.value) {
      params.location_id = selectedLocationId.value;
    }
    const res = await api.get('/terrains', { params });
    terrains.value = res.data;
  } catch (error) {
    toast.error('Erreur lors du chargement des terrains.');
  }
};
const fetchLocations = async () => {
  const res = await api.get('/locations');
  locations.value = res.data;
};

const openForm = (terrain = null) => {
  showForm.value = true;
  editingTerrain.value = terrain;
  form.photos = [];
  form.photosPreview = [];
  if (terrain) {
    form.name = terrain.name;
    form.description = terrain.description;
    form.location_id = terrain.location_id;
    form.day_price = terrain.day_price;
    form.night_price = terrain.night_price;
    form.images = (terrain.images || []).map(img => ({ id: img.id, url: img.path ? `/storage/${img.path}` : img.url }));
  } else {
    form.name = '';
    form.description = '';
    form.location_id = '';
    form.day_price = '';
    form.night_price = '';
    form.images = [];
  }
};
const closeForm = () => {
  showForm.value = false;
  editingTerrain.value = null;
  form.photos = [];
  form.photosPreview = [];
};
const handlePhotoUpload = (e) => {
  const files = Array.from(e.target.files);
  form.photos = files;
  form.photosPreview = files.map(f => URL.createObjectURL(f));
};
const removePreview = (idx) => {
  form.photos.splice(idx, 1);
  form.photosPreview.splice(idx, 1);
};
const removeImage = (img) => {
  imageToDelete.value = img;
  showImageDeleteModal.value = true;
};
const confirmRemoveImage = async () => {
  if (!imageToDelete.value) return;
  try {
    await api.delete(`/terrains/images/${imageToDelete.value.id}`);
    form.images = form.images.filter(i => i.id !== imageToDelete.value.id);
    toast.success('Image supprimée !');
    fetchTerrains();
  } catch (e) {
    toast.error('Erreur lors de la suppression de l’image.');
  } finally {
    showImageDeleteModal.value = false;
    imageToDelete.value = null;
  }
};
const cancelRemoveImage = () => {
  showImageDeleteModal.value = false;
  imageToDelete.value = null;
};

async function deleteExistingImage(idx, imageUrl) {
  if (!editingTerrain.value) return;
  
  try {
    // Trouver l'ID de l'image correspondante
    const image = editingTerrain.value.images?.find(img => 
      img.url === imageUrl || `/storage/${img.path}` === imageUrl
    );
    
    if (image) {
      // Supprimer l'image du serveur
      await api.delete(`/terrains/images/${image.id}`);
      
      // Supprimer l'image de la liste locale
      editingTerrain.value.images_urls.splice(idx, 1);
      editingTerrain.value.images = editingTerrain.value.images.filter(img => img.id !== image.id);
      
      toast.success('Photo supprimée avec succès !');
    } else {
      toast.error('Image non trouvée.');
    }
  } catch (e) {
    toast.error('Erreur lors de la suppression de la photo.');
  }
}

function onChangeLocation() {
  fetchTerrains();
}

async function onToggleAvailability(terrain, checked) {
  try {
    await api.post(`/terrains/${terrain.id}/availability`, { is_available: checked });
    terrain.is_available = checked;
    toast.success(`Terrain ${checked ? 'activé' : 'désactivé'} avec succès`);
  } catch (e) {
    toast.error('Erreur lors de la mise à jour de la disponibilité');
  }
}

const submitForm = async () => {
  const data = new FormData();
  data.append('name', form.name);
  data.append('description', form.description);
  data.append('location_id', form.location_id);
  data.append('day_price', form.day_price);
  data.append('night_price', form.night_price);
  form.photos.forEach(f => data.append('photos[]', f));
  
  try {
    if (editingTerrain.value) {
      await api.post(`/terrains/${editingTerrain.value.id}?_method=PUT`, data, { headers: { 'Content-Type': 'multipart/form-data' } });
      toast.success('Terrain modifié avec succès !');
    } else {
      await api.post('/terrains', data, { headers: { 'Content-Type': 'multipart/form-data' } });
      toast.success('Terrain ajouté avec succès !');
    }
    
    await fetchTerrains(); // Attendre le rechargement
    closeForm();
    
  } catch (e) {
    toast.error(e.response?.data?.message || 'Erreur lors de la sauvegarde.');
  }
};
const confirmDelete = (terrain) => {
  console.log('=== DEBUG SUPPRESSION SUPERADMIN ===');
  console.log('Terrain à supprimer:', terrain);
  console.log('ID du terrain:', terrain.id);
  
  if (!terrain || !terrain.id) {
    console.log('❌ Terrain ou ID invalide');
    toast.error('Terrain invalide.');
    return;
  }
  
  deleteTerrainId.value = terrain.id;
  terrainToDelete.value = terrain;
  showDeleteModal.value = true;
  console.log('✅ deleteTerrainId.value défini:', deleteTerrainId.value);
};
const deleteTerrain = async (id) => {
  console.log('=== DEBUG FONCTION DELETE SUPERADMIN ===');
  console.log('ID reçu:', id);
  console.log('deleteTerrainId.value:', deleteTerrainId.value);
  
  const terrainId = id || deleteTerrainId.value;
  console.log('ID final à supprimer:', terrainId);
  
  if (!terrainId || terrainId === 'undefined' || terrainId === undefined || terrainId === null) {
    console.log('❌ ID invalide dans deleteTerrain');
    toast.error('ID de terrain invalide.');
    showDeleteModal.value = false;
    deleteTerrainId.value = null;
    terrainToDelete.value = null;
    return;
  }
  
  try {
    console.log('🗑️ Suppression du terrain...');
    await api.delete(`/terrains/${terrainId}`);
    toast.success('Terrain supprimé avec succès !');
    
    console.log('🔄 Rechargement des terrains...');
    await fetchTerrains(); // Attendre le rechargement
    
  } catch (e) {
    console.error('❌ Erreur suppression:', e);
    const errorMessage = e.response?.data?.error || 'Erreur lors de la suppression.';
    toast.error(errorMessage);
  } finally {
    showDeleteModal.value = false;
    deleteTerrainId.value = null;
    terrainToDelete.value = null;
  }
};
onMounted(() => {
  fetchTerrains();
  fetchLocations();
});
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