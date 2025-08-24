# FIVE CITY SPORTS - Application de Réservation de Terrains

## 🏟️ Description du Projet

**Five City Sports** est une application web moderne de réservation de terrains de sport au Togo, spécialement conçue pour le football dans les localités d'Adidogome et Djidjolé. L'application permet aux utilisateurs de réserver des terrains, négocier les prix, effectuer des paiements et évaluer leurs expériences.

## 🛠️ Stack Technique

- **Backend**: Laravel 10 (PHP 8.1+)
- **Frontend**: Vue.js 3 + Vite
- **Base de données**: PostgreSQL 13+
- **Temps réel**: Laravel Echo + Pusher
- **Authentification**: Laravel Sanctum
- **Paiements**: FedaPay (Mixx by Yas et Flooz)
- **UI/UX**: Tailwind CSS + Vuetify
- **Notifications**: Vue Toastification

## 📋 Prérequis

Avant de commencer, assurez-vous d'avoir installé :

- **PHP** 8.1 ou supérieur
- **Composer** 2.0 ou supérieur
- **Node.js** 16.0 ou supérieur
- **npm** ou **yarn**
- **PostgreSQL** 13 ou supérieur
- **Git**

## 🚀 Installation Rapide

### 1. Cloner le projet

```bash
git clone <url-du-repo>
cd RESERVATION
```

### 2. Configuration Backend (Laravel)

```bash
# Aller dans le dossier backend
cd backend

# Installer les dépendances PHP
composer install

# Copier le fichier d'environnement
cp .env.example .env

# Générer la clé d'application
php artisan key:generate

# Configurer la base de données dans .env
# DB_CONNECTION=pgsql
# DB_HOST=127.0.0.1
# DB_PORT=5432
# DB_DATABASE=gest_terrain
# DB_USERNAME=votre_username
# DB_PASSWORD=votre_password

# Créer la base de données PostgreSQL
createdb gest_terrain

# Exécuter les migrations
php artisan migrate

# Exécuter les seeders pour les données de test
php artisan db:seed

# Créer le lien symbolique pour le stockage
php artisan storage:link

# Démarrer le serveur de développement
php artisan serve
```

### 3. Configuration Frontend (Vue.js)

```bash
# Aller dans le dossier frontend
cd frontend

# Installer les dépendances Node.js
npm install

# Copier le fichier d'environnement
cp .env.example .env

# Configurer les variables d'environnement dans .env
# VITE_API_URL=http://localhost:8000/api
# VITE_APP_NAME="Five City Sports"

# Démarrer le serveur de développement
npm run dev
```

## ⚙️ Configuration Détaillée

### Variables d'Environnement Backend (.env)

```env
APP_NAME="Five City Sports"
APP_ENV=local
APP_KEY=base64:votre_clé_générée
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=gest_terrain
DB_USERNAME=votre_username
DB_PASSWORD=votre_password

BROADCAST_DRIVER=pusher
CACHE_DRIVER=file
FILESYSTEM_DISK=local
QUEUE_CONNECTION=sync
SESSION_DRIVER=file
SESSION_LIFETIME=120

MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"

PUSHER_APP_ID=votre_app_id
PUSHER_APP_KEY=votre_app_key
PUSHER_APP_SECRET=votre_app_secret
PUSHER_HOST=
PUSHER_PORT=443
PUSHER_SCHEME=https
PUSHER_APP_CLUSTER=mt1

FEDAPAY_PUBLIC_KEY=votre_clé_publique_fedapay
FEDAPAY_ENVIRONMENT=sandbox
```

### Variables d'Environnement Frontend (.env)

```env
VITE_API_URL=http://localhost:8000/api
VITE_APP_NAME="Five City Sports"
VITE_PUSHER_APP_KEY=votre_app_key
VITE_PUSHER_HOST=127.0.0.1
VITE_PUSHER_PORT=6001
VITE_PUSHER_SCHEME=http
VITE_PUSHER_APP_CLUSTER=mt1
```

## 👥 Comptes de Test

Après avoir exécuté les seeders, vous aurez accès aux comptes suivants :

### Superadmin
- **Email**: superadmin@example.com
- **Mot de passe**: password
- **Accès**: `/superadmin`

### Admin (Djidjolé)
- **Email**: admin_djidjole@example.com
- **Mot de passe**: password
- **Accès**: `/admin`

### Client
- **Email**: client@example.com
- **Mot de passe**: password
- **Accès**: `/client/dashboard`

## 🎯 Fonctionnalités Principales

### 🔐 Authentification
- Inscription/Connexion avec email
- Vérification d'email
- Récupération de mot de passe
- Authentification par Google (optionnel)

### 🏟️ Gestion des Terrains
- Création et modification de terrains
- Upload d'images multiples
- Tarification jour/nuit (06h00-18h00 / 18h00-06h00)
- Gestion par localité

### 📅 Système de Réservation
- Réservation de créneaux horaires
- Vérification des disponibilités
- Calcul automatique des tarifs
- Statuts : en attente, approuvée, rejetée, payée, terminée

### 💬 Négociation en Temps Réel
- Chat instantané entre clients et admins
- Proposition de prix alternatifs
- Historique des négociations
- Notifications en temps réel

### 💳 Système de Paiement
- Intégration FedaPay (Mixx by Yas)
- Simulation TMoney
- Génération de reçus PDF
- QR codes pour vérification

### ⭐ Système d'Évaluation
- Notation de 1 à 5 étoiles
- Commentaires optionnels
- Modération des avis par les admins
- Calcul des moyennes

### 📊 Tableaux de Bord
- **Client**: Historique, réservations en cours, statistiques
- **Admin**: Gestion locale, validation, modération
- **Superadmin**: Supervision globale, rapports, gestion des admins

## 🔄 Workflow Typique

1. **Client** consulte les terrains disponibles
2. **Client** réserve un créneau horaire
3. **Admin** reçoit la demande et peut :
   - Approuver directement
   - Proposer un prix alternatif
   - Rejeter avec motif
4. **Client** effectue le paiement (si approuvé)
5. **Client** utilise le terrain
6. **Client** évalue son expérience

## 🛠️ Commandes Utiles

### Backend (Laravel)

```bash
# Créer un nouvel admin
php artisan make:admin

# Mettre à jour les réservations expirées
php artisan reservations:update-expired

# Créer les réservations d'abonnements
php artisan subscriptions:create-reservations

# Vider le cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear

# Regénérer l'autoloader
composer dump-autoload
```

### Frontend (Vue.js)

```bash
# Build de production
npm run build

# Preview du build
npm run preview

# Linting
npm run lint

# Formatage du code
npm run format
```

## 🧪 Tests

### Backend
```bash
cd backend
php artisan test
```

### Frontend
```bash
cd frontend
npm run test
```

## 📁 Structure du Projet

```
RESERVATION/
├── backend/                 # Application Laravel
│   ├── app/
│   │   ├── Console/        # Commandes artisan
│   │   ├── Events/         # Événements temps réel
│   │   ├── Http/           # Contrôleurs et middleware
│   │   ├── Models/         # Modèles Eloquent
│   │   └── Notifications/  # Notifications email
│   ├── database/
│   │   ├── migrations/     # Migrations de base de données
│   │   └── seeders/        # Données de test
│   └── routes/
│       └── api.php         # Routes API
├── frontend/               # Application Vue.js
│   ├── src/
│   │   ├── components/     # Composants réutilisables
│   │   ├── views/          # Pages de l'application
│   │   ├── router/         # Configuration des routes
│   │   ├── store/          # Gestion d'état (Pinia)
│   │   └── utils/          # Utilitaires
│   └── public/             # Assets statiques
└── README.md              # Ce fichier
```

## 🚨 Dépannage

### Problèmes Courants

#### Erreur de connexion à la base de données
```bash
# Vérifier que PostgreSQL est démarré
sudo systemctl start postgresql

# Vérifier les paramètres de connexion dans .env
# Tester la connexion
php artisan tinker
DB::connection()->getPdo();
```

#### Erreur de permissions sur le stockage
```bash
# Donner les bonnes permissions
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

#### Erreur de dépendances frontend
```bash
# Supprimer node_modules et réinstaller
rm -rf node_modules package-lock.json
npm install
```

#### Erreur de cache Laravel
```bash
# Vider tous les caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

## 🔧 Configuration Production

### Backend
```bash
# Optimiser pour la production
composer install --optimize-autoloader --no-dev
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Frontend
```bash
# Build de production
npm run build
```

### Serveur Web
- Configurer un serveur web (Apache/Nginx)
- Pointer vers le dossier `backend/public`
- Configurer les redirections pour le SPA Vue.js

## 📞 Support

Pour toute question ou problème :

- **Email**: support@fivecitysports.com
- **Documentation API**: `/api/documentation` (si disponible)
- **Issues**: Utilisez le système d'issues du projet

## 📄 Licence

Ce projet est sous licence MIT. Voir le fichier `LICENSE` pour plus de détails.

## 🤝 Contribution

Les contributions sont les bienvenues ! Veuillez :

1. Fork le projet
2. Créer une branche pour votre fonctionnalité
3. Commiter vos changements
4. Pousser vers la branche
5. Ouvrir une Pull Request

---

**Five City Sports** - L'excellence sportive au Togo ⚽
