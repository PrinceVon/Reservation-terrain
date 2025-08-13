<template>
  <div class="relative" ref="notificationContainer">
    <button @click="toggleNotifications" class="relative p-2 text-gray-700 hover:text-green-700">
      <!-- Icône 3D harmonisée -->
      <span class="notification-icon text-2xl" style="line-height: 1; display: inline-block;">🔔</span>
      <span v-if="unreadCount > 0" class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">
        {{ unreadCount > 9 ? '9+' : unreadCount }}
      </span>
    </button>

    <!-- Dropdown des notifications -->
    <div v-if="showNotifications" class="absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-lg border z-50 max-h-96 overflow-y-auto">
      <div class="p-4 border-b">
        <h3 class="text-lg font-bold text-gray-900">Notifications</h3>
      </div>
      <div v-if="notifications.length === 0" class="p-4 text-gray-500 text-center">
        Aucune notification
      </div>
      <div v-else>
        <div v-for="notification in notifications" :key="notification.id" 
             class="p-4 border-b hover:bg-gray-50 cursor-pointer"
             @click="handleNotificationClick(notification)">
          <div class="flex items-start">
            <div class="flex-1">
              <p class="text-sm text-gray-900 font-medium">{{ notification.data.message }}</p>
              <p class="text-xs text-gray-500 mt-1">{{ formatDate(notification.created_at) }}</p>
            </div>
            <div v-if="!notification.read_at" class="ml-2 w-2 h-2 bg-blue-500 rounded-full"></div>
          </div>
        </div>
      </div>
      <div class="p-2 border-t">
        <button @click="markAllAsRead" class="text-sm text-blue-600 hover:text-blue-800">
          Marquer tout comme lu
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import { useUserStore } from '@/store/user';
import api from '@/plugins/axios';
import Echo from '@/plugins/echo.js';

const userStore = useUserStore();
const notifications = ref([]);
const unreadCount = ref(0);
const showNotifications = ref(false);
const notificationContainer = ref(null);

onMounted(() => {
  fetchNotifications();
  setupEchoListener();
  setupClickOutside();
  
  // Polling pour les notifications en temps réel (toutes les 10 secondes)
  const notificationInterval = setInterval(() => {
    if (userStore.user) {
      fetchNotifications();
    }
  }, 10000);
  
  // Nettoyer l'intervalle au démontage
  onUnmounted(() => {
    clearInterval(notificationInterval);
  });
});

onUnmounted(() => {
  if (window.Echo) {
    window.Echo.leaveChannel('reservations');
    window.Echo.leaveChannel('subscriptions');
    if (userStore.user?.role === 'admin') {
      window.Echo.leaveChannel(`admin.${userStore.user.location_id}`);
    }
  }
  // Nettoyer l'event listener
  if (clickOutsideHandler) {
    document.removeEventListener('click', clickOutsideHandler);
  }
});

function setupEchoListener() {
  if (!window.Echo || !userStore.user) return;

  // Écouter les nouvelles réservations
  window.Echo.channel('reservations')
    .listen('NewReservationEvent', (e) => {
       fetchNotifications();
    });

  // Pour les admins, écouter aussi les canaux privés
  if (userStore.user.role === 'admin') {
    window.Echo.private(`admin.${userStore.user.location_id}`)
      .listen('NewReservationEvent', (e) => {
        fetchNotifications();
      });
  }

  // Pour les superadmins, écouter les notifications d'avis d'application (pas les avis de terrains)
  if (userStore.user.role === 'superadmin') {
    window.Echo.channel('app-reviews')
      .listen('NewAppReviewEvent', (e) => {
        fetchNotifications();
      });
  }

  // Écouter les événements de négociation d'abonnements pour tous les utilisateurs
  // Les clients écouteront leurs propres abonnements, les admins écouteront ceux de leur localité
  if (userStore.user.role === 'client') {
    // Pour les clients, écouter les canaux d'abonnements en négociation
    // On va utiliser un canal général pour les abonnements
    window.Echo.channel('subscriptions')
      .listen('NewMessageEvent', (e) => {
        // Vérifier si le message concerne un abonnement de l'utilisateur
        if (e.subscription_id && e.message.user_id !== userStore.user.id) {
          fetchNotifications();
        }
      });
  } else if (userStore.user.role === 'admin') {
    // Pour les admins, écouter les canaux d'abonnements de leur localité
    window.Echo.channel('subscriptions')
      .listen('NewMessageEvent', (e) => {
        // Vérifier si le message concerne un abonnement de leur localité
        if (e.subscription_id) {
          fetchNotifications();
        }
      });
  } else if (userStore.user.role === 'superadmin') {
    // Pour les superadmins, écouter tous les événements d'abonnements
    window.Echo.channel('subscriptions')
      .listen('NewMessageEvent', (e) => {
        if (e.subscription_id) {
          fetchNotifications();
        }
      });
  }
}



async function fetchNotifications() {
  try {
    const response = await api.get('/notifications');
    notifications.value = response.data;
    unreadCount.value = notifications.value.filter(n => !n.read_at).length;   
  } catch (error) {
    console.error('Erreur lors du chargement des notifications:', error);
  }
}

function toggleNotifications() {
  showNotifications.value = !showNotifications.value;
}

async function markAsRead(notificationId) {
  try {
    await api.patch(`/notifications/${notificationId}/mark-as-read`);
    const notification = notifications.value.find(n => n.id === notificationId);
    if (notification && !notification.read_at) {
      notification.read_at = new Date().toISOString();
      unreadCount.value = Math.max(0, unreadCount.value - 1);
    }
  } catch (error) {
    console.error('Erreur lors du marquage comme lu:', error);
  }
}

async function markAllAsRead() {
  try {
    // Supprimer toutes les notifications
    for (const notification of notifications.value) {
      try {
        await api.delete(`/notifications/${notification.id}`);
      } catch (error) {
        console.error('Erreur lors de la suppression de la notification:', error);
      }
    }
    
    // Vider la liste locale
    notifications.value = [];
    unreadCount.value = 0;
    
    // Fermer la boîte de notification
    showNotifications.value = false;
  } catch (error) {
    console.error('Erreur lors du marquage de tout comme lu:', error);
  }
}

function formatDate(dateString) {
  if (!dateString) return '';
  const date = new Date(dateString);
  return date.toLocaleString('fr-FR', {
    day: '2-digit',
    month: '2-digit',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  });
}

let clickOutsideHandler = null;

function setupClickOutside() {
  clickOutsideHandler = (event) => {
    if (notificationContainer.value && !notificationContainer.value.contains(event.target)) {
      showNotifications.value = false;
    }
  };
  document.addEventListener('click', clickOutsideHandler);
}

async function handleNotificationClick(notification) {
  try {
    // Supprimer la notification
    await api.delete(`/notifications/${notification.id}`);
    
    // Retirer de la liste locale
    const index = notifications.value.findIndex(n => n.id === notification.id);
    if (index > -1) {
      notifications.value.splice(index, 1);
      if (!notification.read_at) {
        unreadCount.value = Math.max(0, unreadCount.value - 1);
      }
    }
    
    // Rediriger selon le type de notification
    if (notification.data?.type === 'new_subscription') {
      // Rediriger vers la page de gestion des abonnements avec surbrillance
      if (userStore.user?.role === 'admin') {
        window.location.href = `/admin/subscriptions?highlight=${notification.data.subscription_id}`;
      }
    } else if (notification.data?.type === 'subscription_status_changed') {
      // Rediriger vers la page des abonnements du client
      if (userStore.user?.role === 'client') {
        const subId = notification.data.subscription_id;
        if (subId) {
          window.location.href = `/client/subscriptions?highlight=${subId}`;
        } else {
          window.location.href = '/client/subscriptions';
        }
      }
    } else if (notification.data?.type === 'subscription_accepted') {
      const subId = notification.data.subscription_id;
      if (userStore.user?.role === 'admin') {
        window.location.href = `/admin/subscriptions?highlight=${subId}`;
      } else if (userStore.user?.role === 'client') {
        window.location.href = `/client/subscriptions?highlight=${subId}`;
      }
    } else if (notification.data?.type === 'subscription_refused') {
      const subId = notification.data.subscription_id;
      if (userStore.user?.role === 'admin') {
        window.location.href = `/admin/subscriptions?highlight=${subId}`;
      } else if (userStore.user?.role === 'client') {
        window.location.href = `/client/subscriptions?highlight=${subId}`;
      }
    } else if (notification.data?.type === 'new_review') {
      // Rediriger vers la page de gestion des avis de terrains
      if (userStore.user?.role === 'admin') {
        window.location.href = '/admin/reviews';
      }
    } else if (notification.data?.type === 'new_app_review') {
      // Rediriger vers la page de gestion des avis d'application
      if (userStore.user?.role === 'superadmin') {
        window.location.href = '/superadmin/app-reviews';
      }
    } else if (notification.data?.type === 'subscription_message') {
      const subId = notification.data.subscription_id;
      if (subId) {
        if (userStore.user?.role === 'admin') {
          // Ouvrir directement le chat d'abonnement côté admin
          window.location.href = `/admin/subscriptions?openChat=${subId}`;
        } else if (userStore.user?.role === 'client') {
          // Ouvrir directement le chat d'abonnement côté client
          window.location.href = `/client/subscriptions?openChat=${subId}`;
        }
      }
    } else if (notification.data?.reservation_id) {
      // Vérifier si c'est une notification de message (contient sender_name ou sender_role)
      const isMessageNotification = notification.data?.sender_name || notification.data?.sender_role;
      
      if (isMessageNotification) {
        // C'est une notification de message - ouvrir directement la messagerie
        if (userStore.user?.role === 'admin') {
          // Pour les admins, rediriger vers la page des réservations avec ouverture automatique de la messagerie
          window.location.href = `/admin/reservations?openChat=${notification.data.reservation_id}`;
        } else if (userStore.user?.role === 'client') {
          // Pour les clients, rediriger vers leurs réservations avec ouverture automatique de la messagerie
          window.location.href = `/client/reservations?openChat=${notification.data.reservation_id}`;
        }
      } else {
        // Autres types de notifications de réservation (nouvelles réservations, etc.)
        if (userStore.user?.role === 'admin') {
          // Pour les admins, rediriger avec surbrillance de la réservation
          window.location.href = `/admin/reservations?highlight=${notification.data.reservation_id}`;
        } else if (userStore.user?.role === 'client') {
          // Rediriger vers les réservations avec l'ID de la réservation en surbrillance
          window.location.href = `/client/reservations?highlight=${notification.data.reservation_id}`;
        }
      }
    }
    
    // Fermer la boîte de notification
    showNotifications.value = false;
  } catch (error) {
    console.error('Erreur lors de la suppression de la notification:', error);
  }
}
</script>

<style scoped>
/* Icône de notification 3D harmonisée */
.notification-icon {
  filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.3));
  transform: perspective(100px) rotateX(5deg);
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  position: relative;
}

.notification-icon:hover {
  transform: perspective(100px) rotateX(5deg) scale(1.1);
  filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.4));
}



/* Animation pour notifications non lues */
.notification-icon:has(+ span) {
  animation: bellRing 2s ease-in-out infinite;
}

@keyframes bellRing {
  0%, 100% { 
    transform: perspective(100px) rotateX(5deg) scale(1); 
  }
  50% { 
    transform: perspective(100px) rotateX(5deg) scale(1.05); 
  }
}



/* Responsive design */
@media (max-width: 768px) {
  .notification-icon {
    font-size: 1.5rem;
  }
}
</style> 