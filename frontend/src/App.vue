<script setup>
import { RouterLink, RouterView } from 'vue-router'
import { useUserStore } from '@/store/user'
import { computed, ref, onMounted } from 'vue'
import api from '@/plugins/axios'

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
onMounted(fetchNotifications)

function toggleNotifMenu() {
  showNotifMenu.value = !showNotifMenu.value
}

function closeNotifMenu() {
  showNotifMenu.value = false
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
  <div class="min-h-screen w-screen flex flex-col bg-white overflow-x-hidden pr-15">
    <nav class="w-full flex items-center justify-between py-4 bg-white shadow-md relative">
      <div class="flex items-center gap-6">
        <RouterLink to="/" class="text-2xl font-bold text-green-700 tracking-tight">FIVE CITY SPORTS</RouterLink>
        <RouterLink to="/about" class="text-gray-700 hover:text-green-600">À propos</RouterLink>
      </div>
      <div class="flex items-center gap-4 justify-end">
        <template v-if="!isLoggedIn">
          <RouterLink to="/login" class="text-gray-700 hover:text-green-600">Connexion</RouterLink>
          <RouterLink to="/register" class="bg-green-600 text-white px-4 py-2 rounded font-semibold hover:bg-green-700 transition">Inscription</RouterLink>
        </template>
        <template v-else>
          <!-- Cloche de notifications -->
          <div class="relative mr-2">
            <button @click="toggleNotifMenu" class="focus:outline-none">
              <svg class="w-7 h-7 text-gray-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
              </svg>
              <span v-if="unreadCount > 0" class="absolute -top-1 -right-1 bg-red-600 text-white text-xs rounded-full px-1.5 py-0.5">{{ unreadCount }}</span>
            </button>
            <div v-if="showNotifMenu" @click.outside="closeNotifMenu" class="absolute right-0 mt-2 w-80 bg-white rounded shadow-lg z-50">
              <div class="p-4 border-b font-semibold">Notifications</div>
              <div v-if="notifications.length === 0" class="p-4 text-gray-500">Aucune notification</div>
              <ul v-else class="max-h-80 overflow-y-auto">
                <li v-for="n in notifications" :key="n.id" class="px-4 py-3 border-b hover:bg-gray-50 cursor-pointer flex justify-between items-center" @click="markAsRead(n.id)">
                  <div>
                    <div class="font-semibold" :class="{'text-gray-900': !n.read_at, 'text-gray-500': n.read_at}">{{ n.data?.title || n.type }}</div>
                    <div class="text-sm text-gray-600">{{ n.data?.message || n.data?.body || '' }}</div>
                    <div class="text-xs text-gray-400">{{ new Date(n.created_at).toLocaleString('fr-FR') }}</div>
                  </div>
                  <div class="flex items-center gap-2">
                    <span v-if="!n.read_at" class="w-2 h-2 bg-blue-500 rounded-full ml-2"></span>
                    <button @click.stop="deleteNotification(n.id)" class="text-xs text-red-500 hover:underline">Supprimer</button>
                  </div>
                </li>
              </ul>
            </div>
          </div>
          <RouterLink to="/profile">
            <img :src="profilePictureUrl" alt="Profil" class="w-10 h-10 rounded-full object-cover border-2 border-green-600 mr-2 cursor-pointer" />
          </RouterLink>
          <RouterLink to="/profile" class="text-gray-700 hover:text-green-600">Profil</RouterLink>
          <RouterLink v-if="userRole === 'client'" to="/client/dashboard" class="text-gray-700 hover:text-green-600">Espace Client</RouterLink>
          <RouterLink v-if="userRole === 'admin'" to="/admin/dashboard" class="text-gray-700 hover:text-green-600">Espace Admin</RouterLink>
          <RouterLink v-if="userRole === 'superadmin'" to="/superadmin/dashboard" class="text-gray-700 hover:text-green-600">Superadmin</RouterLink>
          <button @click="handleLogout" class="text-red-600 hover:underline ml-2">Déconnexion</button>
        </template>
      </div>
    </nav>
    <main class="flex-1 flex flex-col w-full p-0 m-0">
      <RouterView />
    </main>
  </div>
</template>

<style>
body {
  background: #fff;
  overflow-x: hidden;
}
</style>
