# Configuration Google OAuth

## Étapes pour configurer l'authentification Google

### 1. Créer un projet Google Cloud Console

1. Allez sur [Google Cloud Console](https://console.cloud.google.com/)
2. Créez un nouveau projet ou sélectionnez un projet existant
3. Activez l'API Google+ API

### 2. Configurer les identifiants OAuth

1. Dans le menu, allez à "APIs & Services" > "Credentials"
2. Cliquez sur "Create Credentials" > "OAuth 2.0 Client IDs"
3. Configurez l'écran de consentement OAuth si nécessaire
4. Créez un identifiant client OAuth 2.0 :
   - **Application type** : Web application
   - **Name** : FIVE CITY SPORTS
   - **Authorized redirect URIs** : `http://localhost:8000/api/auth/google/callback`

### 3. Configurer les variables d'environnement

Ajoutez ces variables dans votre fichier `.env` :

```env
# Google OAuth Configuration
GOOGLE_CLIENT_ID=your_google_client_id_here
GOOGLE_CLIENT_SECRET=your_google_client_secret_here
GOOGLE_REDIRECT_URI=http://localhost:8000/api/auth/google/callback
```

### 4. Configuration de l'email

Pour que la vérification d'email fonctionne, configurez votre service d'email dans `.env` :

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your_email@gmail.com
MAIL_PASSWORD=your_app_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your_email@gmail.com
MAIL_FROM_NAME="FIVE CITY SPORTS"
```

### 5. Générer la clé d'application

```bash
php artisan key:generate
```

### 6. Exécuter les migrations

```bash
php artisan migrate
```

## Fonctionnalités implémentées

### ✅ Vérification d'email
- Envoi automatique d'email de vérification lors de l'inscription
- Page dédiée pour la vérification d'email
- Possibilité de renvoyer l'email de vérification
- Vérification automatique du statut

### ✅ Authentification Google
- Connexion/inscription avec Google
- Gestion automatique des utilisateurs existants
- Vérification automatique de l'email via Google
- Intégration complète avec le système d'authentification

### ✅ Améliorations de sécurité
- Implémentation de MustVerifyEmail
- Gestion des tokens d'authentification
- Validation des données
- Gestion des erreurs

## Routes disponibles

### Authentification
- `POST /api/register` - Inscription
- `POST /api/login` - Connexion
- `POST /api/logout` - Déconnexion

### Google OAuth
- `GET /api/auth/google` - Redirection vers Google
- `GET /api/auth/google/callback` - Callback Google

### Vérification d'email
- `GET /api/email/verify` - Vérifier le statut
- `POST /api/email/verification-notification` - Renvoyer l'email
- `GET /api/email/verify/{id}/{hash}` - Vérifier l'email

## Pages frontend

- `/register` - Page d'inscription avec Google OAuth
- `/login` - Page de connexion avec Google OAuth
- `/verify-email` - Page de vérification d'email 