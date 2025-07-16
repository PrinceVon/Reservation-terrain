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

<template>
  <div class="bg-gradient-to-br from-blue-600 via-green-400 to-blue-100 min-h-screen flex flex-col">
    <!-- Hero Section -->
    <section class="relative flex flex-col items-center justify-center text-center py-20 w-full px-0">
      <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1200&q=80')] bg-cover bg-center opacity-30 blur-sm w-full h-full"></div>
      <div class="relative z-10 w-full px-4 md:px-12">
        <h1 class="text-4xl md:text-6xl font-extrabold text-green-800 drop-shadow mb-4">FIVE CITY SPORTS</h1>
        <p class="text-lg md:text-2xl text-gray-900 font-semibold mb-8 drop-shadow">La plateforme n°1 de réservation de terrains de sport au Togo</p>
        <router-link to="/terrains" class="inline-block px-10 py-4 bg-green-600 text-white font-semibold rounded-lg shadow hover:bg-green-700 transition text-lg">Réservez votre terrain</router-link>
      </div>
    </section>

    <!-- Terrains Section -->
    <section class="w-full px-0 py-12 bg-white">
      <div class="max-w-6xl mx-auto px-4">
        <h2 class="text-2xl font-bold mb-8 text-green-800">Terrains disponibles</h2>
        <div v-if="loading" class="text-center py-10 text-gray-700 text-lg">Chargement...</div>
        <div v-else-if="terrains.length === 0" class="text-center py-10 text-gray-500 text-lg">Aucun terrain trouvé.</div>
        <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
          <div v-for="terrain in terrains" :key="terrain.id" class="bg-gray-50 rounded shadow p-6 flex flex-col">
            <img :src="terrain.image || defaultImage" alt="Photo du terrain" class="rounded-lg mb-4 h-40 object-cover w-full" />
            <h3 class="text-xl font-bold mb-2 text-gray-900">{{ terrain.name }}</h3>
            <div class="text-gray-700 mb-1 font-semibold">{{ terrain.location?.name }}</div>
            <div class="text-gray-800 mb-2">{{ terrain.description }}</div>
            <div class="mb-2 text-gray-900">
              <span class="font-semibold">Prix jour :</span> {{ terrain.day_price }} FCFA<br />
              <span class="font-semibold">Prix nuit :</span> {{ terrain.night_price }} FCFA
            </div>
            <router-link :to="`/terrains/${terrain.id}`" class="mt-auto inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">Voir détail</router-link>
          </div>
        </div>
      </div>
    </section>

    <!-- Comment ça marche -->
    <section class="bg-white py-12 w-full px-0">
      <h2 class="text-2xl font-bold text-center mb-10 text-green-800">Comment ça marche ?</h2>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-8 w-full px-4 md:px-12">
        <div class="flex flex-col items-center">
          <div class="bg-blue-100 rounded-full p-4 mb-4">
            <svg class="w-10 h-10 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
          </div>
          <h3 class="font-bold mb-2 text-gray-900 text-lg">1. Recherchez</h3>
          <p class="text-gray-700 text-center text-base">Trouvez un terrain près de chez vous selon le sport, la localité ou la date.</p>
        </div>
        <div class="flex flex-col items-center">
          <div class="bg-green-100 rounded-full p-4 mb-4">
            <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
          </div>
          <h3 class="font-bold mb-2 text-gray-900 text-lg">2. Réservez</h3>
          <p class="text-gray-700 text-center text-base">Choisissez votre créneau, négociez si besoin, et réservez en ligne.</p>
        </div>
        <div class="flex flex-col items-center">
          <div class="bg-yellow-100 rounded-full p-4 mb-4">
            <svg class="w-10 h-10 text-yellow-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2h5" /></svg>
          </div>
          <h3 class="font-bold mb-2 text-gray-900 text-lg">3. Jouez !</h3>
          <p class="text-gray-700 text-center text-base">Rendez-vous sur place, profitez de votre match et laissez un avis.</p>
        </div>
      </div>
    </section>

    <!-- Sports populaires -->
     <!--
    <section class="py-12 bg-gradient-to-r from-green-100 to-blue-50 w-full px-0">
      <h2 class="text-2xl font-bold text-center mb-10 text-gray-800">Nos sports populaires</h2>
      <div class="flex flex-wrap justify-center gap-8 w-full px-4 md:px-12">
        <div class="flex flex-col items-center">
          <img src="https://cdn-icons-png.flaticon.com/512/861/861512.png" alt="Football" class="w-16 h-16 mb-2" />
          <span class="font-semibold">Football</span>
        </div>
        <div class="flex flex-col items-center">
          <img src="https://cdn-icons-png.flaticon.com/512/861/861511.png" alt="Basket" class="w-16 h-16 mb-2" />
          <span class="font-semibold">Basket</span>
        </div>
        <div class="flex flex-col items-center">
          <img src="https://cdn-icons-png.flaticon.com/512/861/861510.png" alt="Tennis" class="w-16 h-16 mb-2" />
          <span class="font-semibold">Tennis</span>
        </div>
        <div class="flex flex-col items-center">
          <img src="https://cdn-icons-png.flaticon.com/512/861/861513.png" alt="Volley" class="w-16 h-16 mb-2" />
          <span class="font-semibold">Volley</span>
        </div>
      </div>
    </section>
    -->

    <!-- Témoignages -->
    <section class="bg-white py-12 w-full px-0">
      <h2 class="text-2xl font-bold text-center mb-10 text-gray-800">Ils nous font confiance</h2>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-8 w-full px-4 md:px-12">
        <div class="bg-blue-50 rounded-lg p-6 shadow flex flex-col items-center">
          <p class="text-gray-700 italic mb-4">“Super pratique, j’ai réservé un terrain de foot en 2 minutes !”</p>
          <span class="font-semibold text-blue-700">— Kossi, Lomé</span>
        </div>
        <div class="bg-green-50 rounded-lg p-6 shadow flex flex-col items-center">
          <p class="text-gray-700 italic mb-4">“Tarifs clairs, paiement facile, je recommande à tous les sportifs.”</p>
          <span class="font-semibold text-green-700">— Afi, Kara</span>
        </div>
      </div>
    </section>

    <!-- Footer -->
    <footer class="py-6 text-center text-gray-600 bg-gradient-to-r from-blue-50 to-green-100 mt-auto w-full">
      © 2025 FIVE CITY SPORTS — Réservation de terrains au Togo
    </footer>
  </div>
</template>
