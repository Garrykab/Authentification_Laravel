# Cahier des Charges - API d'Authentification Laravel

## 📋 Vue d'ensemble
Ce document décrit les spécifications techniques et fonctionnelles pour une **API REST complète d'authentification** basée sur Laravel, suivant les meilleures pratiques de l'écosystème Laravel. L'API sera consommable par des applications frontend (React, Vue, Angular, mobile, etc.).

---

## 🎯 Objectifs
- Implémenter une API REST d'authentification robuste et sécurisée
- Respecter les bonnes pratiques Laravel et les standards REST
- Fournir une base solide pour l'extension future
- Assurer une documentation API complète
- Support des tokens d'authentification (Sanctum)

---

## 🔐 Fonctionnalités d'Authentification

### 1. Inscription (Registration)
- ✅ Endpoint POST `/api/register`
- ✅ Validation des données (email unique, mot de passe fort)
- ✅ Vérification d'email obligatoire
- ✅ Hash sécurisé des mots de passe (bcrypt)
- ✅ Retour JSON avec token d'authentification
- ✅ Messages d'erreur structurés en JSON

### 2. Connexion (Login)
- ✅ Endpoint POST `/api/login`
- ✅ Authentification par email/mot de passe
- ✅ Génération de token Sanctum
- ✅ Protection contre les attaques par force brute
- ✅ Limitation du nombre de tentatives de connexion
- ✅ Retour JSON avec token et données utilisateur

### 3. Déconnexion (Logout)
- ✅ Endpoint POST `/api/logout`
- ✅ Invalidation du token d'authentification
- ✅ Retour JSON de confirmation

### 4. Réinitialisation de mot de passe (Password Reset)
- ✅ Endpoint POST `/api/password/forgot` : Demande de réinitialisation
- ✅ Endpoint POST `/api/password/reset` : Réinitialisation avec token
- ✅ Génération de token sécurisé
- ✅ Envoi d'email avec lien/token
- ✅ Validation du nouveau mot de passe
- ✅ Retour JSON de confirmation

### 5. Vérification d'email (Email Verification)
- ✅ Endpoint GET `/api/email/verify/{id}/{hash}` : Vérification
- ✅ Endpoint POST `/api/email/verification-notification` : Renvoi
- ✅ Envoi d'email de vérification à l'inscription
- ✅ Lien de vérification avec signature
- ✅ Middleware de vérification d'email pour routes protégées
- ✅ Retour JSON de confirmation

### 6. Gestion de profil utilisateur
- ✅ Endpoint GET `/api/user` : Récupération du profil
- ✅ Endpoint PUT/PATCH `/api/user` : Modification du profil
- ✅ Endpoint PUT `/api/user/password` : Changement de mot de passe
- ✅ Validation des données
- ✅ Retour JSON avec données utilisateur

---

## 🛠️ Technologies et Packages

### Core Laravel
- **Laravel 11.x** (dernière version stable)
- **PHP 8.2+**

### Packages Laravel Officiels
- **Laravel Sanctum** (OBLIGATOIRE)
  - Authentification par tokens pour API
  - Gestion des tokens d'accès personnels
  - Support des SPA (Single Page Applications)
  - Protection CSRF pour SPA

### Packages Recommandés
- **Laravel Passport** (optionnel - alternative à Sanctum pour OAuth2)
  - Si besoin d'OAuth2 complet
  - Plus complexe que Sanctum

### Packages de Sécurité
- **Laravel Rate Limiting** (intégré)
  - Protection contre les attaques par force brute
  - Configuration par route
  
- **Laravel Password** (intégré)
  - Validation des mots de passe
  - Règles de complexité

### Packages Utilitaires
- **Laravel Mail** (intégré)
  - Envoi d'emails de vérification et réinitialisation
  
- **Laravel Notifications** (intégré)
  - Notifications utilisateur

### Documentation API
- **Laravel API Resources** (intégré)
  - Transformation des modèles en JSON
  - Format standardisé des réponses

- **L5-Swagger** ou **Scribe** (recommandé)
  - Documentation interactive de l'API
  - Génération automatique depuis les annotations

---

## 🏗️ Architecture et Structure

### Structure des Contrôleurs
```
app/Http/Controllers/Auth/
├── RegisterController.php
├── LoginController.php
├── LogoutController.php
├── PasswordResetController.php
├── EmailVerificationController.php
└── ProfileController.php
```

### Middleware
- `auth:sanctum` : Protection des routes authentifiées avec token
- `verified` : Vérification d'email obligatoire
- `throttle` : Limitation du taux de requêtes (rate limiting)
- CORS : Configuration pour les requêtes cross-origin

### Routes
- Routes API uniquement (préfixe `/api`)
- Groupement logique des routes
- Versioning API (optionnel : `/api/v1/`)
- Protection par middleware `auth:sanctum`

### Modèles
- `User` : Modèle utilisateur avec relations
- Traits Laravel : `HasApiTokens` (Sanctum), `Notifiable`, `MustVerifyEmail`

### Migrations
- `users` : Table utilisateurs
- `password_reset_tokens` : Tokens de réinitialisation
- `personal_access_tokens` : Tokens API Sanctum (OBLIGATOIRE)

### Resources API
- `UserResource` : Transformation du modèle User en JSON
- Format standardisé des réponses
- Inclusion conditionnelle de relations

---

## 🔒 Sécurité

### Mesures de Sécurité Implémentées
1. **Hash des mots de passe**
   - Utilisation de bcrypt (par défaut Laravel)
   - Coût configurable

2. **Protection CORS**
   - Configuration des origines autorisées
   - Headers CORS appropriés
   - Support des credentials

3. **Protection XSS**
   - Validation et sanitization des entrées
   - Échappement dans les réponses JSON

4. **Rate Limiting**
   - Limitation des tentatives de connexion
   - Protection contre les attaques par force brute

5. **Validation des données**
   - Validation stricte côté serveur
   - Messages d'erreur clairs

6. **Tokens d'authentification**
   - Génération sécurisée de tokens Sanctum
   - Expiration des tokens
   - Révocation des tokens
   - Scope des tokens (si nécessaire)

7. **HTTPS**
   - Recommandation d'utilisation en production
   - Configuration pour forcer HTTPS
   - Headers de sécurité

---

## 📧 Configuration Email

### Paramètres
- Driver : SMTP / Mailgun / SendGrid / SES
- Configuration dans `.env`
- Templates d'emails personnalisables

### Emails à Implémenter
- Email de bienvenue
- Email de vérification
- Email de réinitialisation de mot de passe
- Notification de changement de mot de passe

---

## 📡 Format des Réponses API

### Structure Standardisée
Toutes les réponses suivent un format JSON cohérent :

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

### Codes HTTP
- `200` : Succès
- `201` : Création réussie
- `400` : Erreur de validation
- `401` : Non authentifié
- `403` : Non autorisé
- `404` : Ressource non trouvée
- `422` : Erreur de validation (Unprocessable Entity)
- `429` : Trop de requêtes (Rate Limit)
- `500` : Erreur serveur

### Headers
- `Content-Type: application/json`
- `Authorization: Bearer {token}` (pour les routes protégées)

---

## ✅ Bonnes Pratiques Laravel

### Code Quality
- Respect des conventions PSR
- Utilisation des Form Requests pour la validation
- Utilisation des API Resources pour les réponses JSON
- Service Providers pour l'injection de dépendances
- Exception Handling personnalisé pour API
- Traitement uniforme des erreurs

### Base de Données
- Migrations versionnées
- Seeders pour les données de test
- Factories pour les tests
- Relations Eloquent bien définies

### Tests
- Tests unitaires
- Tests d'intégration
- Tests de fonctionnalités d'authentification
- Coverage des cas critiques

### Configuration
- Variables d'environnement dans `.env`
- Configuration centralisée
- Cache de configuration en production

---

## 📦 Installation et Déploiement

### Prérequis
- PHP 8.2+
- Composer
- Base de données (MySQL/PostgreSQL/SQLite)

### Étapes d'Installation
1. Installation de Laravel
2. Configuration de la base de données
3. Installation de Laravel Sanctum
4. Configuration de Sanctum
5. Configuration de l'environnement
6. Exécution des migrations
7. Configuration CORS
8. Création des contrôleurs et routes API

---

## 🚀 Fonctionnalités Futures (Optionnel)

- Authentification à deux facteurs (2FA)
- Authentification sociale (OAuth : Google, GitHub, etc.)
- Gestion des rôles et permissions (Spatie Permission)
- Gestion des sessions actives
- Historique des connexions
- Blocage de compte après X tentatives

---

## 📝 Documentation API

### Documentation Interactive
- **Swagger/OpenAPI** ou **Scribe**
  - Documentation complète de tous les endpoints
  - Exemples de requêtes/réponses
  - Test des endpoints directement depuis la doc

### Endpoints à Documenter
- POST `/api/register` - Inscription
- POST `/api/login` - Connexion
- POST `/api/logout` - Déconnexion
- GET `/api/user` - Profil utilisateur
- PUT `/api/user` - Modification profil
- PUT `/api/user/password` - Changement mot de passe
- POST `/api/password/forgot` - Demande réinitialisation
- POST `/api/password/reset` - Réinitialisation
- GET `/api/email/verify/{id}/{hash}` - Vérification email
- POST `/api/email/verification-notification` - Renvoi vérification

### README
- Instructions d'installation
- Configuration de l'environnement
- Exemples de requêtes avec cURL/Postman
- Gestion des tokens

---

## ✅ Checklist de Validation

- [ ] Inscription fonctionnelle
- [ ] Connexion fonctionnelle
- [ ] Déconnexion fonctionnelle
- [ ] Réinitialisation de mot de passe fonctionnelle
- [ ] Vérification d'email fonctionnelle
- [ ] Gestion de profil fonctionnelle
- [ ] Tests unitaires passants
- [ ] Tests d'intégration passants
- [ ] Tests des endpoints API
- [ ] Sécurité validée
- [ ] CORS configuré correctement
- [ ] Documentation API complète (Swagger/Scribe)
- [ ] Format JSON standardisé
- [ ] Gestion des erreurs uniforme

---

**Date de création** : 2024
**Version** : 1.0

