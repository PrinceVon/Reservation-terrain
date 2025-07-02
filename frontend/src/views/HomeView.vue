<script setup>
</script>

<template>
  <div class="bg-gradient-to-br from-blue-600 via-green-400 to-blue-100 min-h-screen flex flex-col">
    <!-- Hero Section -->
    <section class="relative flex flex-col items-center justify-center text-center py-20 w-full px-0">
      <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1200&q=80')] bg-cover bg-center opacity-30 blur-sm w-full h-full"></div>
      <div class="relative z-10 w-full px-4 md:px-12">
        <h1 class="text-4xl md:text-6xl font-extrabold text-white drop-shadow mb-4">FIVE CITY SPORTS</h1>
        <p class="text-lg md:text-2xl text-white mb-8 drop-shadow">La plateforme n°1 de réservation de terrains de sport au Togo</p>
        <router-link to="/register" class="inline-block px-10 py-4 bg-green-600 text-white font-semibold rounded-lg shadow hover:bg-green-700 transition text-lg">Réservez votre terrain</router-link>
      </div>
    </section>

    <!-- Comment ça marche -->
    <section class="bg-white py-12 w-full px-0">
      <h2 class="text-2xl font-bold text-center mb-10 text-gray-800">Comment ça marche ?</h2>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-8 w-full px-4 md:px-12">
        <div class="flex flex-col items-center">
          <div class="bg-blue-100 rounded-full p-4 mb-4">
            <svg class="w-10 h-10 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
          </div>
          <h3 class="font-bold mb-2">1. Recherchez</h3>
          <p class="text-gray-600 text-center">Trouvez un terrain près de chez vous selon le sport, la localité ou la date.</p>
        </div>
        <div class="flex flex-col items-center">
          <div class="bg-green-100 rounded-full p-4 mb-4">
            <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
          </div>
          <h3 class="font-bold mb-2">2. Réservez</h3>
          <p class="text-gray-600 text-center">Choisissez votre créneau, négociez si besoin, et réservez en ligne.</p>
        </div>
        <div class="flex flex-col items-center">
          <div class="bg-yellow-100 rounded-full p-4 mb-4">
            <svg class="w-10 h-10 text-yellow-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2h5" /></svg>
          </div>
          <h3 class="font-bold mb-2">3. Jouez !</h3>
          <p class="text-gray-600 text-center">Rendez-vous sur place, profitez de votre match et laissez un avis.</p>
        </div>
      </div>
    </section>

    <!-- Sports populaires -->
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
      © 2024 FIVE CITY SPORTS — Réservation de terrains au Togo
    </footer>
  </div>
</template>
