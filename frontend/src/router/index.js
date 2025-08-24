import { createRouter, createWebHistory } from 'vue-router'
import HomeView from '../views/HomeView.vue'
import { useUserStore } from '@/store/user';
import { storeToRefs } from 'pinia';
import AdminLayout from '@/layouts/AdminLayout.vue';
import SuperadminLayout from '@/layouts/SuperadminLayout.vue';

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '/',
      name: 'home',
      component: HomeView,
    },
    {
      path: '/about',
      name: 'about',
      // route level code-splitting
      // this generates a separate chunk (About.[hash].js) for this route
      // which is lazy-loaded when the route is visited.
      component: () => import('../views/AboutView.vue'),
    },
    {
      path: '/reviews',
      name: 'app-reviews',
      component: () => import('../views/AppReviewsView.vue'),
    },
    {
      path: '/login',
      name: 'login',
      component: () => import('../views/LoginView.vue'),
    },
    {
      path: '/register',
      name: 'register',
      component: () => import('../views/RegisterView.vue'),
    },
    {
      path: '/verify-email',
      name: 'verify-email',
      component: () => import('../views/VerifyEmailView.vue'),
      meta: { requiresAuth: true },
    },
    // Dashboards et profils par rôle
    {
      path: '/client/dashboard',
      name: 'client-dashboard',
      component: () => import('../views/client/ClientDashboard.vue'),
      meta: { requiresAuth: true, roles: ['client'] },
    },
    {
      path: '/client/profile',
      name: 'client-profile',
      component: () => import('../views/client/ClientProfile.vue'),
      meta: { requiresAuth: true, roles: ['client'] },
    },
    {
      path: '/client/reservations',
      name: 'client-reservations',
      component: () => import('@/views/client/ClientReservations.vue'),
      meta: { requiresAuth: true, roles: ['client'] }
    },
    {
      path: '/client/subscriptions',
      name: 'client-subscriptions',
      component: () => import('@/views/client/ClientSubscriptions.vue'),
      meta: { requiresAuth: true, roles: ['client'] }
    },
    {
      path: '/admin',
      component: AdminLayout,
      meta: { requiresAuth: true, roles: ['admin'] },
      children: [
        {
          path: 'dashboard',
          name: 'admin-dashboard',
          component: () => import('../views/admin/AdminDashboard.vue'),
        },
        {
          path: 'statistics',
          name: 'admin-statistics',
          component: () => import('../views/admin/AdminDashboard.vue'), // ou une vue dédiée si tu veux
        },
        {
          path: 'terrains',
          name: 'admin-terrains',
          component: () => import('../views/admin/AdminTerrains.vue'),
        },
        {
          path: 'reservations',
          name: 'admin-reservations',
          component: () => import('../views/admin/AdminReservations.vue'),
        },
        {
          path: 'profile',
          name: 'admin-profile',
          component: () => import('../views/admin/AdminProfile.vue'),
        },
        {
          path: 'scan-qr',
          name: 'admin-scan-qr',
          component: () => import('@/views/admin/AdminScanQR.vue'),
        },
        {
          path: 'calendar',
          name: 'admin-calendar',
          component: () => import('@/views/admin/AdminCalendar.vue'),
        },
        {
          path: 'reviews',
          name: 'admin-reviews',
          component: () => import('@/views/admin/AdminReviews.vue'),
        },
        {
          path: 'subscriptions',
          name: 'admin-subscriptions',
          component: () => import('@/views/admin/AdminSubscriptions.vue'),
        },
        {
          path: 'subscriptions/:subscriptionId/reservations',
          name: 'admin-subscription-reservations',
          component: () => import('@/views/admin/AdminSubscriptionReservations.vue'),
        },
      ]
    },
    {
      path: '/superadmin',
      component: SuperadminLayout,
      meta: { requiresAuth: true, roles: ['superadmin'] },
      children: [
        {
          path: 'dashboard',
          name: 'superadmin-dashboard',
          component: () => import('@/views/superadmin/SuperadminDashboard.vue'),
        },
        {
          path: 'statistics',
          name: 'superadmin-statistics',
          component: () => import('@/views/superadmin/SuperadminDashboard.vue'), // ou une vue dédiée
        },
        {
          path: 'calendar',
          name: 'superadmin-calendar',
          component: () => import('@/views/superadmin/SuperadminCalendar.vue'),
        },
        {
          path: 'terrains',
          name: 'superadmin-terrains',
          component: () => import('@/views/superadmin/SuperadminTerrains.vue'),
        },
        {
          path: 'locations',
          name: 'superadmin-locations',
          component: () => import('@/views/superadmin/SuperadminLocations.vue'),
        },
        {
          path: 'admins',
          name: 'superadmin-admins',
          component: () => import('@/views/superadmin/SuperadminAdmins.vue'),
        },
        {
          path: 'rapports',
          name: 'superadmin-rapports',
          component: () => import('@/views/superadmin/SuperadminRapports.vue'),
        },
        {
          path: 'users',
          name: 'superadmin-users',
          component: () => import('@/views/superadmin/SuperadminUsers.vue'),
        },
        {
          path: 'app-reviews',
          name: 'superadmin-app-reviews',
          component: () => import('@/views/superadmin/SuperadminAppReviews.vue'),
        },
      ]
    },
    {
      path: '/profile',
      name: 'profile',
      component: () => import('../views/ProfileView.vue'),
      meta: { requiresAuth: true },
    },
    {
      path: '/terrains',
      name: 'terrain-list',
      component: () => import('../views/TerrainListView.vue'),
    },
    {
      path: '/terrains/:id',
      name: 'terrain-detail',
      component: () => import('../views/TerrainDetailView.vue'),
    },
    {
      path: '/forgot',
      name: 'ForgotPassword',
      component: () => import('@/views/ForgotPasswordView.vue'),
      meta: { guest: true }
    },
    {
      path: '/verify-email',
      name: 'VerifyEmail',
      component: () => import('@/views/VerifyEmailView.vue'),
      meta: { guest: true }
    },
    {
      path: '/verify-email/:id/:hash',
      name: 'EmailVerification',
      component: () => import('@/views/EmailVerification.vue'),
      props: true,
      meta: { guest: true }

    },
    {
      path: '/reset-password',
      name: 'ResetPassword',
      component: () => import('@/views/ResetPasswordView.vue'),
      meta: { guest: true }
    },
    
    // Routes d'erreur
    {
      path: '/error/404',
      name: 'error-404',
      component: () => import('@/views/errors/Error404.vue'),
    },
    {
      path: '/error/500',
      name: 'error-500',
      component: () => import('@/views/errors/Error500.vue'),
    },
    {
      path: '/error/403',
      name: 'error-403',
      component: () => import('@/views/errors/Error403.vue'),
    },
    {
      path: '/error/401',
      name: 'error-401',
      component: () => import('@/views/errors/Error401.vue'),
    },
    {
      path: '/error/network',
      name: 'error-network',
      component: () => import('@/views/errors/ErrorNetwork.vue'),
    },
    {
      path: '/error',
      name: 'error-generic',
      component: () => import('@/views/errors/ErrorGeneric.vue'),
    },
    
    // Route de test des erreurs (à supprimer en production)
    {
      path: '/test-errors',
      name: 'error-test',
      component: () => import('@/views/ErrorTest.vue'),
    },
    
    // Route catch-all pour les pages non trouvées
    {
      path: '/:pathMatch(.*)*',
      name: 'not-found',
      component: () => import('@/views/errors/Error404.vue'),
    },
  ],
})

// Guard global pour la protection des routes
router.beforeEach(async (to, from, next) => {
  const userStore = useUserStore();
  
  // Si on a un token mais pas d'utilisateur, essayer de récupérer l'utilisateur
  if (userStore.token && !userStore.user) {
    try {
      await userStore.fetchUser();
    } catch (error) {
      // Si fetchUser échoue, nettoyer le token invalide
      console.error('Token invalide dans le router:', error);
      userStore.token = null;
      localStorage.removeItem('access_token');
    }
  }

  // Exemple de meta à utiliser plus tard :
  // { meta: { requiresAuth: true, role: 'client' } }
  const requiresAuth = to.meta?.requiresAuth;
  const allowedRoles = to.meta?.roles;

  if (requiresAuth && !userStore.user) {
    return next({ name: 'login' });
  }
  if (allowedRoles && userStore.user && !allowedRoles.includes(userStore.user.role)) {
    // Redirige selon le rôle ou vers l'accueil
    return next({ name: 'home' });
  }
  // Sécurité : si l'utilisateur est connecté mais n'a pas vérifié son email, il ne peut accéder qu'à /verify-email et aux routes guest
  // if (
  //   userStore.user &&
  //   !userStore.user.email_verified_at &&
  //   to.name !== 'VerifyEmail' &&
  //   !to.meta.guest
  // ) {
  //   return next({ name: 'VerifyEmail' });
  // }
  next();
});

export default router
