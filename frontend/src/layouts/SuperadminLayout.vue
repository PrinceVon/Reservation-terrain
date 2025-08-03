<template>
  <div class="flex min-h-screen bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900">
    <SuperadminSidebar @logout="handleLogout" />
    <main class="flex-1 ml-0 md:ml-64 p-4 md:p-8 transition-all duration-300 min-h-screen bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900">
      <router-view />
    </main>
  </div>
</template>

<script setup>
import SuperadminSidebar from '@/components/SuperadminSidebar.vue';
import { useUserStore } from '@/store/user';
import { useRouter } from 'vue-router';
const userStore = useUserStore();
const router = useRouter();
function handleLogout() {
  userStore.logout();
  router.push('/login');
}
</script> 