<script setup>
import { RouterLink, RouterView } from 'vue-router'
import { useUserStore } from '@/store/user'
import { computed } from 'vue'

const userStore = useUserStore()
const isLoggedIn = computed(() => !!userStore.user)
const userRole = computed(() => userStore.user?.role)

function handleLogout() {
  userStore.logout()
}
</script>

<template>
  <div class="min-h-screen w-full flex flex-col bg-gray-50">
    <nav class="w-full flex items-center justify-between px-8 py-4 bg-white shadow-md">
      <div class="flex items-center gap-6 w-full">
        <RouterLink to="/" class="text-2xl font-bold text-green-700 tracking-tight">FootReserve</RouterLink>
        <RouterLink to="/about" class="text-gray-700 hover:text-green-600">À propos</RouterLink>
      </div>
      <div class="flex items-center gap-4 w-full justify-end">
        <template v-if="!isLoggedIn">
          <RouterLink to="/login" class="text-gray-700 hover:text-green-600">Connexion</RouterLink>
          <RouterLink to="/register" class="bg-green-600 text-white px-4 py-2 rounded font-semibold hover:bg-green-700 transition">Inscription</RouterLink>
        </template>
        <template v-else>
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

<style scoped>
body {
  background: #f9fafb;
}
</style>
