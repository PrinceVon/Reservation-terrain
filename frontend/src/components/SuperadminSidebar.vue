<template>
  <div v-memo="[showDrawer]">
    <!-- Overlay pour mobile -->
    <div v-if="showDrawer" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-40 md:hidden" @click="closeDrawer"></div>
    
    <!-- Sidebar moderne fixe -->
    <nav :class="[
      'fixed top-20 left-0 h-[calc(100vh-5rem)] w-64 bg-gradient-to-b from-slate-900 via-slate-800 to-slate-900 shadow-2xl z-30 flex flex-col transition-all duration-500 ease-in-out',
      showDrawer ? 'translate-x-0' : '-translate-x-full',
      'md:translate-x-0 md:left-0'
    ]">
      <!-- Header spectaculaire -->
      <div class="relative px-6 py-8 border-b border-white/10 flex-shrink-0">
        <div class="absolute inset-0 bg-gradient-to-r from-purple-500/20 to-pink-500/20 rounded-b-3xl"></div>
        <div class="relative z-10">
          <div class="flex items-center gap-3">
            <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-pink-500 rounded-2xl flex items-center justify-center shadow-lg">
              <span class="text-2xl">👑</span>
            </div>
            <div>
              <h1 class="text-xl font-black text-white">SUPERADMIN</h1>
              <p class="text-purple-400 text-sm font-medium">Gestion Globale</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Navigation scrollable indépendante -->
      <div class="flex-1 overflow-y-auto overflow-x-hidden sidebar-scroll">
        <ul class="px-4 py-8 space-y-3">
        <li>
          <router-link to="/superadmin/dashboard" class="sidebar-link group" active-class="sidebar-link-active">
            <div class="flex items-center">
              <div class="w-10 h-10 bg-gradient-to-r from-purple-500/20 to-pink-500/20 rounded-xl flex items-center justify-center mr-4 group-hover:scale-110 transition-transform duration-300">
                <span class="text-xl">🏠</span>
              </div>
              <span class="text-lg font-semibold">Dashboard</span>
            </div>
          </router-link>
        </li>
        <li>
          <router-link to="/superadmin/statistics" class="sidebar-link group" active-class="sidebar-link-active">
            <div class="flex items-center">
              <div class="w-10 h-10 bg-gradient-to-r from-blue-500/20 to-cyan-500/20 rounded-xl flex items-center justify-center mr-4 group-hover:scale-110 transition-transform duration-300">
                <span class="text-xl">📊</span>
              </div>
              <span class="text-lg font-semibold">Statistiques</span>
            </div>
          </router-link>
        </li>
        <li>
          <router-link to="/superadmin/rapports" class="sidebar-link group" active-class="sidebar-link-active">
            <div class="flex items-center">
              <div class="w-10 h-10 bg-gradient-to-r from-green-500/20 to-emerald-500/20 rounded-xl flex items-center justify-center mr-4 group-hover:scale-110 transition-transform duration-300">
                <span class="text-xl">📑</span>
              </div>
              <span class="text-lg font-semibold">Rapports</span>
            </div>
          </router-link>
        </li>
        <li>
          <router-link to="/superadmin/calendar" class="sidebar-link group" active-class="sidebar-link-active">
            <div class="flex items-center">
              <div class="w-10 h-10 bg-gradient-to-r from-orange-500/20 to-red-500/20 rounded-xl flex items-center justify-center mr-4 group-hover:scale-110 transition-transform duration-300">
                <span class="text-xl">📅</span>
              </div>
              <span class="text-lg font-semibold">Calendrier</span>
            </div>
          </router-link>
        </li>
        <li>
          <router-link to="/superadmin/terrains" class="sidebar-link group" active-class="sidebar-link-active">
            <div class="flex items-center">
              <div class="w-10 h-10 bg-gradient-to-r from-yellow-500/20 to-amber-500/20 rounded-xl flex items-center justify-center mr-4 group-hover:scale-110 transition-transform duration-300">
                <span class="text-xl">⚽</span>
              </div>
              <span class="text-lg font-semibold">Terrains</span>
            </div>
          </router-link>
        </li>
        <li>
          <router-link to="/superadmin/locations" class="sidebar-link group" active-class="sidebar-link-active">
            <div class="flex items-center">
              <div class="w-10 h-10 bg-gradient-to-r from-indigo-500/20 to-purple-500/20 rounded-xl flex items-center justify-center mr-4 group-hover:scale-110 transition-transform duration-300">
                <span class="text-xl">📍</span>
              </div>
              <span class="text-lg font-semibold">Localités</span>
            </div>
          </router-link>
        </li>
        <li>
          <router-link to="/superadmin/admins" class="sidebar-link group" active-class="sidebar-link-active">
            <div class="flex items-center">
              <div class="w-10 h-10 bg-gradient-to-r from-teal-500/20 to-cyan-500/20 rounded-xl flex items-center justify-center mr-4 group-hover:scale-110 transition-transform duration-300">
                <span class="text-xl">👤</span>
              </div>
              <span class="text-lg font-semibold">Admins</span>
            </div>
          </router-link>
        </li>
        <li>
          <router-link to="/superadmin/users" class="sidebar-link group" active-class="sidebar-link-active">
            <div class="flex items-center">
              <div class="w-10 h-10 bg-gradient-to-r from-pink-500/20 to-rose-500/20 rounded-xl flex items-center justify-center mr-4 group-hover:scale-110 transition-transform duration-300">
                <span class="text-xl">👥</span>
              </div>
              <span class="text-lg font-semibold">Utilisateurs</span>
            </div>
          </router-link>
        </li>
        <li>
          <router-link to="/superadmin/app-reviews" class="sidebar-link group" active-class="sidebar-link-active">
            <div class="flex items-center">
              <div class="w-10 h-10 bg-gradient-to-r from-yellow-400/20 to-orange-400/20 rounded-xl flex items-center justify-center mr-4 group-hover:scale-110 transition-transform duration-300">
                <span class="text-xl">⭐</span>
              </div>
              <span class="text-lg font-semibold">Avis App</span>
            </div>
          </router-link>
        </li>
      </ul>
      </div>

      
    </nav>

    <!-- Bouton menu mobile moderne -->
    <button @click="openDrawer" class="fixed top-4 left-4 z-50 md:hidden bg-gradient-to-r from-purple-500 to-pink-500 text-white p-3 rounded-2xl shadow-2xl focus:outline-none hover:shadow-purple-500/25 transition-all duration-300">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
      </svg>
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
/* Styles pour les liens de navigation */
.sidebar-link {
  display: block;
  padding: 1rem;
  border-radius: 1rem;
  color: #e2e8f0;
  font-weight: 600;
  text-decoration: none;
  cursor: pointer;
  position: relative;
  z-index: 1;
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  background: transparent;
  border: 1px solid transparent;
}

.sidebar-link:hover {
  background: rgba(255, 255, 255, 0.1);
  color: #ffffff;
  transform: translateX(8px);
  border-color: rgba(255, 255, 255, 0.2);
  text-decoration: none;
}

.sidebar-link-active {
  background: linear-gradient(135deg, rgba(147, 51, 234, 0.2), rgba(236, 72, 153, 0.2));
  color: #a855f7;
  border-color: rgba(147, 51, 234, 0.3);
  transform: translateX(8px);
  text-decoration: none;
  box-shadow: 0 4px 12px rgba(147, 51, 234, 0.2);
}

/* Focus states pour l'accessibilité */
.sidebar-link:focus {
  outline: 2px solid #a855f7;
  outline-offset: 2px;
  text-decoration: none;
}

/* Override des styles globaux qui pourraient affecter les liens */
nav a {
  pointer-events: auto !important;
  cursor: pointer !important;
  user-select: auto !important;
  text-decoration: none !important;
}

/* Assurer que les boutons sont cliquables */
button {
  pointer-events: auto !important;
  cursor: pointer !important;
}

/* Styles pour le profil et déconnexion */
nav a, nav button {
  pointer-events: auto !important;
  cursor: pointer !important;
  text-decoration: none !important;
}

/* Overlay pour mobile */
.bg-black\/60 {
  pointer-events: auto !important;
  cursor: pointer !important;
}

/* Animations pour les icônes */
.group:hover .group-hover\:scale-110 {
  transform: scale(1.1);
}

/* Glassmorphism pour le footer */
.backdrop-blur-md {
  backdrop-filter: blur(12px);
  -webkit-backdrop-filter: blur(12px);
}

/* Gradients personnalisés */
.bg-gradient-to-r.from-purple-500\/20.to-pink-500\/20 {
  background: linear-gradient(135deg, rgba(147, 51, 234, 0.2), rgba(236, 72, 153, 0.2));
}

.bg-gradient-to-r.from-red-500\/20.to-pink-500\/20 {
  background: linear-gradient(135deg, rgba(239, 68, 68, 0.2), rgba(236, 72, 153, 0.2));
}

/* Hover effects pour les boutons */
.hover\:from-purple-500\/30:hover {
  background: linear-gradient(135deg, rgba(147, 51, 234, 0.3), rgba(236, 72, 153, 0.3));
}

.hover\:to-pink-500\/30:hover {
  background: linear-gradient(135deg, rgba(147, 51, 234, 0.3), rgba(236, 72, 153, 0.3));
}

.hover\:from-red-500\/30:hover {
  background: linear-gradient(135deg, rgba(239, 68, 68, 0.3), rgba(236, 72, 153, 0.3));
}

.hover\:to-pink-500\/30:hover {
  background: linear-gradient(135deg, rgba(239, 68, 68, 0.3), rgba(236, 72, 153, 0.3));
}

/* Ombres personnalisées */
.shadow-2xl {
  box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
}

.hover\:shadow-purple-500\/25:hover {
  box-shadow: 0 25px 50px -12px rgba(147, 51, 234, 0.25);
}

/* Transitions optimisées */
.transition-all {
  transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
}

.transition-transform {
  transition: transform 0.2s cubic-bezier(0.4, 0, 0.2, 1);
}

/* Responsive design */
@media (max-width: 768px) {
  .sidebar-link {
    padding: 0.75rem;
  }
  
  .sidebar-link:hover,
  .sidebar-link-active {
    transform: translateX(4px);
  }
}

/* Scrollbar personnalisée moderne */
::-webkit-scrollbar {
  width: 8px;
}

::-webkit-scrollbar-track {
  background: rgba(255, 255, 255, 0.05);
  border-radius: 4px;
  margin: 4px 0;
}

::-webkit-scrollbar-thumb {
  background: linear-gradient(135deg, rgba(147, 51, 234, 0.6), rgba(236, 72, 153, 0.6));
  border-radius: 4px;
  border: 1px solid rgba(255, 255, 255, 0.1);
}

::-webkit-scrollbar-thumb:hover {
  background: linear-gradient(135deg, rgba(147, 51, 234, 0.8), rgba(236, 72, 153, 0.8));
  box-shadow: 0 0 8px rgba(147, 51, 234, 0.3);
}

::-webkit-scrollbar-corner {
  background: transparent;
}

/* Optimisations pour le scroll */
.overflow-y-auto {
  scrollbar-width: thin;
  scrollbar-color: rgba(147, 51, 234, 0.6) rgba(255, 255, 255, 0.05);
  scroll-behavior: smooth;
  padding-right: 4px;
}

/* Sidebar fixe et indépendante */
.sidebar-scroll {
  height: calc(100vh - 240px); /* Hauteur calculée pour navbar + header + footer */
  max-height: calc(100vh - 240px);
  overflow-y: auto;
  overflow-x: hidden;
}

/* Masquer la scrollbar sur mobile */
@media (max-width: 768px) {
  .overflow-y-auto::-webkit-scrollbar {
    display: none;
  }
  
  .overflow-y-auto {
    -ms-overflow-style: none;
    scrollbar-width: none;
    padding-right: 0;
  }
  
  .sidebar-scroll {
    height: calc(100vh - 180px);
    max-height: calc(100vh - 180px);
  }
}
</style> 