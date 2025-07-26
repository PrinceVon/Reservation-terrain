<template>
  <div>
    <!-- Overlay pour mobile -->
    <div v-if="showDrawer" class="fixed inset-0 bg-black bg-opacity-40 z-40 md:hidden" @click="closeDrawer"></div>
    <!-- Sidebar -->
    <nav :class="[
      'fixed top-0 left-0 h-full w-64 bg-white shadow-lg z-50 flex flex-col transition-transform duration-300',
      showDrawer ? 'translate-x-0' : '-translate-x-full',
      'md:translate-x-0 md:static md:shadow-none'
    ]">
      
      <ul class="flex-1 px-4 py-6 space-y-2">
        <li>
          <router-link to="/admin/dashboard" class="sidebar-link" active-class="sidebar-link-active">
            <span class="mr-3"><svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M13 5v6h6m-6 0H7m6 0v6m0 0H7m6 0h6" /></svg></span>
            Dashboard
          </router-link>
        </li>
        <li>
          <router-link to="/admin/statistics" class="sidebar-link" active-class="sidebar-link-active">
            <span class="mr-3"><svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-6a2 2 0 012-2h2a2 2 0 012 2v6m-6 0h6" /></svg></span>
            Statistiques
          </router-link>
        </li>
        <li>
          <router-link to="/admin/terrains" class="sidebar-link" active-class="sidebar-link-active">
            <span class="mr-3"><svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" /></svg></span>
            Terrains
          </router-link>
        </li>
        <li>
          <router-link to="/admin/reservations" class="sidebar-link" active-class="sidebar-link-active">
            <span class="mr-3"><svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10m-7 4h4" /></svg></span>
            Réservations
          </router-link>
        </li>
        <li>
          <router-link to="/admin/scan-qr" class="sidebar-link" active-class="sidebar-link-active">
            <span class="mr-3"><svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-6a2 2 0 012-2h2a2 2 0 012 2v6m-6 0h6" /></svg></span>
            Scanner QR
          </router-link>
        </li>
        <li>
          <router-link to="/admin/reviews" class="sidebar-link" active-class="sidebar-link-active">
            <span class="mr-3"><svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" /></svg></span>
            Gestion des Avis
          </router-link>
        </li>
      </ul>
      <div class="px-6 py-4 border-t flex items-center gap-2">
        <router-link to="/profile" class="flex items-center gap-2 text-gray-700 hover:text-green-700">
          <span class="inline-block w-8 h-8 bg-gray-200 rounded-full"></span>
          <span>Profil</span>
        </router-link>
        <button @click="$emit('logout')" class="ml-auto text-red-600 hover:underline">Déconnexion</button>
      </div>
    </nav>
    <!-- Bouton menu mobile -->
    <button @click="openDrawer" class="fixed top-4 left-4 z-50 md:hidden bg-green-600 text-white p-2 rounded shadow-lg focus:outline-none">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
    </button>
  </div>
</template>

<script setup>
import { ref } from 'vue';
const showDrawer = ref(false);
function openDrawer() { showDrawer.value = true; }
function closeDrawer() { showDrawer.value = false; }
</script>

<style scoped>
.sidebar-link {
  display: flex;
  align-items: center;
  padding: 0.75rem 1rem;
  border-radius: 0.5rem;
  color: #374151;
  font-weight: 500;
  transition: background 0.2s, color 0.2s;
}
.sidebar-link:hover, .sidebar-link-active {
  background: #e0f2fe;
  color: #059669;
}
</style> 