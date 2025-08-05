<template>
  <div class="min-h-screen bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900">
    <!-- Sidebar fixe -->
    <SuperadminSidebar @logout="handleLogout" />
    
    <!-- Contenu principal qui se décale -->
    <div class="md:ml-64 transition-all duration-300">
      <main class="p-4 md:p-8 min-h-screen bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900">
        <router-view v-slot="{ Component }">
          <keep-alive>
            <component :is="Component" />
          </keep-alive>
        </router-view>
      </main>
    </div>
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

<style scoped>
/* Le contenu principal se décale automatiquement grâce à md:ml-64 */
/* Pas besoin de z-index complexes */

/* S'assurer que les modales sont au-dessus de tout */
:deep(.fixed.z-70) {
  z-index: 70 !important;
}

/* S'assurer que la sidebar reste fixe */
:deep(.fixed.z-30) {
  z-index: 30 !important;
}

/* Le contenu principal prend l'espace restant */
main {
  width: 100%;
  position: relative;
}
</style> 