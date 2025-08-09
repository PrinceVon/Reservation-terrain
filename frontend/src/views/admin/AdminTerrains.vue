<template>
  <div class="p-4 md:p-8">
    <div class="flex items-center justify-between mb-6">
      <h1 class="text-2xl font-bold text-green-700">Gestion des terrains</h1>
      <button @click="openForm()" class="bg-green-600 text-white px-4 py-2 rounded font-bold hover:bg-green-700 transition">Ajouter un terrain</button>
    </div>
    <div v-if="loading" class="text-center py-8 text-gray-900 text-lg font-semibold">Chargement...</div>
    <div v-else>
      <div class="overflow-x-auto rounded-lg shadow mb-6">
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
            <tr v-for="terrain in terrains" :key="terrain.id" class="hover:bg-green-50 transition">
              <td class="p-3 font-semibold">{{ terrain.name }}</td>
              <td class="p-3">{{ terrain.location?.name }}</td>
              <td class="p-3">{{ terrain.day_price.toLocaleString() }} FCFA</td>
              <td class="p-3">{{ terrain.night_price.toLocaleString() }} FCFA</td>
              <td class="p-3">
                <div class="flex items-center gap-2">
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
                <button @click="confirmDeleteTerrain(terrain.id)" class="px-3 py-1 rounded bg-red-100 text-red-800 font-medium hover:bg-red-200 border border-red-200 transition">Supprimer</button>
              </td>
            </tr>
            <tr v-if="terrains.length === 0">
              <td colspan="7" class="text-center text-gray-400 py-6">Aucun terrain pour l'instant.</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
    <!-- Modal formulaire -->
    <div v-if="showForm" class="fixed inset-0 z-70 flex items-center justify-center bg-transparent backdrop-blur-sm p-4" @click.self="closeForm">
      <div class="bg-white rounded shadow-lg w-full max-w-lg max-h-[90vh] flex flex-col">
        <div class="p-6 border-b border-gray-200 flex-shrink-0">
          <button @click="closeForm" class="absolute top-2 right-2 text-gray-500 hover:text-red-600 text-2xl">&times;</button>
          <h2 class="text-xl font-bold text-green-700">{{ editingTerrain ? 'Éditer le terrain' : 'Ajouter un terrain' }}</h2>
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
            <button @click="submitForm" class="px-4 py-2 rounded bg-green-600 text-white font-bold hover:bg-green-700">{{ editingTerrain ? 'Enregistrer' : 'Ajouter' }}</button>
          </div>
        </div>
      </div>
    </div>
    <!-- Modal image agrandie -->
    <div v-if="showImageModal" class="fixed inset-0 z-70 flex items-center justify-center bg-transparent backdrop-blur-sm" @click.self="closeImageModal">
      <div class="relative max-w-2xl w-full">
        <button @click="closeImageModal" class="absolute top-2 right-2 text-white text-3xl">&times;</button>
        <Carousel :items-to-show="1" :wrap-around="true" v-model="imageModalIndex">
          <Slide v-for="(img, idx) in imageModalList" :key="idx">
            <img :src="img" class="w-full h-96 object-contain rounded" />
          </Slide>
        </Carousel>
        <div class="flex justify-between mt-2">
          <button @click="prevImage" class="text-white text-2xl">&#8592;</button>
          <button @click="nextImage" class="text-white text-2xl">&#8594;</button>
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
          <button @click="deleteTerrain()" class="px-4 py-2 rounded bg-red-600 text-white font-bold hover:bg-red-700" :disabled="!deleteTerrainId">Supprimer</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue';
import api from '@/plugins/axios';
import { Carousel, Slide } from 'vue3-carousel';
import 'vue3-carousel/dist/carousel.css';
import { useToast } from 'vue-toastification';

const terrains = ref([]);
const locations = ref([]);
const loading = ref(true);
const showForm = ref(false);
const editingTerrain = ref(null);
const form = reactive({
  name: '',
  description: '',
  location_id: '',
  day_price: 0,
  night_price: 0,
  is_available: true,
  photosPreview: []
});

const showImageModal = ref(false);
const showDeleteModal = ref(false);
const imageModalList = ref([]);
const imageModalIndex = ref(0);
const deleteTerrainId = ref(null);
const toast = useToast();

function openImageModal(photo, allPhotos) {
  const list = Array.isArray(allPhotos) && allPhotos.length ? allPhotos : [];
  imageModalList.value = list;
  imageModalIndex.value = list.indexOf(photo);
  showImageModal.value = true;
}
function closeImageModal() {
  showImageModal.value = false;
}
function prevImage() {
  if (imageModalIndex.value > 0) imageModalIndex.value--;
  else imageModalIndex.value = imageModalList.value.length - 1;
}
function nextImage() {
  if (imageModalIndex.value < imageModalList.value.length - 1) imageModalIndex.value++;
  else imageModalIndex.value = 0;
}

function resetForm() {
  form.name = '';
  form.description = '';
  form.location_id = '';
  form.day_price = 0;
  form.night_price = 0;
  form.photos = [];
  form.photosPreview = [];
  editingTerrain.value = null;
}

function openForm(terrain = null) {
  showForm.value = true;
  fetchLocations();
  if (terrain) {
    editingTerrain.value = terrain;
    form.name = terrain.name;
    form.description = terrain.description;
    form.location_id = terrain.location_id;
    form.day_price = terrain.day_price;
    form.night_price = terrain.night_price;
    form.is_available = terrain.is_available;
    form.photos = [];
    form.photosPreview = []; // On ne charge pas les images existantes ici, elles sont affichées dans la section séparée
  } else {
    resetForm();
  }
}
function closeForm() {
  showForm.value = false;
  resetForm();
}

function handlePhotoUpload(e) {
  const files = Array.from(e.target.files);
  form.photos = files;
  form.photosPreview = files.map(f => URL.createObjectURL(f));
}

async function fetchTerrains() {
  loading.value = true;
  try {
    const res = await api.get('/terrains', { params: { onlyAvailable: false } });
    terrains.value = res.data;
    console.log('Terrains chargés:', terrains.value); // Debug
  } finally {
    loading.value = false;
  }
}
async function fetchLocations() {
  const res = await api.get('/locations');
  locations.value = res.data;
}

async function submitForm() {
  const data = new FormData();
  data.append('name', form.name);
  data.append('description', form.description);
  data.append('location_id', form.location_id);
  data.append('day_price', form.day_price);
  data.append('night_price', form.night_price);
  data.append('is_available', form.is_available);
  form.photos.forEach((file, idx) => data.append('photos[]', file));
  try {
    if (editingTerrain.value) {
      data.append('_method', 'PUT');
      await api.post(`/terrains/${editingTerrain.value.id}`, data);
    } else {
      await api.post('/terrains', data);
    }
    closeForm();
    fetchTerrains();
    toast.success('Terrain sauvegardé avec succès !');
  } catch (e) {
    toast.error('Erreur lors de la sauvegarde du terrain.');
  }
}

function confirmDeleteTerrain(id) {
  console.log('=== DEBUG SUPPRESSION ===');
  console.log('ID reçu:', id);
  console.log('Type de ID:', typeof id);
  console.log('Terrains disponibles:', terrains.value.map(t => ({ id: t.id, name: t.name })));
  
  if (!id || id === 'undefined' || id === undefined) {
    console.log('❌ ID invalide détecté');
    toast.error('ID de terrain invalide.');
    return;
  }
  
  console.log('✅ ID valide, stockage dans deleteTerrainId');
  deleteTerrainId.value = id;
  console.log('deleteTerrainId.value après stockage:', deleteTerrainId.value);
  showDeleteModal.value = true;
}
async function deleteTerrain() {
  console.log('=== DEBUG FONCTION DELETE ===');
  console.log('deleteTerrainId.value:', deleteTerrainId.value);
  console.log('Type de deleteTerrainId.value:', typeof deleteTerrainId.value);
  
  const id = deleteTerrainId.value;
  console.log('ID à supprimer:', id);
  console.log('Type de ID:', typeof id);
  
  // Validation de l'ID
  if (!id || id === 'undefined' || id === undefined || id === null) {
    console.log('❌ ID invalide dans deleteTerrain');
    toast.error('ID de terrain invalide.');
    showDeleteModal.value = false;
    deleteTerrainId.value = null;
    return;
  }

  try {
    const response = await api.delete(`/terrains/${id}`);
    fetchTerrains();
    toast.success('Terrain supprimé avec succès !');
  } catch (e) {
    const errorMessage = e.response?.data?.error || 'Erreur lors de la suppression du terrain.';
    toast.error(errorMessage);
  } finally {
    showDeleteModal.value = false;
    deleteTerrainId.value = null;
  }
}
async function deleteImage(terrainId, photoUrl) {
  try {
    await api.delete(`/terrains/${terrainId}/photos`, { data: { url: photoUrl } });
    fetchTerrains();
    toast.success('Photo supprimée avec succès !');
  } catch (e) {
    toast.error('Erreur lors de la suppression de la photo.');
  }
}

async function deleteExistingImage(idx, imageUrl) {
  if (!editingTerrain.value) return;
  
  try {
    // Supprimer l'image du serveur
    await api.delete(`/terrains/${editingTerrain.value.id}/photos`, { 
      data: { url: imageUrl } 
    });
    
    // Supprimer l'image de la liste locale
    editingTerrain.value.images_urls.splice(idx, 1);
    
    toast.success('Photo supprimée avec succès !');
  } catch (e) {
    toast.error('Erreur lors de la suppression de la photo.');
  }
}

async function onToggleAvailability(terrain, checked) {
  try {
    await api.post(`/terrains/${terrain.id}/availability`, { is_available: checked });
    terrain.is_available = checked;
    toast.success(`Terrain ${checked ? 'activé' : 'désactivé'} avec succès`);
  } catch (e) {
    toast.error("Erreur lors de la mise à jour de la disponibilité");
  }
}

onMounted(() => {
  fetchTerrains();
  fetchLocations();
});
</script>

<style scoped>
/* Styles simples pour les cartes de terrain */
.bg-white {
  position: relative;
  z-index: 1;
}

.bg-white button {
  position: relative;
  z-index: 2;
}

/* S'assurer que les modales sont au-dessus de tout */
.fixed.inset-0.z-70 {
  z-index: 70 !important;
}

/* Styles pour les cartes de terrains */
.grid .bg-white {
  position: relative;
  z-index: 1;
}

.grid .bg-white:hover {
  z-index: 10;
}

/* S'assurer que les boutons d'action restent cliquables */
.grid .bg-white button {
  position: relative;
  z-index: 15;
}

/* Override pour les modales */
.fixed.inset-0 {
  z-index: 70 !important;
}

/* Les cartes ne doivent pas être masquées */
.grid .bg-white {
  position: relative;
  z-index: 1;
  background: white !important;
}
</style> 