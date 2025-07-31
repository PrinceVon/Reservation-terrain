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
  await userStore.fetchUser()
  await fetchNotifications()
})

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
        <RouterLink to="/reviews" class="text-gray-700 hover:text-green-600">Avis</RouterLink>
      </div>
      <div class="flex items-center gap-4 justify-end">
        <template v-if="!isLoggedIn">
          <RouterLink to="/login" class="text-gray-700 hover:text-green-600">Connexion</RouterLink>
          <RouterLink to="/register" class="bg-green-600 text-white px-4 py-2 rounded font-semibold hover:bg-green-700 transition">Inscription</RouterLink>
        </template>
        <template v-else>
          <!-- Cloche de notifications -->
          <NotificationBell />
          <RouterLink to="/profile">
            <img :src="profilePictureUrl" alt="Profil" class="w-10 h-10 rounded-full object-cover border-2 border-green-600 mr-2 cursor-pointer" />
          </RouterLink>
          <span class="text-gray-700 font-medium">{{ userStore.user?.name }}</span>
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
}
</style>
