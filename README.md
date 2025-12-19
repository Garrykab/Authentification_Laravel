# API d'Authentification Laravel

API REST complète d'authentification basée sur Laravel 12 avec Laravel Sanctum, suivant les meilleures pratiques.

## 📋 Table des matières

- [Prérequis](#prérequis)
- [Installation](#installation)
- [Configuration](#configuration)
- [Documentation de l'API](#documentation-de-lapi)
- [Tests](#tests)
- [Sécurité](#sécurité)

## 🔧 Prérequis

- PHP 8.2 ou supérieur
- Composer
- Base de données (MySQL, PostgreSQL, ou SQLite)
- Extension PHP : BCMath, Ctype, Fileinfo, JSON, Mbstring, OpenSSL, PDO, Tokenizer, XML

## 🚀 Installation

1. **Cloner le projet** (si applicable)
```bash
git clone <repository-url>
cd Authentification
```

2. **Installer les dépendances**
```bash
composer install
```

3. **Configurer l'environnement**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Configurer la base de données**

Éditez le fichier `.env` et configurez votre base de données :
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=authentification
DB_USERNAME=root
DB_PASSWORD=
```

5. **Exécuter les migrations**
```bash
php artisan migrate
```

6. **Configurer le mail** (pour la vérification d'email et réinitialisation de mot de passe)

Dans le fichier `.env`, configurez votre service d'email :
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password
MAIL_FROM_ADDRESS=noreply@example.com
MAIL_FROM_NAME="${APP_NAME}"
```

## ⚙️ Configuration

### Sanctum

Laravel Sanctum est déjà configuré. Les tokens d'authentification sont stockés dans la table `personal_access_tokens`.

#### Expiration des Tokens

Les tokens d'authentification ont une durée de vie configurable. Par défaut, les tokens expirent après **7 jours (10080 minutes)**.

Pour modifier la durée d'expiration, ajoutez dans votre fichier `.env` :
```env
SANCTUM_TOKEN_EXPIRATION=10080  # Durée en minutes (ex: 10080 = 7 jours, 1440 = 1 jour, 60 = 1 heure)
```

**Exemples de durées courantes :**
- `60` = 1 heure
- `1440` = 1 jour (24 heures)
- `10080` = 7 jours (par défaut)
- `43200` = 30 jours
- `null` = Pas d'expiration (non recommandé en production)

Ou modifiez directement dans `config/sanctum.php` :
```php
'expiration' => 10080, // 10080 minutes = 7 jours
```

**Note :** Mettez `null` pour désactiver l'expiration (non recommandé en production).

Les réponses d'authentification (inscription, connexion, refresh) incluent :
- `expires_at` : Date et heure d'expiration du token (format ISO 8601)
- `expires_in_minutes` : Durée de vie du token en minutes

Pour rafraîchir un token avant son expiration, utilisez la route `/api/v1/auth/refresh`.

### CORS

Pour configurer CORS, éditez le fichier `config/cors.php` (si présent) ou configurez dans `bootstrap/app.php`.

### Rate Limiting

Les routes d'authentification sont protégées par rate limiting :
- Inscription/Connexion : 5 requêtes par minute
- Réinitialisation de mot de passe : 3 requêtes par minute
- Renvoi de vérification d'email : 6 requêtes par minute

## 📚 Documentation de l'API

### Base URL

```
http://localhost:8000/api/v1
```

### Format des Réponses

Toutes les réponses suivent un format JSON standardisé :

**Succès :**
```json
{
  "success": true,
  "message": "Message de succès",
  "data": { ... }
}
```

**Erreur :**
```json
{
  "success": false,
  "message": "Message d'erreur",
  "errors": { ... }
}
```

### Authentification

Les routes protégées nécessitent un token Bearer dans le header :
```
Authorization: Bearer {token}
```

---

## 🔐 Endpoints d'Authentification

### 1. Inscription

**POST** `/api/v1/auth/register`

Crée un nouveau compte utilisateur.

**Body :**
```json
{
  "name": "Garry KABEYA",
  "email": "garry@example.com",
  "password": "password123",
  "password_confirmation": "password123"
}
```

**Réponse (201) :**
```json
{
  "success": true,
  "message": "Inscription réussie. Un email de vérification a été envoyé.",
  "data": {
    "user": {
      "id": 1,
      "uuid": "c9135b3c-3d95-44b0-ad6e-376afc66fa90",
      "name": "Garry KABEYA",
      "email": "garry@example.com",
      "email_verified_at": null,
      "created_at": "2024-12-19T18:00:00.000000Z",
      "updated_at": "2024-12-19T18:00:00.000000Z"
    },
    "token": "1|xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx",
    "token_type": "Bearer",
    "expires_at": "2024-12-19T19:00:00.000000Z",
    "expires_in_minutes": 60
  }
}
```

**Erreurs possibles :**
- `422` : Erreur de validation
- `429` : Trop de requêtes (rate limit)

---

### 2. Connexion

**POST** `/api/v1/auth/login`

Authentifie un utilisateur et retourne un token.

**Body :**
```json
{
  "email": "john@example.com",
  "password": "password123"
}
```

**Réponse (200) :**
```json
{
  "success": true,
  "message": "Connexion réussie",
  "data": {
    "user": {
      "id": 1,
      "uuid": "c9135b3c-3d95-44b0-ad6e-376afc66fa90",
      "name": "Garry KABEYA",
      "email": "garry@example.com",
      "email_verified_at": "2024-12-19T18:05:00.000000Z",
      "created_at": "2024-12-19T18:00:00.000000Z",
      "updated_at": "2024-12-19T18:00:00.000000Z"
    },
    "token": "2|xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx",
    "token_type": "Bearer",
    "expires_at": "2024-12-19T19:00:00.000000Z",
    "expires_in_minutes": 60
  }
}
```

**Erreurs possibles :**
- `401` : Identifiants invalides
- `422` : Erreur de validation
- `429` : Trop de requêtes (rate limit)

---

### 3. Déconnexion

**POST** `/api/v1/auth/logout`

Déconnecte l'utilisateur et invalide le token.

**Headers :**
```
Authorization: Bearer {token}
```

**Réponse (200) :**
```json
{
  "success": true,
  "message": "Déconnexion réussie",
  "data": null
}
```

**Erreurs possibles :**
- `401` : Non authentifié

---

### 5. Demande de réinitialisation de mot de passe

**POST** `/api/v1/auth/password/forgot`

Envoie un email avec un lien de réinitialisation.

**Body :**
```json
{
  "email": "john@example.com"
}
```

**Réponse (200) :**
```json
{
  "success": true,
  "message": "Le lien de réinitialisation a été envoyé à votre adresse email.",
  "data": null
}
```

**Erreurs possibles :**
- `400` : Erreur lors de l'envoi
- `422` : Erreur de validation
- `429` : Trop de requêtes (rate limit)

---

### 6. Réinitialisation de mot de passe

**POST** `/api/v1/auth/password/reset`

Réinitialise le mot de passe avec le token reçu par email.

**Body :**
```json
{
  "token": "xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx",
  "email": "garry@example.com",
  "password": "newpassword123",
  "password_confirmation": "newpassword123"
}
```

**Réponse (200) :**
```json
{
  "success": true,
  "message": "Le mot de passe a été réinitialisé avec succès.",
  "data": null
}
```

**Erreurs possibles :**
- `400` : Token invalide ou expiré
- `422` : Erreur de validation
- `429` : Trop de requêtes (rate limit)

---

### 6. Vérification d'email

**GET** `/api/v1/auth/email/verify/{id}/{hash}`

Vérifie l'email de l'utilisateur via le lien reçu par email.

**Réponse (200) :**
```json
{
  "success": true,
  "message": "Email vérifié avec succès.",
  "data": null
}
```

**Erreurs possibles :**
- `403` : Lien invalide
- `400` : Email déjà vérifié

---

### 7. Renvoi de l'email de vérification

**POST** `/api/v1/auth/email/verification-notification`

Renvoie l'email de vérification.

**Headers :**
```
Authorization: Bearer {token}
```

**Réponse (200) :**
```json
{
  "success": true,
  "message": "L'email de vérification a été renvoyé.",
  "data": null
}
```

**Erreurs possibles :**
- `400` : Email déjà vérifié
- `401` : Non authentifié
- `429` : Trop de requêtes (rate limit)

---

## 👤 Endpoints de Profil

### 9. Récupérer le profil

**GET** `/api/v1/user`

Récupère les informations du profil utilisateur.

**Headers :**
```
Authorization: Bearer {token}
```

**Réponse (200) :**
```json
{
  "success": true,
  "message": "Profil récupéré avec succès",
  "data": {
    "user": {
      "id": 1,
      "name": "Garry KABEYA",
      "email": "garry@example.com",
      "email_verified_at": "2024-12-19T18:05:00.000000Z",
      "created_at": "2024-12-19T18:00:00.000000Z",
      "updated_at": "2024-12-19T18:00:00.000000Z"
    }
  }
}
```

**Erreurs possibles :**
- `401` : Non authentifié

---

### 10. Rafraîchir le profil

**GET** `/api/v1/user/refresh`

Rafraîchit et retourne les informations à jour de l'utilisateur depuis la base de données. Utile pour synchroniser les données après des modifications effectuées par d'autres sources.

**Headers :**
```
Authorization: Bearer {token}
```

**Réponse (200) :**
```json
{
  "success": true,
  "message": "Informations utilisateur rafraîchies avec succès",
  "data": {
    "user": {
      "id": 1,
      "uuid": "c9135b3c-3d95-44b0-ad6e-376afc66fa90",
      "name": "Garry KABEYA",
      "email": "garry@example.com",
      "email_verified_at": "2024-12-19T18:05:00.000000Z",
      "created_at": "2024-12-19T18:00:00.000000Z",
      "updated_at": "2024-12-19T18:30:00.000000Z"
    }
  }
}
```

**Erreurs possibles :**
- `401` : Non authentifié

---

### 11. Mettre à jour le profil

**PUT** `/api/v1/user`

Met à jour les informations du profil utilisateur.

**Headers :**
```
Authorization: Bearer {token}
```

**Body :**
```json
{
  "name": "Garry KABEYA",
  "email": "garry@example.com"
}
```

**Réponse (200) :**
```json
{
  "success": true,
  "message": "Profil mis à jour avec succès",
  "data": {
    "user": {
      "id": 1,
      "name": "Garry KABEYA",
      "email": "garry@example.com",
      "email_verified_at": "2024-12-19T18:05:00.000000Z",
      "created_at": "2024-12-19T18:00:00.000000Z",
      "updated_at": "2024-12-19T18:30:00.000000Z"
    }
  }
}
```

**Erreurs possibles :**
- `401` : Non authentifié
- `422` : Erreur de validation

---

### 11. Changer le mot de passe

**PUT** `/api/v1/user/password`

Change le mot de passe de l'utilisateur authentifié.

**Headers :**
```
Authorization: Bearer {token}
```

**Body :**
```json
{
  "current_password": "oldpassword123",
  "password": "newpassword123",
  "password_confirmation": "newpassword123"
}
```

**Réponse (200) :**
```json
{
  "success": true,
  "message": "Mot de passe mis à jour avec succès",
  "data": null
}
```

**Erreurs possibles :**
- `401` : Non authentifié
- `422` : Erreur de validation (mot de passe actuel incorrect)

---

## 🧪 Tests

Exécuter les tests :

```bash
php artisan test
```

Exécuter les tests avec couverture :

```bash
php artisan test --coverage
```

## 🔒 Sécurité

### Mesures de sécurité implémentées

1. **Hash des mots de passe** : Utilisation de Hash::make()
2. **Rate Limiting** : Protection contre les attaques par force brute
3. **Tokens sécurisés** : Génération sécurisée avec Sanctum
4. **Validation stricte** : Validation côté serveur de toutes les entrées
5. **HTTPS recommandé** : En production, utilisez HTTPS

### Bonnes pratiques

- Ne jamais exposer les tokens dans les logs
- Utiliser HTTPS en production
- Configurer correctement CORS pour votre domaine frontend
- Limiter les tentatives de connexion
- Valider toutes les entrées utilisateur

## 📝 Codes HTTP

- `200` : Succès
- `201` : Création réussie
- `400` : Erreur de requête
- `401` : Non authentifié
- `403` : Non autorisé
- `404` : Ressource non trouvée
- `422` : Erreur de validation
- `429` : Trop de requêtes (Rate Limit)
- `500` : Erreur serveur

## 🛠️ Exemples avec cURL

### Inscription
```bash
curl -X POST http://localhost:8000/api/v1/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Garry KABEYA",
    "email": "garry@example.com",
    "password": "password123",
    "password_confirmation": "password123"
  }'
```

### Connexion
```bash
curl -X POST http://localhost:8000/api/v1/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "garry@example.com",
    "password": "password123"
  }'
```

### Rafraîchir le token
```bash
curl -X POST http://localhost:8000/api/v1/auth/refresh \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

### Récupérer le profil
```bash
curl -X GET http://localhost:8000/api/v1/user \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

### Rafraîchir le profil
```bash
curl -X GET http://localhost:8000/api/v1/user/refresh \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

## 📄 Licence

Ce projet est open-source sous la licence MIT.

## 👥 Contribution

Les contributions sont les bienvenues ! N'hésitez pas à ouvrir une issue ou une pull request.

---
