<template>
  <div class="flex min-h-screen bg-gray-50">
    <AdminSidebar @logout="handleLogout" />
    <main class="flex-1 ml-0 md:ml-64 p-4 md:p-8 transition-all duration-300">
      <router-view />
    </main>
  </div>
</template>

<script setup>
import AdminSidebar from '@/components/AdminSidebar.vue';
import { useUserStore } from '@/store/user';
import { useRouter } from 'vue-router';
const userStore = useUserStore();
const router = useRouter();
function handleLogout() {
  userStore.logout();
  router.push('/login');
}
</script> 