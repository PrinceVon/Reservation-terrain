<template>
  <div class="relative" ref="notificationContainer">
    <button @click="toggleNotifications" class="relative p-2 text-gray-700 hover:text-green-700">
      <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-5 5v-5zM10.5 3.75a6 6 0 0 1 6 6v3.75l1.5 1.5H3l1.5-1.5V9.75a6 6 0 0 1 6-6z" />
      </svg>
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
});

onUnmounted(() => {
  if (window.Echo) {
    window.Echo.leaveChannel('reservations');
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
      console.log('Nouvelle notification reçue:', e);
      // Ajouter une notification temporaire
      addTemporaryNotification(e.message || 'Nouvelle réservation');
    });

  // Pour les admins, écouter aussi les canaux privés
  if (userStore.user.role === 'admin') {
    window.Echo.private(`admin.${userStore.user.location_id}`)
      .listen('NewReservationEvent', (e) => {
        console.log('Nouvelle notification admin reçue:', e);
        addTemporaryNotification(e.message || 'Nouvelle réservation à approuver');
      });
  }
}

function addTemporaryNotification(message) {
  const tempNotification = {
    id: Date.now(),
    data: { message },
    created_at: new Date().toISOString(),
    read_at: null
  };
  notifications.value.unshift(tempNotification);
  unreadCount.value++;
  
  // Supprimer la notification temporaire après 5 secondes
  setTimeout(() => {
    const index = notifications.value.findIndex(n => n.id === tempNotification.id);
    if (index > -1) {
      notifications.value.splice(index, 1);
      if (!tempNotification.read_at) {
        unreadCount.value = Math.max(0, unreadCount.value - 1);
      }
    }
  }, 5000);
}

async function fetchNotifications() {
  try {
    const response = await api.get('/notifications');
    console.log('Notifications reçues:', response.data);
    notifications.value = response.data;
    unreadCount.value = notifications.value.filter(n => !n.read_at).length;
    console.log('Notifications chargées:', notifications.value.length);
    console.log('Notifications non lues:', unreadCount.value);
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
    await api.post('/notifications/mark-all-as-read');
    notifications.value.forEach(n => {
      if (!n.read_at) {
        n.read_at = new Date().toISOString();
      }
    });
    unreadCount.value = 0;
    // Fermer la boîte de notification après avoir marqué tout comme lu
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

function handleNotificationClick(notification) {
  // Marquer comme lu
  markAsRead(notification.id);
  
  // Rediriger selon le type de notification
  if (notification.data?.reservation_id) {
    // Rediriger vers la page des réservations
    if (userStore.user?.role === 'admin') {
      window.location.href = '/admin/dashboard';
    } else {
      window.location.href = '/client/dashboard';
    }
  }
  
  // Fermer la boîte de notification
  showNotifications.value = false;
}
</script> 