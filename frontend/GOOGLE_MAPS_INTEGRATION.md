# Intégration Google Maps - FIVE CITY SPORTS

## 📍 Localisations actuelles

### Djidjolé
- **Quartier** : Djidjolé, Lomé, Togo
- **Description** : Quartier dynamique avec passion sportive
- **Coordonnées actuelles** : Coordonnées génériques (à remplacer)

### Adidogome  
- **Quartier** : Adidogome, Lomé, Togo
- **Description** : Zone stratégique avec accès facile aux infrastructures
- **Coordonnées actuelles** : Coordonnées génériques (à remplacer)

## 🗺️ Comment personnaliser les cartes

### 1. Obtenir les vraies coordonnées

1. **Aller sur Google Maps**
2. **Rechercher** : "Djidjolé, Lomé, Togo" et "Adidogome, Lomé, Togo"
3. **Clic droit** sur l'emplacement exact de vos terrains
4. **Copier les coordonnées** (ex: 6.1375, 1.2125)

### 2. Générer l'URL d'intégration

1. **Aller sur** : https://www.google.com/maps/embed/
2. **Entrer l'adresse** ou les coordonnées
3. **Personnaliser** la taille et les options
4. **Copier le code d'intégration** généré

### 3. Remplacer dans le code

Dans `frontend/src/views/AboutView.vue`, remplacer les URLs des iframes :

```html
<!-- Djidjolé -->
<iframe 
  src="VOTRE_URL_GOOGLE_MAPS_DJIDJOLE"
  width="100%" 
  height="100%" 
  style="border:0;" 
  :allowfullscreen="true" 
  :loading="'lazy'" 
  referrerpolicy="no-referrer-when-downgrade"
  class="rounded-xl">
</iframe>

<!-- Adidogome -->
<iframe 
  src="VOTRE_URL_GOOGLE_MAPS_ADIDOGOME"
  width="100%" 
  height="100%" 
  style="border:0;" 
  :allowfullscreen="true" 
  :loading="'lazy'" 
  referrerpolicy="no-referrer-when-downgrade"
  class="rounded-xl">
</iframe>
```

## 🎯 Options de personnalisation

### Zoom et centrage
- **Zoom** : 15-18 pour un niveau de détail optimal
- **Centrage** : Sur l'emplacement exact de vos terrains
- **Style** : Mode satellite ou carte standard

### Taille et responsive
- **Largeur** : 100% (responsive)
- **Hauteur** : 48 (h-48 = 192px)
- **Border radius** : rounded-xl pour un design moderne

## 🔗 Liens externes

Les boutons "Voir sur Google Maps" redirigent vers :
- **Djidjolé** : `https://maps.google.com/?q=Djidjolé,Lomé,Togo`
- **Adidogome** : `https://maps.google.com/?q=Adidogome,Lomé,Togo`

## 📱 Responsive design

- **Mobile** : Cartes en pleine largeur
- **Tablet** : Cartes côte à côte
- **Desktop** : Cartes côte à côte avec espacement optimal

## ⚠️ Notes importantes

1. **Clé API** : Les cartes embedées ne nécessitent pas de clé API Google Maps
2. **Limites** : Google Maps a des limites de requêtes pour les cartes embedées
3. **Performance** : Les cartes se chargent en lazy loading pour optimiser les performances
4. **Accessibilité** : Les iframes incluent des attributs d'accessibilité appropriés

## 🚀 Prochaines étapes

1. **Localiser** vos terrains exacts sur Google Maps
2. **Générer** les URLs d'intégration personnalisées
3. **Remplacer** les URLs génériques dans le code
4. **Tester** l'affichage sur différents appareils
5. **Ajuster** le zoom et le centrage selon vos besoins
