<template>
  <div class="max-w-6xl mx-auto py-10 px-4">
    <h1 class="text-3xl font-bold mb-8">Terrains disponibles</h1>
    <div v-if="loading" class="text-center py-10">Chargement...</div>
    <div v-else-if="terrains.length === 0" class="text-center py-10 text-gray-500">Aucun terrain trouvé.</div>
    <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
      <div v-for="terrain in terrains" :key="terrain.id" class="bg-white rounded shadow p-6 flex flex-col">
        <img :src="terrain.image || defaultImage" alt="Photo du terrain" class="rounded-lg mb-4 h-40 object-cover w-full" />
        <h2 class="text-xl font-bold mb-2">{{ terrain.name }}</h2>
        <div class="text-gray-600 mb-1">{{ terrain.location?.name }}</div>
        <div class="text-gray-700 mb-2">{{ terrain.description }}</div>
        <div class="mb-2">
          <span class="font-semibold">Prix jour :</span> {{ terrain.day_price }} FCFA<br />
          <span class="font-semibold">Prix nuit :</span> {{ terrain.night_price }} FCFA
        </div>
        <router-link :to="`/terrains/${terrain.id}`" class="mt-auto inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">Voir détail</router-link>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import api from '@/plugins/axios';

const terrains = ref([]);
const loading = ref(true);
const defaultImage = 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=600&q=80';

onMounted(async () => {
  try {
    const res = await api.get('/terrains');
    terrains.value = res.data.data || res.data;
    // Associer la première image si disponible
    terrains.value.forEach(t => {
      t.image = t.images?.[0]?.path || defaultImage;
    });
  } catch (e) {
    terrains.value = [];
  } finally {
    loading.value = false;
  }
});
</script> 