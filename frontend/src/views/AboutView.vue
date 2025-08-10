<template>
  <div class="min-h-screen bg-gradient-to-br from-slate-900 via-purple-900 to-slate-900">
    <!-- Background animé -->
    <div class="absolute inset-0 pointer-events-none">
      <div class="absolute inset-0 bg-gradient-to-r from-orange-500/10 to-red-500/10"></div>
      <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?auto=format&fit=crop&w=1200&q=80')] bg-cover bg-center opacity-10"></div>
      <div class="absolute inset-0 bg-black/20"></div>
    </div>

    <!-- Contenu principal -->
    <div class="relative z-20 py-20 px-4">
      <div class="max-w-6xl mx-auto">
        <!-- Header spectaculaire -->
        <div class="text-center mb-16 animate-fade-in-up">
          <h1 class="text-5xl md:text-6xl font-black text-white mb-6 drop-shadow-2xl">
            À propos de <br><span class="bg-gradient-to-r from-orange-300 to-red-300 bg-clip-text text-transparent">FIVE CITY SPORTS</span>
          </h1>
          <p class="text-xl text-gray-300 max-w-3xl mx-auto leading-relaxed">
            Entreprise émergente togolaise spécialisée dans la gestion et la mise à disposition de terrains de sport, avec des infrastructures stratégiquement implantées à Djidjolé et Adidogome.
          </p>
        </div>

        <!-- Section Histoire et Mission -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-16">
          <!-- Notre Histoire -->
          <div class="bg-white/10 backdrop-blur-md rounded-2xl p-8 border border-white/20 shadow-2xl animate-fade-in-up">
            <div class="w-16 h-16 bg-gradient-to-r from-orange-500 to-red-500 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-lg">
              <span class="text-3xl">🏟️</span>
            </div>
            <h2 class="text-2xl font-black text-white mb-4 text-center">Notre Histoire</h2>
            <p class="text-gray-300 text-lg leading-relaxed">
              FIVE CITY SPORTS est une structure dynamique et innovante qui offre des services sur mesure pour la coordination et la réservation de terrains, en collaboration avec des partenaires locaux et des propriétaires de sites.
            </p>
          </div>

          <!-- Mission -->
          <div class="bg-white/10 backdrop-blur-md rounded-2xl p-8 border border-white/20 shadow-2xl animate-fade-in-up">
            <div class="w-16 h-16 bg-gradient-to-r from-green-500 to-emerald-500 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-lg">
              <span class="text-3xl">🎯</span>
            </div>
            <h2 class="text-2xl font-black text-white mb-4 text-center">Notre Mission</h2>
            <p class="text-gray-300 text-lg leading-relaxed">
              Assurer un accès fiable et organisé aux terrains de sport, offrir des services de réservation fiables, rendre l'accès abordable et contribuer au développement du sport au Togo.
            </p>
          </div>
        </div>

        <!-- Section Services -->
        <div class="bg-white/10 backdrop-blur-md rounded-2xl p-8 border border-white/20 shadow-2xl mb-16 animate-fade-in-up">
          <h2 class="text-3xl font-black text-white mb-8 text-center">Nos Services</h2>
          
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Réservations 24h/24 -->
            <div class="bg-white/10 backdrop-blur-md rounded-xl p-6 border border-white/20">
              <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-cyan-500 rounded-xl flex items-center justify-center mx-auto mb-4 shadow-lg">
                <span class="text-2xl">⏰</span>
              </div>
              <h3 class="text-lg font-bold text-white mb-3 text-center">Réservations 24h/24</h3>
              <p class="text-gray-300 text-sm text-center">Système de réservations manuelles disponibles en permanence pour planifier vos activités sportives.</p>
            </div>

            <!-- Terrains de Football -->
            <div class="bg-white/10 backdrop-blur-md rounded-xl p-6 border border-white/20">
              <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-emerald-500 rounded-xl flex items-center justify-center mx-auto mb-4 shadow-lg">
                <span class="text-2xl">⚽</span>
              </div>
              <h3 class="text-lg font-bold text-white mb-3 text-center">Terrains de Football</h3>
              <p class="text-gray-300 text-sm text-center">Infrastructures spécialement conçues pour le football, les entraînements d'équipes et les matchs amicaux.</p>
            </div>

            <!-- Activités Variées -->
            <div class="bg-white/10 backdrop-blur-md rounded-xl p-6 border border-white/20">
              <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-pink-500 rounded-xl flex items-center justify-center mx-auto mb-4 shadow-lg">
                <span class="text-2xl">💪</span>
              </div>
              <h3 class="text-lg font-bold text-white mb-3 text-center">Activités Variées</h3>
              <p class="text-gray-300 text-sm text-center">Fitness en plein air, yoga en groupe, afro dance, strong nation et bien plus encore.</p>
            </div>

            <!-- Événements Communautaires -->
            <div class="bg-white/10 backdrop-blur-md rounded-xl p-6 border border-white/20">
              <div class="w-12 h-12 bg-gradient-to-r from-yellow-500 to-orange-500 rounded-xl flex items-center justify-center mx-auto mb-4 shadow-lg">
                <span class="text-2xl">🎉</span>
              </div>
              <h3 class="text-lg font-bold text-white mb-3 text-center">Événements Communautaires</h3>
              <p class="text-gray-300 text-sm text-center">Tournois caritatifs, compétitions locales et initiatives pour soutenir des causes locales.</p>
            </div>

            <!-- Accompagnement Personnalisé -->
            <div class="bg-white/10 backdrop-blur-md rounded-xl p-6 border border-white/20">
              <div class="w-12 h-12 bg-gradient-to-r from-indigo-500 to-purple-500 rounded-xl flex items-center justify-center mx-auto mb-4 shadow-lg">
                <span class="text-2xl">🤝</span>
              </div>
              <h3 class="text-lg font-bold text-white mb-3 text-center">Accompagnement Personnalisé</h3>
              <p class="text-gray-300 text-sm text-center">Services sur mesure pour répondre aux besoins spécifiques de chaque utilisateur.</p>
            </div>

            <!-- Partenariats Locaux -->
            <div class="bg-white/10 backdrop-blur-md rounded-xl p-6 border border-white/20">
              <div class="w-12 h-12 bg-gradient-to-r from-teal-500 to-blue-500 rounded-xl flex items-center justify-center mx-auto mb-4 shadow-lg">
                <span class="text-2xl">🤝</span>
              </div>
              <h3 class="text-lg font-bold text-white mb-3 text-center">Partenariats Locaux</h3>
              <p class="text-gray-300 text-sm text-center">Collaboration avec des partenaires locaux et des propriétaires de sites pour une offre optimale.</p>
            </div>
          </div>
        </div>

        <!-- Section Réalisations -->
        <div class="bg-white/10 backdrop-blur-md rounded-2xl p-8 border border-white/20 shadow-2xl mb-16 animate-fade-in-up">
          <h2 class="text-3xl font-black text-white mb-8 text-center">Nos Réalisations</h2>
          
          <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Maracana League -->
            <div class="bg-white/10 backdrop-blur-md rounded-xl p-6 border border-white/20">
              <div class="w-full h-48 bg-gradient-to-r from-green-500/20 to-emerald-500/20 rounded-xl mb-4 flex items-center justify-center">
                <span class="text-6xl">⚽</span>
                <!-- Placeholder pour image: https://via.placeholder.com/400x200/22c55e/ffffff?text=Maracana+League -->
              </div>
              <h3 class="text-xl font-bold text-white mb-3">Maracana League</h3>
              <p class="text-gray-300 leading-relaxed">Organisation de la Maracana League sur nos terrains, une compétition visant à promouvoir le football local et à renforcer la communauté sportive.</p>
            </div>

            <!-- Match de l'Influence -->
            <div class="bg-white/10 backdrop-blur-md rounded-xl p-6 border border-white/20">
              <div class="w-full h-48 bg-gradient-to-r from-blue-500/20 to-cyan-500/20 rounded-xl mb-4 flex items-center justify-center">
                <span class="text-6xl">🏆</span>
                <!-- Placeholder pour image: https://via.placeholder.com/400x200/3b82f6/ffffff?text=Match+de+l%27Influence -->
              </div>
              <h3 class="text-xl font-bold text-white mb-3">Match de l'Influence</h3>
              <p class="text-gray-300 leading-relaxed">Tenue du match Entrepreneurs vs Acteurs du Showbiz, favorisant les liens entre la jeunesse et les entrepreneurs, contribuant au développement mutuel.</p>
            </div>

            <!-- 4 Quart Temps -->
            <div class="bg-white/10 backdrop-blur-md rounded-xl p-6 border border-white/20">
              <div class="w-full h-48 bg-gradient-to-r from-purple-500/20 to-pink-500/20 rounded-xl mb-4 flex items-center justify-center">
                <span class="text-6xl">💃</span>
                <!-- Placeholder pour image: https://via.placeholder.com/400x200/a855f7/ffffff?text=4+Quart+Temps -->
              </div>
              <h3 class="text-xl font-bold text-white mb-3">4 Quart Temps</h3>
              <p class="text-gray-300 leading-relaxed">Initiative visant à encourager les activités sportives variées comme la mobilité, l'afro dance, le strong nation et l'aérobic pour dynamiser l'utilisation des terrains.</p>
            </div>

            <!-- Partenariat Healtheatfitness -->
            <div class="bg-white/10 backdrop-blur-md rounded-xl p-6 border border-white/20">
              <div class="w-full h-48 bg-gradient-to-r from-orange-500/20 to-red-500/20 rounded-xl mb-4 flex items-center justify-center">
                <span class="text-6xl">💪</span>
                <!-- Placeholder pour image: https://via.placeholder.com/400x200/f97316/ffffff?text=Healtheatfitness -->
              </div>
              <h3 class="text-xl font-bold text-white mb-3">Partenariat Healtheatfitness</h3>
              <p class="text-gray-300 leading-relaxed">Établissement d'un partenariat renforçant les efforts pour promouvoir la santé et le fitness à travers des programmes sur nos terrains.</p>
            </div>
          </div>
        </div>

        <!-- Section Localisation -->
        <div class="bg-white/10 backdrop-blur-md rounded-2xl p-8 border border-white/20 shadow-2xl mb-16 animate-fade-in-up">
          <h2 class="text-3xl font-black text-white mb-8 text-center">Nos Localisations</h2>
          
          <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Djidjolé -->
            <div class="bg-white/10 backdrop-blur-md rounded-xl p-6 border border-white/20">
              <div class="w-full h-48 bg-gradient-to-r from-green-500/20 to-emerald-500/20 rounded-xl mb-4 flex items-center justify-center">
                <span class="text-6xl">📍</span>
                <!-- Placeholder pour image: https://via.placeholder.com/400x200/22c55e/ffffff?text=Djidjolé -->
              </div>
              <h3 class="text-xl font-bold text-white mb-3">Djidjolé</h3>
              <p class="text-gray-300 leading-relaxed">Quartier dynamique de Lomé où la passion pour le sport est omniprésente. Nos terrains sont stratégiquement implantés pour servir cette communauté sportive active.</p>
            </div>

            <!-- Adidogome -->
            <div class="bg-white/10 backdrop-blur-md rounded-xl p-6 border border-white/20">
              <div class="w-full h-48 bg-gradient-to-r from-blue-500/20 to-cyan-500/20 rounded-xl mb-4 flex items-center justify-center">
                <span class="text-6xl">📍</span>
                <!-- Placeholder pour image: https://via.placeholder.com/400x200/3b82f6/ffffff?text=Adidogome -->
              </div>
              <h3 class="text-xl font-bold text-white mb-3">Adidogome</h3>
              <p class="text-gray-300 leading-relaxed">Zone stratégique de Lomé offrant un accès facile aux infrastructures sportives. Nos terrains répondent aux besoins croissants des amateurs de sport de ce quartier animé.</p>
            </div>
          </div>
        </div>

        <!-- Section Vision -->
        <div class="bg-white/10 backdrop-blur-md rounded-2xl p-8 border border-white/20 shadow-2xl mb-16 animate-fade-in-up">
          <div class="text-center">
            <div class="w-20 h-20 bg-gradient-to-r from-purple-500 to-pink-500 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-lg">
              <span class="text-4xl">🌟</span>
            </div>
            <h2 class="text-3xl font-black text-white mb-6">Notre Vision</h2>
            <p class="text-gray-300 text-xl leading-relaxed max-w-4xl mx-auto">
              Devenir la référence incontournable pour la réservation de terrains de sport en Afrique de l'Ouest, en connectant les passionnés aux meilleures infrastructures et en contribuant activement au développement du sport au Togo.
            </p>
          </div>
        </div>

        <!-- Contact -->
        <div class="bg-white/10 backdrop-blur-md rounded-2xl p-8 border border-white/20 shadow-2xl mb-16 animate-fade-in-up">
          <h2 class="text-3xl font-black text-white mb-8 text-center">Nous Contacter</h2>
          
          <!-- Téléphones -->
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <div class="bg-white/10 backdrop-blur-md rounded-xl p-6 border border-white/20">
              <div class="flex items-center gap-4 mb-4">
                <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-emerald-500 rounded-xl flex items-center justify-center shadow-lg">
                  <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z"/>
                  </svg>
                </div>
                <div>
                  <h3 class="text-white font-semibold">Téléphone 1</h3>
                  <p class="text-gray-300">+228 92 41 22 22</p>
                </div>
              </div>
            </div>

            <div class="bg-white/10 backdrop-blur-md rounded-xl p-6 border border-white/20">
              <div class="flex items-center gap-4 mb-4">
                <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-emerald-500 rounded-xl flex items-center justify-center shadow-lg">
                  <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z"/>
                  </svg>
                </div>
                <div>
                  <h3 class="text-white font-semibold">Téléphone 2</h3>
                  <p class="text-gray-300">+228 90 07 70 52</p>
                </div>
              </div>
            </div>
          </div>

          <!-- Réseaux sociaux -->
          <div class="flex flex-wrap justify-center gap-6">
            <a href="https://www.instagram.com/five_city_sports/" target="_blank" 
               class="flex items-center gap-3 px-6 py-3 bg-gradient-to-r from-pink-500 to-purple-500 text-white rounded-xl font-semibold hover:from-pink-600 hover:to-purple-600 transition-all duration-200 transform hover:scale-105">
          <img src="https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/instagram.svg" alt="Instagram" class="w-6 h-6" />
              <span class="font-bold">Instagram</span>
        </a>
            
            <a href="https://tiktok.com/@five_city_sports" target="_blank" 
               class="flex items-center gap-3 px-6 py-3 bg-gradient-to-r from-gray-800 to-gray-700 text-white rounded-xl font-semibold hover:from-gray-700 hover:to-gray-600 transition-all duration-200 transform hover:scale-105">
          <img src="https://cdn.jsdelivr.net/gh/simple-icons/simple-icons/icons/tiktok.svg" alt="TikTok" class="w-6 h-6" />
              <span class="font-bold">TikTok</span>
        </a>
      </div>
    </div>

        <!-- FAQ -->
        <div class="bg-white/10 backdrop-blur-md rounded-2xl p-8 border border-white/20 shadow-2xl animate-fade-in-up">
          <h2 class="text-3xl font-black text-white mb-8 text-center">Questions Fréquentes</h2>
          
          <div class="space-y-6">
            <div class="bg-white/10 backdrop-blur-md rounded-xl p-6 border border-white/20">
              <div class="flex items-start gap-4">
                <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-cyan-500 rounded-xl flex items-center justify-center shadow-lg flex-shrink-0">
                  <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                  </svg>
                </div>
                <div>
                  <h3 class="text-xl font-bold text-white mb-3">Comment réserver un terrain ?</h3>
                  <p class="text-gray-300 leading-relaxed">Créez un compte, choisissez un terrain, sélectionnez un créneau et validez votre réservation en ligne en quelques clics simples.</p>
                </div>
              </div>
            </div>
            
            <div class="bg-white/10 backdrop-blur-md rounded-xl p-6 border border-white/20">
              <div class="flex items-start gap-4">
                <div class="w-10 h-10 bg-gradient-to-r from-green-500 to-emerald-500 rounded-xl flex items-center justify-center shadow-lg flex-shrink-0">
                  <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4V2a1 1 0 011-1h8a1 1 0 011 1v2m-9 0h10m-10 0a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V6a2 2 0 00-2-2"/>
                  </svg>
                </div>
                <div>
                  <h3 class="text-xl font-bold text-white mb-3">Quels sports sont disponibles ?</h3>
                  <p class="text-gray-300 leading-relaxed">Football, fitness en plein air, yoga, afro dance, strong nation, aérobic et bien d'autres activités pour satisfaire tous les passionnés !</p>
                </div>
              </div>
            </div>
            
            <div class="bg-white/10 backdrop-blur-md rounded-xl p-6 border border-white/20">
              <div class="flex items-start gap-4">
                <div class="w-10 h-10 bg-gradient-to-r from-purple-500 to-pink-500 rounded-xl flex items-center justify-center shadow-lg flex-shrink-0">
                  <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                  </svg>
                </div>
                <div>
                  <h3 class="text-xl font-bold text-white mb-3">Comment contacter le support ?</h3>
                  <p class="text-gray-300 leading-relaxed">Par téléphone, via nos réseaux sociaux Instagram et TikTok, ou bientôt via notre formulaire de contact en ligne.</p>
                </div>
              </div>
            </div>

            <div class="bg-white/10 backdrop-blur-md rounded-xl p-6 border border-white/20">
              <div class="flex items-start gap-4">
                <div class="w-10 h-10 bg-gradient-to-r from-yellow-500 to-orange-500 rounded-xl flex items-center justify-center shadow-lg flex-shrink-0">
                  <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                  </svg>
                </div>
                <div>
                  <h3 class="text-xl font-bold text-white mb-3">Les réservations sont-elles disponibles 24h/24 ?</h3>
                  <p class="text-gray-300 leading-relaxed">Oui, notre système de réservations est disponible en permanence pour vous permettre de planifier vos activités sportives à tout moment.</p>
                </div>
              </div>
            </div>
      </div>
      </div>
      </div>
    </div>
  </div>
</template>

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

/* Classes d'animation */
.animate-fade-in-up {
  animation: fadeInUp 0.4s ease-out forwards;
}

/* Glassmorphism */
.backdrop-blur-md {
  backdrop-filter: blur(12px);
  -webkit-backdrop-filter: blur(12px);
}

/* Gradients personnalisés */
.bg-gradient-to-r.from-orange-400.to-red-400 {
  background: linear-gradient(135deg, #fb923c 0%, #f87171 100%);
}

.bg-gradient-to-r.from-green-500.to-emerald-500 {
  background: linear-gradient(135deg, #22c55e 0%, #10b981 100%);
}

.bg-gradient-to-r.from-blue-500.to-cyan-500 {
  background: linear-gradient(135deg, #3b82f6 0%, #06b6d4 100%);
}

.bg-gradient-to-r.from-pink-500.to-purple-500 {
  background: linear-gradient(135deg, #ec4899 0%, #a855f7 100%);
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

.hover\:from-pink-600:hover {
  background: linear-gradient(135deg, #db2777 0%, #9333ea 100%);
}

.hover\:to-purple-600:hover {
  background: linear-gradient(135deg, #db2777 0%, #9333ea 100%);
}

.hover\:from-gray-900:hover {
  background: linear-gradient(135deg, #111827 0%, #000000 100%);
}

.hover\:to-black:hover {
  background: linear-gradient(135deg, #111827 0%, #000000 100%);
}

/* Background effects */
.bg-white\/10 {
  background-color: rgba(255, 255, 255, 0.1);
}

.bg-black\/20 {
  background-color: rgba(0, 0, 0, 0.2);
}

/* Border effects */
.border-white\/20 {
  border-color: rgba(255, 255, 255, 0.2);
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
.z-20 {
  z-index: 20;
}

/* Optimisations de performance */
* {
  will-change: auto;
}

.hover\:scale-105:hover {
  will-change: transform;
}

/* Animations d'entrée pour les sections */
.animate-fade-in-up:nth-child(1) { animation-delay: 0.1s; }
.animate-fade-in-up:nth-child(2) { animation-delay: 0.2s; }
.animate-fade-in-up:nth-child(3) { animation-delay: 0.3s; }
</style>
