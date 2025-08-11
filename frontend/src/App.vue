<script setup>
import { RouterLink, RouterView } from 'vue-router'
import { useUserStore } from '@/store/user'
import { computed, ref, onMounted } from 'vue'
import api from '@/plugins/axios'
import NotificationBell from '@/components/NotificationBell.vue'

const userStore = useUserStore()
const isLoggedIn = computed(() => !!userStore.user)
const userRole = computed(() => userStore.user?.role)

const profilePictureUrl = computed(() => {
  const user = userStore.user
  if (!user) return ''
  if (user.profile_picture) {
    return user.profile_picture.startsWith('http')
      ? user.profile_picture
      : `${import.meta.env.VITE_BACKEND_URL || 'http://localhost:8000'}/storage/${user.profile_picture}`
  }
  return 'https://ui-avatars.com/api/?name=' + encodeURIComponent(user.name || 'User')
})

const notifications = ref([])
const showNotifMenu = ref(false)
const showMobileMenu = ref(false)
const unreadCount = computed(() => notifications.value.filter(n => !n.read_at).length)

async function fetchNotifications() {
  if (!isLoggedIn.value) return
  try {
    const res = await api.get('/notifications')
    notifications.value = res.data || []
  } catch (e) {
    notifications.value = []
  }
}
onMounted(async () => {
  // Récupérer l'utilisateur seulement s'il y a un token, mais de manière sécurisée
  if (userStore.token && !userStore.user) {
    try {
      await userStore.fetchUser();
    } catch (error) {
      // Si fetchUser échoue, supprimer le token invalide
      console.error('Token invalide, déconnexion automatique:', error);
      userStore.token = null;
      localStorage.removeItem('access_token');
    }
  }
  await fetchNotifications()
})

function toggleNotifMenu() {
  showNotifMenu.value = !showNotifMenu.value
}

function closeNotifMenu() {
  showNotifMenu.value = false
}

function toggleMobileMenu() {
  showMobileMenu.value = !showMobileMenu.value
}

function closeMobileMenu() {
  showMobileMenu.value = false
}

async function markAsRead(id) {
  try {
    await api.patch(`/notifications/${id}/read`)
    notifications.value = notifications.value.map(n => n.id === id ? { ...n, read_at: new Date().toISOString() } : n)
  } catch (e) {}
}

async function deleteNotification(id) {
  try {
    await api.delete(`/notifications/${id}`)
    notifications.value = notifications.value.filter(n => n.id !== id)
  } catch (e) {}
}

function handleLogout() {
  userStore.logout()
}
</script>

<template>
  <div class="min-h-screen w-screen flex flex-col bg-slate-900 overflow-y-hidden">
    <!-- Overlay pour fermer le menu mobile -->
    <div v-if="showMobileMenu" @click="closeMobileMenu" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-40 md:hidden"></div>
    <!-- Navbar moderne avec style sombre -->
    <nav class="w-full bg-gradient-to-b from-slate-900 via-slate-800 to-slate-900 backdrop-blur-md shadow-2xl border-b border-white/10 fixed top-0 left-0 right-0 z-50">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">
          <!-- Logo et navigation principale -->
          <div class="flex items-center space-x-8">
            <RouterLink to="/" class="flex items-center space-x-3 group">
              <div class="w-12 h-12 bg-gradient-to-r from-orange-500 to-red-500 rounded-2xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform duration-300">
                <img src="/src/assets/images/Five_city_logo-modified_2.png" alt="Five City Sports" class="w-8 h-8" />
              </div>
              <span class="text-2xl font-black text-white">
                FIVE CITY SPORTS
              </span>
            </RouterLink>
            
            <div class="hidden md:flex items-center space-x-6">
              <RouterLink 
                to="/about" 
                class="text-gray-300 hover:text-white font-semibold transition-all duration-200 relative group px-4 py-2 rounded-xl hover:bg-white/10"
              >
                À propos
              </RouterLink>
              <RouterLink 
                to="/reviews" 
                class="text-gray-300 hover:text-white font-semibold transition-all duration-200 relative group px-4 py-2 rounded-xl hover:bg-white/10"
              >
                Avis
              </RouterLink>
            </div>
      </div>

          <!-- Actions utilisateur -->
          <div class="flex items-center space-x-4">
        <template v-if="!isLoggedIn">
              <RouterLink 
                to="/login" 
                class="text-gray-300 hover:text-white font-semibold transition-all duration-200 px-4 py-2 rounded-xl hover:bg-white/10"
              >
                Connexion
              </RouterLink>
              <RouterLink 
                to="/register" 
                class="bg-gradient-to-r from-orange-500 to-red-500 text-white px-6 py-3 rounded-xl font-semibold hover:from-orange-600 hover:to-red-600 transition-all duration-200 transform hover:scale-105 shadow-lg hover:shadow-orange-500/25"
              >
                Inscription
              </RouterLink>
        </template>
            
        <template v-else>
              <!-- Notifications -->
              <div class="relative">
          <NotificationBell />
              </div>
              
              <!-- Menu utilisateur -->
              <div class="flex items-center space-x-4">
                <!-- Avatar avec hover effect -->
                <RouterLink to="/profile" class="group relative">
                  <div class="w-12 h-12 rounded-full overflow-hidden ring-2 ring-orange-500/30 group-hover:ring-orange-500 transition-all duration-200 shadow-lg">
                    <img 
                      :src="profilePictureUrl" 
                      alt="Profil" 
                      class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-200" 
                    />
                  </div>
                  <div class="absolute -bottom-1 -right-1 w-3 h-3 bg-green-500 rounded-full border-2 border-white shadow-lg"></div>
                </RouterLink>
                
                <!-- Nom utilisateur -->
                <span class="text-white font-semibold hidden sm:block">
                  {{ userStore.user?.name }}
                </span>
                
                <!-- Menu déroulant pour mobile -->
                <div class="relative md:hidden">
                  <button @click="toggleMobileMenu" class="text-gray-300 hover:text-white p-2 rounded-xl hover:bg-white/10 transition-all duration-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                  </button>
                  
                  <!-- Menu mobile -->
                  <Transition name="slide-down" appear>
                    <div v-if="showMobileMenu" class="absolute top-full right-0 mt-2 w-64 bg-gradient-to-b from-slate-800 to-slate-900 rounded-2xl shadow-2xl border border-white/10 backdrop-blur-md z-50">
                    <div class="p-4 space-y-3">
                      <RouterLink 
                        to="/profile" 
                        @click="closeMobileMenu"
                        class="flex items-center space-x-3 text-gray-300 hover:text-white font-semibold transition-all duration-200 px-4 py-3 rounded-xl hover:bg-white/10"
                      >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        <span>Profil</span>
                      </RouterLink>
                      
                      <RouterLink 
                        v-if="userRole === 'client'" 
                        to="/client/dashboard" 
                        @click="closeMobileMenu"
                        class="flex items-center space-x-3 text-gray-300 hover:text-white font-semibold transition-all duration-200 px-4 py-3 rounded-xl hover:bg-white/10"
                      >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                        <span>Espace Client</span>
                      </RouterLink>
                      
                      <RouterLink 
                        v-if="userRole === 'admin'" 
                        to="/admin/dashboard" 
                        @click="closeMobileMenu"
                        class="flex items-center space-x-3 text-gray-300 hover:text-white font-semibold transition-all duration-200 px-4 py-3 rounded-xl hover:bg-white/10"
                      >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                        <span>Espace Admin</span>
                      </RouterLink>
                      
                      <RouterLink 
                        v-if="userRole === 'superadmin'" 
                        to="/superadmin/dashboard" 
                        @click="closeMobileMenu"
                        class="flex items-center space-x-3 text-gray-300 hover:text-white font-semibold transition-all duration-200 px-4 py-3 rounded-xl hover:bg-white/10"
                      >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                        <span>Espace Superadmin</span>
                      </RouterLink>
                      
                      <div class="border-t border-white/10 my-3"></div>
                      
                      <button 
                        @click="handleLogout; closeMobileMenu()" 
                        class="flex items-center space-x-3 text-red-400 hover:text-red-300 font-semibold transition-all duration-200 w-full px-4 py-3 rounded-xl hover:bg-red-500/10"
                      >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        <span>Déconnexion</span>
                      </button>
                    </div>
                  </div>
                    </Transition>
                </div>
                
                <!-- Navigation desktop -->
                <div class="hidden md:flex items-center space-x-4">
                  <RouterLink 
                    to="/profile" 
                    class="text-gray-300 hover:text-white font-semibold transition-all duration-200 px-4 py-2 rounded-xl hover:bg-white/10"
                  >
                    Profil
                  </RouterLink>
                  
                  <RouterLink 
                    v-if="userRole === 'client'" 
                    to="/client/dashboard" 
                    class="text-gray-300 hover:text-white font-semibold transition-all duration-200 px-4 py-2 rounded-xl hover:bg-white/10"
                  >
                    Espace Client
                  </RouterLink>
                  
                  <RouterLink 
                    v-if="userRole === 'admin'" 
                    to="/admin/dashboard" 
                    class="text-gray-300 hover:text-white font-semibold transition-all duration-200 px-4 py-2 rounded-xl hover:bg-white/10"
                  >
                    Espace Admin
                  </RouterLink>
                  
                  <RouterLink 
                    v-if="userRole === 'superadmin'" 
                    to="/superadmin/dashboard" 
                    class="text-gray-300 hover:text-white font-semibold transition-all duration-200 px-4 py-2 rounded-xl hover:bg-white/10"
                  >
                    Espace Superadmin
          </RouterLink>
                  
                  <button 
                    @click="handleLogout" 
                    class="text-red-400 hover:text-red-300 font-semibold transition-all duration-200 flex items-center space-x-2 px-4 py-2 rounded-xl hover:bg-red-500/10"
                  >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    <span>Déconnexion</span>
                  </button>
                </div>
              </div>
        </template>
          </div>
        </div>
      </div>
    </nav>
    
    <!-- Contenu principal avec transitions -->
    <main class="flex-1 flex flex-col w-full pt-20 relative">
      <div class="router-view-container w-full">
        <RouterView v-slot="{ Component, route }">
          <Transition 
            name="slide" 
            mode="out-in"
            appear
          >
            <component :is="Component" :key="route.name" v-if="Component" />
          </Transition>
        </RouterView>
      </div>
    </main>
  </div>
</template>

<style>
body {
  background: #0f172a; /* slate-900 */
  margin: 0;
  padding: 0;
  min-height: 100vh;
}

/* Éviter le flash blanc */
html {
  background: #0f172a;
}

#app {
  background: #0f172a;
  min-height: 100vh;
}

/* S'assurer qu'aucune page n'a de background blanc */
* {
  background-color: transparent;
}

/* Fallback pour les pages sans background défini */
.router-view-container {
  background: #0f172a;
  min-height: 100vh;
}

/* Animations pour le navbar */
@keyframes slideDown {
  from {
    opacity: 0;
    transform: translateY(-10px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

/* Effets de hover pour les liens */
.group:hover .group-hover\:scale-110 {
  transform: scale(1.1);
}

/* Glassmorphism pour le navbar */
.backdrop-blur-md {
  backdrop-filter: blur(12px);
  -webkit-backdrop-filter: blur(12px);
}

/* Gradients sombres */
.bg-gradient-to-b.from-slate-900.via-slate-800.to-slate-900 {
  background: linear-gradient(180deg, #0f172a 0%, #1e293b 50%, #0f172a 100%);
}

/* Hover effects pour le navbar sombre */
.hover\:bg-white\/10:hover {
  background-color: rgba(255, 255, 255, 0.1);
}

.hover\:bg-red-500\/10:hover {
  background-color: rgba(239, 68, 68, 0.1);
}

/* S'assurer que les éléments interactifs sont cliquables */
a, button, [role="button"], [tabindex] {
  z-index: 30;
  position: relative;
}

/* Éviter les conflits de pointer-events */
.bg-image, .background-image {
  pointer-events: none;
}

/* Gradients personnalisés */
.bg-gradient-to-r.from-orange-500.to-red-500 {
  background: linear-gradient(135deg, #f97316 0%, #ef4444 100%);
}

.bg-gradient-to-r.from-orange-400.to-red-500 {
  background: linear-gradient(135deg, #fb923c 0%, #ef4444 100%);
}

/* Ombres personnalisées */
.shadow-lg {
  box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
}

.hover\:shadow-orange-500\/25:hover {
  box-shadow: 0 10px 15px -3px rgba(249, 115, 22, 0.25), 0 4px 6px -2px rgba(249, 115, 22, 0.1);
}

/* Transitions optimisées */
.transition-all {
  transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
}

.transition-colors {
  transition: color 0.2s cubic-bezier(0.4, 0, 0.2, 1);
}

.transition-transform {
  transition: transform 0.2s cubic-bezier(0.4, 0, 0.2, 1);
}

/* Effets de texte */
.bg-clip-text {
  -webkit-background-clip: text;
  background-clip: text;
}

/* Responsive design */
@media (max-width: 768px) {
  .hidden.md\:flex {
    display: none;
  }
  
  .md\:hidden {
    display: block;
  }
}

/* Sticky navbar */
.sticky {
  position: sticky;
  top: 0;
  z-index: 50;
}

/* Animations d'entrée */
nav {
  animation: slideDown 0.5s ease-out;
}

/* Effets de focus pour l'accessibilité */
button:focus,
a:focus {
  outline: 2px solid #f97316;
  outline-offset: 2px;
}

/* Indicateur de statut en ligne */
.bg-green-500 {
  background-color: #10b981;
}

/* Ring effects */
.ring-2 {
  box-shadow: 0 0 0 2px rgba(249, 115, 22, 0.3);
}

.ring-orange-500\/30 {
  box-shadow: 0 0 0 2px rgba(249, 115, 22, 0.3);
}

.group:hover .ring-orange-500 {
  box-shadow: 0 0 0 2px rgba(249, 115, 22, 1);
}

/* Underline animations */
.absolute.-bottom-1.left-0.w-0.h-0\.5 {
  transition: width 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.group:hover .w-0.h-0\.5 {
  width: 100%;
}

/* Scale effects */
.hover\:scale-105:hover {
  transform: scale(1.05);
}

/* Opacity transitions */
.transition-opacity {
  transition: opacity 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

/* Z-index management */
.z-50 {
  z-index: 50;
}

/* Border effects */
.border-b {
  border-bottom-width: 1px;
}

.border-white\/10 {
  border-color: rgba(255, 255, 255, 0.1);
}

/* Background effects */
.bg-white\/95 {
  background-color: rgba(255, 255, 255, 0.95);
}

/* Ombres personnalisées pour le style sombre */
.shadow-2xl {
  box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
}

/* Transitions de pages optimisées - sans flash blanc */
.page-enter-active,
.page-leave-active {
  transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
  position: absolute;
  width: 100%;
}

.page-enter-from {
  opacity: 0;
  transform: translateX(20px);
}

.page-leave-to {
  opacity: 0;
  transform: translateX(-20px);
}

.page-enter-to,
.page-leave-from {
  opacity: 1;
  transform: translateX(0);
}

/* Transition fade douce et optimisée */
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.2s cubic-bezier(0.4, 0, 0.2, 1);
  position: relative;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}

.fade-enter-to,
.fade-leave-from {
  opacity: 1;
}

/* Transition slide douce (alternative) */
.slide-enter-active,
.slide-leave-active {
  transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
  position: relative;
}

.slide-enter-from {
  opacity: 0;
  transform: translateX(15px);
}

.slide-leave-to {
  opacity: 0;
  transform: translateX(-15px);
}

.slide-enter-to,
.slide-leave-from {
  opacity: 1;
  transform: translateX(0);
}

/* Transition scale moderne (alternative) */
.scale-enter-active,
.scale-leave-active {
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.scale-enter-from {
  opacity: 0;
  transform: scale(0.95);
}

.scale-leave-to {
  opacity: 0;
  transform: scale(1.05);
}

.scale-enter-to,
.scale-leave-from {
  opacity: 1;
  transform: scale(1);
}

/* Animations d'entrée pour les composants */
.fade-in-up {
  animation: fadeInUp 0.4s ease-out;
}

@keyframes fadeInUp {
  from {
    opacity: 0;
    transform: translateY(30px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

/* Effets de parallax */
.parallax {
  transform: translateZ(0);
  will-change: transform;
}

/* Optimisations de performance */
* {
  will-change: auto;
}

.page-enter-active *,
.page-leave-active * {
  will-change: transform, opacity;
}

/* Animation pour le menu mobile */
.slide-down-enter-active,
.slide-down-leave-active {
  transition: all 0.2s ease-out;
}

.slide-down-enter-from {
  opacity: 0;
  transform: translateY(-10px) scale(0.95);
}

.slide-down-leave-to {
  opacity: 0;
  transform: translateY(-10px) scale(0.95);
}

.slide-down-enter-to,
.slide-down-leave-from {
  opacity: 1;
  transform: translateY(0) scale(1);
}

/* Barre de scroll personnalisée */
.scrollbar-thin {
  scrollbar-width: thin;
  scrollbar-color: #d1d5db #f3f4f6;
}

.scrollbar-thin::-webkit-scrollbar {
  width: 8px;
}

.scrollbar-thin::-webkit-scrollbar-track {
  background: #f3f4f6;
  border-radius: 4px;
}

.scrollbar-thin::-webkit-scrollbar-thumb {
  background: #d1d5db;
  border-radius: 4px;
}

.scrollbar-thin::-webkit-scrollbar-thumb:hover {
  background: #9ca3af;
}

.scrollbar-thumb-gray-300::-webkit-scrollbar-thumb {
  background: #d1d5db;
}

.scrollbar-track-gray-100::-webkit-scrollbar-track {
  background: #f3f4f6;
}
</style>
