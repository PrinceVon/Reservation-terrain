<template>
  <div>
    <!-- Overlay pour mobile -->
    <div v-if="showDrawer" class="fixed inset-0 bg-black bg-opacity-40 z-40 md:hidden" @click="closeDrawer"></div>
    <!-- Sidebar -->
    <nav :class="[
      'fixed top-0 left-0 h-full w-52 bg-white shadow-lg z-50 flex flex-col transition-transform duration-300',
      showDrawer ? 'translate-x-0' : '-translate-x-full',
      'md:translate-x-0 md:static md:shadow-none'
    ]">
      <div class="flex items-center gap-2 px-6 py-4 border-b">
        <span class="text-2xl font-extrabold text-purple-700">SUPERADMIN</span>
      </div>
      <ul class="flex-1 px-4 py-6 space-y-2">
        <li>
          <router-link to="/superadmin/dashboard" class="sidebar-link" active-class="sidebar-link-active">
            <span class="mr-3">🏠</span> Dashboard
          </router-link>
        </li>
        <li>
          <router-link to="/superadmin/statistics" class="sidebar-link" active-class="sidebar-link-active">
            <span class="mr-3">📊</span> Statistiques
          </router-link>
        </li>
        <li>
          <router-link to="/superadmin/rapports" class="sidebar-link" active-class="sidebar-link-active">
            <span class="mr-3">📑</span> Rapports
          </router-link>
        </li>
        <li>
          <router-link to="/superadmin/calendar" class="sidebar-link" active-class="sidebar-link-active">
            <span class="mr-3">📅</span> Calendrier
          </router-link>
        </li>
        <li>
          <router-link to="/superadmin/terrains" class="sidebar-link" active-class="sidebar-link-active">
            <span class="mr-3">⚽</span> Terrains
          </router-link>
        </li>
        <li>
          <router-link to="/superadmin/locations" class="sidebar-link" active-class="sidebar-link-active">
            <span class="mr-3">📍</span> Localités
          </router-link>
        </li>
        <li>
          <router-link to="/superadmin/admins" class="sidebar-link" active-class="sidebar-link-active">
            <span class="mr-3">👤</span> Admins
          </router-link>
        </li>
        <li>
          <router-link to="/superadmin/users" class="sidebar-link" active-class="sidebar-link-active">
            <span class="mr-3">👥</span> Utilisateurs
          </router-link>
        </li>
        <li>
          <router-link to="/superadmin/app-reviews" class="sidebar-link" active-class="sidebar-link-active">
            <span class="mr-3">⭐</span> Avis App
          </router-link>
        </li>
      </ul>
      <div class="px-6 py-4 border-t flex items-center gap-2">
        <router-link to="/profile" class="flex items-center gap-2 text-gray-700 hover:text-purple-700">
          <span class="inline-block w-8 h-8 bg-gray-200 rounded-full"></span>
          <span>{{ userStore.user?.name || 'Profil' }}</span>
        </router-link>
        <button @click="$emit('logout')" class="ml-auto text-red-600 hover:underline">Déconnexion</button>
      </div>
    </nav>
    <!-- Bouton menu mobile -->
    <button @click="openDrawer" class="fixed top-4 left-4 z-50 md:hidden bg-purple-700 text-white p-2 rounded shadow-lg focus:outline-none">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
    </button>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import { useUserStore } from '@/store/user';

const userStore = useUserStore();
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
  background: #ede9fe;
  color: #7c3aed;
}
</style> 