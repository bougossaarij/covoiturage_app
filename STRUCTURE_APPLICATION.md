# 🚗 Structure de l'Application CovoitureApp

## 📋 Vue d'ensemble

Cette application Symfony est une plateforme de covoiturage avec deux interfaces distinctes :
- **Interface ADMIN** : Gestion complète du système
- **Interface USER** : Gestion personnelle des trajets et réservations

---

## 🔐 Système d'Authentification

### Rôles
- `ROLE_USER` : Accès utilisateur standard (défaut)
- `ROLE_ADMIN` : Accès administrateur complet

### Connexion/Déconnexion
- **Route de connexion** : `/login`
- **Route de déconnexion** : `/logout`
- **Route d'inscription** : `/register`

---

## 📱 INTERFACE ADMIN

L'interface Admin est accessible aux utilisateurs avec le rôle `ROLE_ADMIN`. Elle utilise le design **SB Admin 2** avec une couleur de thème **sombre** (dark gradient).

### 🎯 Menu Principal Admin

#### 1️⃣ **Console Admin** (Dashboard)
- **Route** : `/` ou `/covoiturage_app`
- **Icône** : 📊 Chart Line
- **Fonctionnalité** : Affichage des statistiques générales
  - Nombre total d'utilisateurs
  - Nombre total de trajets
  - Nombre total de réservations
  - Graphiques de distribution

---

#### 2️⃣ **Gestion des Trajets**
- **Parent Menu** : Gestion des Trajets (Icône 🛣️ Route)

**Sous-menus :**
- 📋 **Les trajets** → `GET /trip/explorer`
  - Affiche TOUS les trajets du système
  - Actions : Voir, Modifier
  - Affiche le conducteur de chaque trajet
  
- ➕ **Ajouter un trajet** → `GET|POST /trip/new`
  - Formulaire de création d'un trajet
  - L'admin crée le trajet (peut le faire au nom d'un autre utilisateur)

---

#### 3️⃣ **Gestion des Utilisateurs**
- **Parent Menu** : Gestion des Utilisateurs (Icône 👥 Users)

**Sous-menus :**
- 📋 **Les utilisateurs** → `GET /admin/users`
  - Liste complète de tous les utilisateurs
  - Affiche : Nom, Email, Rôles, Téléphone
  - Actions : Consulter, Modifier, Supprimer
  
- ➕ **Ajouter un utilisateur** → `GET|POST /admin/users/new`
  - Formulaire de création d'un nouveau compte utilisateur
  - Configuration des rôles

---

#### 4️⃣ **Gestion des Réservations**
- **Parent Menu** : Gestion des Réservations (Icône 📅 Calendar Check)

**Sous-menus :**
- 📋 **Les réservations** → `GET /booking`
  - Liste de TOUTES les réservations du système
  - Affiche : Trajet, Date, Places, Statut
  - Actions : Consulter, Modifier, Supprimer

---

### 🔙 Outils Admin

- **Vue Utilisateur** : Permet à l'admin de switcher vers l'interface utilisateur

---

## 👤 INTERFACE USER

L'interface User est l'interface standard pour les utilisateurs réguliers. Elle utilise le design **SB Admin 2** avec une couleur de thème **primaire** (primary gradient).

### 🎯 Menu Principal User

#### 1️⃣ **Mon Dashboard**
- **Route** : `/` ou `/covoiturage_app`
- **Icône** : 🎯 Tachometer
- **Fonctionnalité** : Affichage des statistiques personnelles
  - Mes trajets proposés
  - Mes réservations
  - Mes favoris
  - Graphiques personnalisés

---

#### 2️⃣ **Gestion des Trajets**
- **Parent Menu** : Trajets (Icône 🛣️ Route)

**Sous-menus :**
- 👀 **Afficher les trajets** → `GET /trip`
  - Liste de mes trajets proposés (en tant que conducteur)
  - Affiche : Départ, Arrivée, Date/Heure, Prix, Places
  - Actions : Consulter, Modifier, Supprimer
  
- ➕ **Ajouter trajet** → `GET|POST /trip/new`
  - Formulaire de création d'un nouveau trajet
  
- 🔍 **Explorer** → `GET /trip/explorer`
  - Affiche tous les trajets SAUF les miens
  - Actions : Réserver, Voir les détails
  - Affiche le conducteur et ses informations

---

#### 3️⃣ **Gestion des Réservations**
- **Parent Menu** : Réservations (Icône 📅 Calendar Check)

**Sous-menus :**
- 📋 **Mes réservations** → `GET /booking`
  - Liste de MES réservations personnelles (en tant que passager)
  - Affiche : Trajet, Date, Places, Statut
  - Actions : Consulter, Modifier, Annuler
  
- ➕ **Ajouter une réservation** → `GET|POST /booking/new`
  - Formulaire de réservation sur un trajet
  - Peut être aussi accédé depuis la page "Explorer"

---

#### 4️⃣ **Gestion des Favoris** ⭐
- **Parent Menu** : Favoris (Icône ❤️ Heart)

**Sous-menus :**
- 📋 **Mes favoris** → `GET /favorite`
  - Liste de mes trajets favoris
  - Affiche : Trajet, Date d'ajout, Note personnelle
  - Actions : Consulter, Modifier, Supprimer
  
- ➕ **Ajouter un favori** → `GET|POST /favorite/new`
  - Formulaire pour ajouter un trajet aux favoris
  - Possibilité d'ajouter une note personnelle

---

## 🎨 Design & Styling

### SB Admin 2 Template
- **Sidebar** : Menu de navigation pliable
- **Topbar** : Barre supérieure avec recherche et profil utilisateur
- **Cards** : Affichage de données en cartes
- **Tables** : Tableaux réactifs avec DataTables.js
- **Buttons** : Boutons d'action standardisés
- **Icons** : FontAwesome pour les icônes

### Couleurs de thème
- **Admin** : Dégradé sombre (Dark Gray)
- **User** : Dégradé primaire (Blue)

---

## 🔄 Relations entre les entités

```
User (Utilisateur)
├── Trip (Trajets proposés en tant que conducteur)
│   └── Booking (Réservations sur ces trajets)
├── Booking (Réservations en tant que passager)
└── Favorite (Trajets favoris)
```

---

## 📡 Routes principales

### Dashboard
- `GET /` → Dashboard (Admin ou User selon le rôle)
- `GET /covoiturage_app` → Dashboard (alias)

### Trajets
- `GET /trip` → Liste de mes trajets (User)
- `GET /trip/new` → Créer un trajet
- `GET /trip/explorer` → Explorer les trajets
- `GET /trip/{id}` → Voir un trajet
- `GET /trip/{id}/edit` → Modifier un trajet
- `POST /trip/{id}` → Supprimer un trajet

### Réservations
- `GET /booking` → Mes réservations
- `GET /booking/new` → Nouvelle réservation
- `GET /booking/{id}` → Voir une réservation
- `GET /booking/{id}/edit` → Modifier une réservation
- `POST /booking/{id}` → Annuler une réservation

### Favoris
- `GET /favorite` → Mes favoris
- `GET /favorite/new` → Ajouter un favori
- `GET /favorite/{id}` → Voir un favori
- `GET /favorite/{id}/edit` → Modifier un favori
- `POST /favorite/{id}` → Supprimer un favori

### Utilisateurs (Admin only)
- `GET /admin/users` → Liste des utilisateurs
- `GET /admin/users/new` → Créer un utilisateur
- `GET /admin/users/{id}` → Voir un utilisateur
- `GET /admin/users/{id}/edit` → Modifier un utilisateur
- `POST /admin/users/{id}` → Supprimer un utilisateur

### Authentification
- `GET|POST /login` → Connexion
- `GET /logout` → Déconnexion
- `GET|POST /register` → Inscription

---

## 📂 Structure des fichiers

```
src/Controller/
├── DashboardController.php      # Dashboard (Admin + User)
├── TripController.php            # Gestion des trajets
├── BookingController.php         # Gestion des réservations
├── FavoriteController.php        # Gestion des favoris
├── UserController.php            # Gestion des utilisateurs (Admin)
├── SecurityController.php        # Authentification
└── RegistrationController.php    # Inscription

templates/
├── base.html.twig                # Template de base (avec menus)
├── dashboard/
│   └── dashboard.html.twig
├── trip/
│   ├── index.html.twig
│   ├── explorer.html.twig
│   ├── new.html.twig
│   ├── edit.html.twig
│   ├── show.html.twig
│   ├── _form.html.twig
│   └── _delete_form.html.twig
├── booking/
│   ├── index.html.twig
│   ├── new.html.twig
│   ├── edit.html.twig
│   ├── show.html.twig
│   ├── _form.html.twig
│   └── _delete_form.html.twig
├── favorite/
│   ├── index.html.twig
│   ├── new.html.twig
│   ├── edit.html.twig
│   ├── show.html.twig
│   ├── _form.html.twig
│   └── _delete_form.html.twig
└── user/
    ├── index.html.twig
    ├── new.html.twig
    ├── edit.html.twig
    ├── show.html.twig
    ├── _form.html.twig
    └── _delete_form.html.twig
```

---

## 🚀 Utilisation

### Pour les USERS
1. S'inscrire ou se connecter
2. Proposer un trajet (Menu → Trajets → Ajouter trajet)
3. Explorer les trajets (Menu → Trajets → Explorer)
4. Réserver un trajet (depuis le bouton dans Explorer)
5. Gérer ses réservations (Menu → Réservations → Mes réservations)
6. Ajouter des favoris (Menu → Favoris → Ajouter un favori)

### Pour les ADMINS
1. S'authentifier avec un compte Admin
2. Gérer les utilisateurs (Menu → Gestion des Utilisateurs)
3. Consulter tous les trajets (Menu → Gestion des Trajets → Les trajets)
4. Consulter toutes les réservations (Menu → Gestion des Réservations)
5. Avoir une vue complète du système via le Dashboard

---

## 📝 Notes importantes

- Les menus s'adaptent automatiquement selon le rôle (Admin/User)
- La barre de navigation change de couleur selon le rôle
- Les données sont automatiquement filtrées selon l'utilisateur
- Les actions sensibles (suppression) demandent confirmation
- Le système de rôles Symfony gère les permissions

---

**Version** : 1.0  
**Dernière mise à jour** : April 9, 2026  
**Design** : SB Admin 2 (Bootstrap 4)
