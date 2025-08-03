<template>
  <div class="min-h-screen bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900">
    <!-- Background animé -->
    <div class="absolute inset-0">
      <div class="absolute inset-0 bg-gradient-to-r from-orange-500/10 to-red-500/10"></div>
      <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?auto=format&fit=crop&w=1200&q=80')] bg-cover bg-center opacity-10"></div>
      <div class="absolute inset-0 bg-black/20"></div>
    </div>

    <!-- Contenu principal -->
    <div class="relative z-10 py-20 px-4">
      <div class="max-w-4xl mx-auto">
        <!-- Header spectaculaire -->
        <div class="text-center mb-16 animate-fade-in-up">
          <h1 class="text-5xl md:text-6xl font-black text-white mb-6 drop-shadow-2xl">
            Mon <span class="bg-gradient-to-r from-orange-400 to-red-400 bg-clip-text text-transparent">Profil</span>
          </h1>
          <p class="text-xl text-gray-300 max-w-2xl mx-auto leading-relaxed">
            Gérez vos informations personnelles et vos paramètres de compte
          </p>
        </div>

        <!-- Section principale du profil -->
        <div class="bg-white/10 backdrop-blur-md rounded-2xl p-8 border border-white/20 shadow-2xl mb-8 animate-fade-in-up">
          <h2 class="text-2xl font-bold text-white mb-6">Informations personnelles</h2>
          
          <!-- Photo de profil -->
          <div class="flex flex-col md:flex-row items-center mb-8 gap-6">
            <div class="relative group">
              <img 
                :src="profilePictureUrl" 
                alt="Photo de profil" 
                class="w-32 h-32 rounded-full object-cover border-4 border-white/20 shadow-2xl cursor-pointer transition-transform duration-300 group-hover:scale-105" 
                @click="openLightbox" 
              />
              <div class="absolute inset-0 rounded-full bg-black/0 group-hover:bg-black/20 transition-all duration-300 flex items-center justify-center pointer-events-none">
                <svg class="w-8 h-8 text-white opacity-0 group-hover:opacity-100 transition-opacity duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
              </div>
            </div>
            
            <div class="flex flex-col gap-4">
              <div class="flex items-center gap-4">
                <label class="bg-gradient-to-r from-orange-500 to-red-500 text-white px-6 py-3 rounded-xl font-semibold cursor-pointer hover:from-orange-600 hover:to-red-600 transition-all duration-300 transform hover:scale-105">
                  Changer la photo
                  <input type="file" accept="image/*" @change="onFileChange" class="hidden" />
                </label>
                <button 
                  v-if="user.profile_picture" 
                  @click="deletePhoto" 
                  class="px-6 py-3 bg-red-500 text-white rounded-xl font-semibold hover:bg-red-600 transition-all duration-300 transform hover:scale-105"
                >
                  Supprimer
                </button>
              </div>
              <p class="text-gray-300 text-sm">Cliquez sur la photo pour l'agrandir</p>
            </div>
          </div>

          <!-- Formulaire d'informations -->
          <form @submit.prevent="updateProfile" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div>
                <label class="block text-lg font-semibold text-white mb-3">Nom</label>
                <input 
                  v-model="name" 
                  type="text" 
                  class="w-full px-4 py-3 bg-white/20 border border-white/30 rounded-xl text-white placeholder-gray-300 focus:bg-white/30 focus:border-orange-500 focus:outline-none transition-all duration-300" 
                  placeholder="Votre nom"
                />
              </div>
              <div>
                <label class="block text-lg font-semibold text-white mb-3">Email</label>
                <input 
                  :value="user.email" 
                  type="email" 
                  class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-gray-300 cursor-not-allowed" 
                  disabled 
                />
              </div>
            </div>
            
            <div>
              <label class="block text-lg font-semibold text-white mb-3">Rôle</label>
              <input 
                :value="user.role" 
                type="text" 
                class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-xl text-gray-300 cursor-not-allowed" 
                disabled 
              />
            </div>

            <div class="flex justify-end">
              <button 
                type="submit" 
                class="px-8 py-3 bg-gradient-to-r from-orange-500 to-red-500 text-white rounded-xl font-semibold hover:from-orange-600 hover:to-red-600 transition-all duration-300 transform hover:scale-105"
              >
                Mettre à jour
              </button>
            </div>
          </form>

        </div>

        <!-- Section pour les clients -->
        <div v-if="user.role === 'client'" class="bg-white/10 backdrop-blur-md rounded-2xl p-8 border border-white/20 shadow-2xl mb-8 animate-fade-in-up">
          <h2 class="text-2xl font-bold text-white mb-6">Actions rapides</h2>
          <div class="flex flex-wrap gap-4">
            <router-link 
              to="/reviews" 
              class="px-6 py-3 bg-gradient-to-r from-purple-500 to-pink-500 text-white rounded-xl font-semibold hover:from-purple-600 hover:to-pink-600 transition-all duration-300 transform hover:scale-105"
            >
              Laisser un avis sur l'application
            </router-link>
          </div>
        </div>

        <!-- Section changement de mot de passe -->
        <div class="bg-white/10 backdrop-blur-md rounded-2xl p-8 border border-white/20 shadow-2xl animate-fade-in-up">
          <h2 class="text-2xl font-bold text-white mb-6">Changer le mot de passe</h2>
          <form @submit.prevent="updatePassword" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div>
                <label class="block text-lg font-semibold text-white mb-3">Nouveau mot de passe</label>
                <div class="relative">
                  <input 
                    v-model="password" 
                    :type="showPassword ? 'text' : 'password'" 
                    class="w-full px-4 py-3 pr-12 bg-white/20 border border-white/30 rounded-xl text-white placeholder-gray-300 focus:bg-white/30 focus:border-orange-500 focus:outline-none transition-all duration-300" 
                    placeholder="••••••••"
                  />
                  <button 
                    type="button"
                    @click="showPassword = !showPassword"
                    class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-300 hover:text-white transition-colors duration-300"
                  >
                    <svg v-if="showPassword" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21" />
                    </svg>
                    <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                  </button>
                </div>
              </div>
              <div>
                <label class="block text-lg font-semibold text-white mb-3">Confirmer le mot de passe</label>
                <div class="relative">
                  <input 
                    v-model="password_confirmation" 
                    :type="showPasswordConfirmation ? 'text' : 'password'" 
                    class="w-full px-4 py-3 pr-12 bg-white/20 border border-white/30 rounded-xl text-white placeholder-gray-300 focus:bg-white/30 focus:border-orange-500 focus:outline-none transition-all duration-300" 
                    placeholder="••••••••"
                  />
                  <button 
                    type="button"
                    @click="showPasswordConfirmation = !showPasswordConfirmation"
                    class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-300 hover:text-white transition-colors duration-300"
                  >
                    <svg v-if="showPasswordConfirmation" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21" />
                    </svg>
                    <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                  </button>
                </div>
              </div>
            </div>
            
            <div class="flex justify-end">
              <button 
                type="submit" 
                class="px-8 py-3 bg-gradient-to-r from-blue-500 to-purple-500 text-white rounded-xl font-semibold hover:from-blue-600 hover:to-purple-600 transition-all duration-300 transform hover:scale-105"
              >
                Changer le mot de passe
              </button>
            </div>
          </form>
          
        </div>
      </div>
    </div>

    <!-- Lightbox moderne amélioré -->
    <div v-if="showLightbox" class="fixed inset-0 z-50 flex items-center justify-center bg-black/90 backdrop-blur-sm animate-fade-in" @click="closeLightbox">
      <!-- Bouton fermer -->
      <button 
        @click="closeLightbox" 
        class="absolute top-6 right-6 w-12 h-12 bg-white/10 backdrop-blur-md rounded-full flex items-center justify-center text-white hover:text-orange-500 hover:bg-white/20 transition-all duration-300 z-10 border border-white/20"
      >
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
      </button>
      
      <!-- Bouton fermer avec Échap -->
      <div class="absolute top-6 left-6 text-white/60 text-sm">
        Appuyez sur Échap pour fermer
      </div>
      
      <!-- Image avec animation -->
      <div class="relative animate-scale-in">
        <img 
          :src="profilePictureUrl" 
          class="max-h-[85vh] max-w-[90vw] rounded-2xl shadow-2xl border-4 border-white/20 object-contain" 
          alt="Photo de profil agrandie"
        />
        
        <!-- Informations de l'image -->
        <div class="absolute bottom-4 left-4 right-4 bg-black/50 backdrop-blur-md rounded-xl p-4 border border-white/20">
          <p class="text-white font-semibold">{{ user.name }}</p>
          <p class="text-gray-300 text-sm">Photo de profil</p>
      </div>
        
        <!-- Boutons d'action -->
        <div class="absolute top-4 left-4 flex gap-2">
          <button 
            @click="downloadImage"
            class="w-10 h-10 bg-white/10 backdrop-blur-md rounded-full flex items-center justify-center text-white hover:text-green-400 hover:bg-white/20 transition-all duration-300 border border-white/20"
            title="Télécharger l'image"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
          </button>
          
          <button 
            @click="openImageInNewTab"
            class="w-10 h-10 bg-white/10 backdrop-blur-md rounded-full flex items-center justify-center text-white hover:text-blue-400 hover:bg-white/20 transition-all duration-300 border border-white/20"
            title="Ouvrir dans un nouvel onglet"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
            </svg>
          </button>
        </div>
      </div>
    </div>

    <!-- Modal de confirmation de suppression -->
    <div v-if="showDeleteConfirmModal" class="fixed inset-0 z-50 flex items-center justify-center p-4">
      <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" @click="cancelDeletePhoto"></div>
      <div class="relative bg-gradient-to-b from-slate-900 via-slate-800 to-slate-900 rounded-2xl border border-white/20 shadow-2xl max-w-md w-full p-8 animate-scale-in">
        <div class="text-center mb-8">
          <div class="w-16 h-16 bg-gradient-to-r from-red-500 to-pink-500 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg">
            <span class="text-3xl">🗑️</span>
          </div>
          <h2 class="text-2xl font-black text-white mb-2">Supprimer la photo</h2>
          <p class="text-gray-300">Êtes-vous sûr de vouloir supprimer votre photo de profil ?</p>
        </div>

        <div class="space-y-6">
          <!-- Aperçu de la photo actuelle -->
          <div class="bg-white/10 backdrop-blur-md rounded-xl p-4 border border-white/20">
            <p class="text-white font-semibold mb-3">Photo actuelle :</p>
            <div class="flex justify-center">
              <img 
                :src="profilePictureUrl" 
                alt="Photo de profil actuelle" 
                class="w-20 h-20 rounded-full object-cover border-2 border-white/20"
              />
            </div>
          </div>

          <!-- Message d'avertissement -->
          <div class="bg-red-500/20 border border-red-500/30 rounded-xl p-4">
            <div class="flex items-start gap-3">
              <svg class="w-5 h-5 text-red-400 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z" />
              </svg>
              <div>
                <p class="text-red-400 font-semibold">Attention</p>
                <p class="text-red-300 text-sm mt-1">Cette action est irréversible. Vous devrez télécharger une nouvelle photo si vous changez d'avis.</p>
              </div>
            </div>
          </div>

          <!-- Boutons d'action -->
          <div class="flex gap-4 pt-4">
            <button
              @click="cancelDeletePhoto"
              class="flex-1 px-6 py-3 bg-white/10 text-gray-300 rounded-xl font-semibold hover:bg-white/20 transition-all duration-300"
            >
              Annuler
            </button>
            <button
              @click="confirmDeletePhoto"
              class="flex-1 px-6 py-3 bg-gradient-to-r from-red-500 to-pink-500 text-white rounded-xl font-semibold hover:from-red-600 hover:to-pink-600 transition-all duration-300"
            >
              Supprimer définitivement
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import { useUserStore } from '@/store/user';
import { useRouter } from 'vue-router';
import { useToast } from 'vue-toastification';

const userStore = useUserStore();
const router = useRouter();
const toast = useToast();
const user = computed(() => userStore.user || {});
const name = ref(user.value.name || '');
const password = ref('');
const password_confirmation = ref('');
const showPassword = ref(false);
const showPasswordConfirmation = ref(false);
const success = ref(false);
const error = ref('');
const successPwd = ref(false);
const errorPwd = ref('');
const profilePicture = ref(null);
const showLightbox = ref(false);
const showDeleteConfirmModal = ref(false);



const profilePictureUrl = computed(() => {
  if (profilePicture.value) {
    return URL.createObjectURL(profilePicture.value);
  }
  if (user.value.profile_picture) {
    return user.value.profile_picture.startsWith('http')
      ? user.value.profile_picture
      : `${import.meta.env.VITE_BACKEND_URL || 'http://localhost:8000'}/storage/${user.value.profile_picture}`;
  }
  return 'https://ui-avatars.com/api/?name=' + encodeURIComponent(user.value.name || 'User');
});

const onFileChange = (e) => {
  const file = e.target.files[0];
  if (file) {
    profilePicture.value = file;
  }
};

const updateProfile = async () => {
  success.value = false;
  error.value = '';
  try {
    await userStore.updateProfile({ name: name.value, profile_picture: profilePicture.value });
    success.value = true;
    profilePicture.value = null;
    toast.success('Profil mis à jour avec succès !');
  } catch (e) {
    error.value = e.response?.data?.message || 'Erreur lors de la mise à jour.';
    toast.error('Erreur lors de la mise à jour du profil.');
  }
};

const updatePassword = async () => {
  successPwd.value = false;
  errorPwd.value = '';
  if (password.value !== password_confirmation.value) {
    errorPwd.value = 'Les mots de passe ne correspondent pas.';
    toast.error('Les mots de passe ne correspondent pas.');
    return;
  }
  try {
    await userStore.updatePassword({ password: password.value, password_confirmation: password_confirmation.value });
    successPwd.value = true;
    password.value = '';
    password_confirmation.value = '';
    toast.success('Mot de passe mis à jour avec succès !');
  } catch (e) {
    errorPwd.value = e.response?.data?.message || 'Erreur lors du changement de mot de passe.';
    toast.error('Erreur lors du changement de mot de passe.');
  }
};

const goToProfile = () => {
  router.push('/profile');
};

const deletePhoto = () => {
  showDeleteConfirmModal.value = true;
};

const confirmDeletePhoto = async () => {
  try {
    await userStore.deleteProfilePhoto();
    profilePicture.value = null;
    showDeleteConfirmModal.value = false;
    toast.success('Photo de profil supprimée avec succès !');
  } catch (e) {
    toast.error('Erreur lors de la suppression de la photo de profil.');
  }
};

const cancelDeletePhoto = () => {
  showDeleteConfirmModal.value = false;
};

// Fonction pour ouvrir le lightbox
const openLightbox = () => {
  showLightbox.value = true;
};

// Fonction pour télécharger l'image
const downloadImage = () => {
  const link = document.createElement('a');
  link.href = profilePictureUrl.value;
  link.download = `photo_profil_${user.value.name || 'user'}.jpg`;
  document.body.appendChild(link);
  link.click();
  document.body.removeChild(link);
  toast.success('Image téléchargée avec succès !');
};

// Fonction pour ouvrir l'image dans un nouvel onglet
const openImageInNewTab = () => {
  window.open(profilePictureUrl.value, '_blank');
};

// Fonction pour fermer le lightbox
const closeLightbox = () => {
  showLightbox.value = false;
};

// Gestion des événements clavier pour le lightbox
const handleKeydown = (event) => {
  if (showLightbox.value && event.key === 'Escape') {
    closeLightbox();
  }
};

// Ajouter/retirer l'écouteur d'événements clavier
import { onMounted, onUnmounted } from 'vue';

onMounted(() => {
  document.addEventListener('keydown', handleKeydown);
});

onUnmounted(() => {
  document.removeEventListener('keydown', handleKeydown);
});
</script> 

<style scoped>
/* Animations personnalisées */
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

@keyframes fadeIn {
  from {
    opacity: 0;
  }
  to {
    opacity: 1;
  }
}

@keyframes scaleIn {
  from {
    opacity: 0;
    transform: scale(0.8);
  }
  to {
    opacity: 1;
    transform: scale(1);
  }
}

/* Classes d'animation */
.animate-fade-in-up {
  animation: fadeInUp 0.4s ease-out forwards;
}

.animate-fade-in {
  animation: fadeIn 0.3s ease-out forwards;
}

.animate-scale-in {
  animation: scaleIn 0.4s cubic-bezier(0.4, 0, 0.2, 1) forwards;
}

/* Glassmorphism */
.backdrop-blur-md {
  backdrop-filter: blur(12px);
  -webkit-backdrop-filter: blur(12px);
}

/* Gradients personnalisés */
.bg-gradient-to-r.from-orange-500.to-red-500 {
  background: linear-gradient(135deg, #f97316 0%, #ef4444 100%);
}

.bg-gradient-to-r.from-orange-400.to-red-400 {
  background: linear-gradient(135deg, #fb923c 0%, #f87171 100%);
}

.bg-gradient-to-r.from-purple-500.to-pink-500 {
  background: linear-gradient(135deg, #a855f7 0%, #ec4899 100%);
}

.bg-gradient-to-r.from-blue-500.to-purple-500 {
  background: linear-gradient(135deg, #3b82f6 0%, #a855f7 100%);
}

/* Ombres personnalisées */
.shadow-2xl {
  box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
}

/* Transitions optimisées */
.transition-all {
  transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
}

.transition-transform {
  transition: transform 0.2s cubic-bezier(0.4, 0, 0.2, 1);
}

.transition-opacity {
  transition: opacity 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

/* Effets de texte */
.bg-clip-text {
  -webkit-background-clip: text;
  background-clip: text;
}

.drop-shadow-2xl {
  filter: drop-shadow(0 25px 25px rgba(0, 0, 0, 0.15));
}

/* Hover effects */
.hover\:scale-105:hover {
  transform: scale(1.05);
}

.hover\:from-orange-600:hover {
  background: linear-gradient(135deg, #ea580c 0%, #dc2626 100%);
}

.hover\:to-red-600:hover {
  background: linear-gradient(135deg, #ea580c 0%, #dc2626 100%);
}

.hover\:from-purple-600:hover {
  background: linear-gradient(135deg, #9333ea 0%, #db2777 100%);
}

.hover\:to-pink-600:hover {
  background: linear-gradient(135deg, #9333ea 0%, #db2777 100%);
}

.hover\:from-blue-600:hover {
  background: linear-gradient(135deg, #2563eb 0%, #9333ea 100%);
}

.hover\:to-purple-600:hover {
  background: linear-gradient(135deg, #2563eb 0%, #9333ea 100%);
}

/* Background effects */
.bg-white\/10 {
  background-color: rgba(255, 255, 255, 0.1);
}

.bg-white\/20 {
  background-color: rgba(255, 255, 255, 0.2);
}

.bg-black\/20 {
  background-color: rgba(0, 0, 0, 0.2);
}

.bg-black\/90 {
  background-color: rgba(0, 0, 0, 0.9);
}

/* Border effects */
.border-white\/20 {
  border-color: rgba(255, 255, 255, 0.2);
}

.border-white\/30 {
  border-color: rgba(255, 255, 255, 0.3);
}

/* Focus states pour l'accessibilité */
button:focus,
a:focus,
input:focus {
  outline: 2px solid #f97316;
  outline-offset: 2px;
}

/* Group hover effects */
.group:hover .group-hover\:scale-105 {
  transform: scale(1.05);
}

.group:hover .group-hover\:bg-black\/20 {
  background-color: rgba(0, 0, 0, 0.2);
}

.group:hover .group-hover\:opacity-100 {
  opacity: 1;
}

/* Responsive design */
@media (max-width: 768px) {
  .text-5xl {
    font-size: 3rem;
  }
  
  .text-6xl {
    font-size: 3.5rem;
  }
}

/* Z-index management */
.z-10 {
  z-index: 10;
}

.z-50 {
  z-index: 50;
}

/* Optimisations de performance */
* {
  will-change: auto;
}

.group:hover * {
  will-change: transform, opacity;
}

/* Animations d'entrée pour les sections */
.animate-fade-in-up:nth-child(1) { animation-delay: 0.1s; }
.animate-fade-in-up:nth-child(2) { animation-delay: 0.2s; }
.animate-fade-in-up:nth-child(3) { animation-delay: 0.3s; }
</style> 