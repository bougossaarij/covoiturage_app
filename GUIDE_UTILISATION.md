# 🎯 Guide d'utilisation - CovoitureApp

## 📥 Installation & Configuration

### Prérequis
- PHP 8.2+
- Symfony 7.0+
- Composer
- Base de données (MySQL/PostgreSQL)
- Docker (optionnel)

### Installation initiale

```bash
# Cloner le projet
git clone [URL_REPO]
cd covoiturage_app

# Installer les dépendances
composer install

# Configurer l'environnement
cp .env .env.local
# Éditer .env.local avec vos paramètres de base de données

# Créer la base de données
php bin/console doctrine:database:create

# Exécuter les migrations
php bin/console doctrine:migrations:migrate

# Charger les fixtures (données de test)
php bin/console doctrine:fixtures:load

# Lancer le serveur de développement
symfony server:start
# Ou: php -S localhost:8000 -t public
```

---

## 🔐 Authentification

### Créer un compte ADMIN

```bash
# Créer un nouvel utilisateur avec le rôle ADMIN
php bin/console app:create-admin-user EMAIL PASSWORD NOM PRENOM
```

### Créer un compte USER

```bash
# Via l'interface de registration
# Accès : /register
# Tout nouvel utilisateur reçoit le rôle ROLE_USER par défaut
```

---

## 🎨 Personnalisation du Design

### Thème Admin (Sombre)
- Couleur primaire : `#4E73DF` (Bleu)
- Couleur de fond sidebar : Gris sombre
- Fichier CSS : `public/css/sb-admin-2.min.css`

### Thème User (Primaire)
- Couleur primaire : `#4E73DF` (Bleu)
- Couleur de fond sidebar : Bleu primaire
- Même fichier CSS mais avec des variables SCSS différentes

### Modifier les couleurs

Éditer `public/scss/_variables.scss` :

```scss
// Admin colors
$admin-primary: #2E3338;
$admin-secondary: #858796;

// User colors
$primary: #4E73DF;
$secondary: #858796;
```

Puis recompiler le CSS :

```bash
npm install
npm run build
```

---

## 📊 Structure de la Base de Données

### Entités principales

#### User
```
id (PK)
email (UNIQUE)
password (hashed)
nom
prenom
telephone
roles (JSON)
created_at
updated_at
```

#### Trip (Trajet)
```
id (PK)
driver_id (FK → User)
ville_depart
ville_arrivee
date_heure_depart
date_heure_arrivee
prix_par_place
places_totales
places_disponibles
description
created_at
updated_at
```

#### Booking (Réservation)
```
id (PK)
trip_id (FK → Trip)
passenger_id (FK → User)
nb_places
date_reservation
statut ('Confirmé', 'En attente', 'Annulé')
created_at
updated_at
```

#### Favorite (Favori)
```
id (PK)
user_id (FK → User)
trip_id (FK → Trip)
note_perso (TEXT, optional)
date_ajout
created_at
updated_at
```

---

## 🔧 Fonctionnalités principales

### 1. Dashboard

**Admin Dashboard** :
- Statistiques totales du système
- Nombre d'utilisateurs, trajets, réservations
- Graphiques de distribution

**User Dashboard** :
- Statistiques personnelles
- Mes trajets proposés
- Mes réservations
- Mes favoris

### 2. Gestion des Trajets

**Pour les Users** :
- Créer un trajet (en tant que conducteur)
- Voir mes trajets proposés
- Explorer les trajets d'autres conducteurs
- Modifier/Supprimer mes trajets

**Pour les Admins** :
- Voir TOUS les trajets
- Créer/Modifier/Supprimer n'importe quel trajet
- Voir le conducteur de chaque trajet

### 3. Gestion des Réservations

**Pour les Users** :
- Voir mes réservations (en tant que passager)
- Créer une réservation sur un trajet
- Modifier/Annuler mes réservations

**Pour les Admins** :
- Voir TOUTES les réservations
- Gérer les statuts de réservation

### 4. Gestion des Favoris

**Pour les Users** :
- Ajouter un trajet aux favoris
- Voir mes trajets favoris
- Ajouter des notes personnelles
- Modifier/Supprimer un favori

**Pour les Admins** :
- Non accessible (fonction utilisateur uniquement)

### 5. Gestion des Utilisateurs

**Pour les Users** :
- Voir mon profil
- Modifier mes informations

**Pour les Admins** :
- Voir tous les utilisateurs
- Créer/Modifier/Supprimer des utilisateurs
- Gérer les rôles
- Vue complète des informations

---

## 🚨 Gestion des Erreurs

### Messages Flash

L'application utilise le système de messages Flash de Symfony :

```twig
{% for type, messages in app.flashes %}
    {% for message in messages %}
        <div class="alert alert-{{ type }}">
            {{ message }}
        </div>
    {% endfor %}
{% endfor %}
```

Types disponibles :
- `success` ✅ : Opération réussie
- `error` ❌ : Erreur lors de l'opération
- `info` ℹ️ : Information générale
- `warning` ⚠️ : Attention requise

### Exemples de messages

```php
// Dans les contrôleurs
$this->addFlash('success', 'Trajet créé avec succès !');
$this->addFlash('error', 'Erreur lors de la suppression.');
```

---

## 📱 Pages de Test

### Pour tester l'interface ADMIN

```
URL : http://localhost:8000/
Email : admin@example.com
Password : password123
```

### Pour tester l'interface USER

```
URL : http://localhost:8000/
Email : user@example.com
Password : password123
```

---

## 🔄 Workflow d'un utilisateur typique

### Scenario 1 : Proposer un trajet

1. User se connecte
2. Menu → Trajets → Ajouter trajet
3. Remplit le formulaire
4. Trajet aparaît dans "Mes trajets"
5. Autres utilisateurs peuvent voir le trajet dans Explorer

### Scenario 2 : Réserver un trajet

1. User se connecte
2. Menu → Trajets → Explorer
3. Clique sur "Réserver" d'un trajet
4. Choisit le nombre de places
5. Confirmation de la réservation
6. Accède à "Mes réservations"

### Scenario 3 : Ajouter un favori

1. User se connecte
2. Menu → Favorites → Ajouter un favori
3. Sélectionne un trajet
4. Ajoute une note personnelle (optionnel)
5. Le trajet apparaît dans "Mes favoris"

### Scenario 4 : Admin gère les utilisateurs

1. Admin se connecte
2. Menu → Gestion des Utilisateurs → Les utilisateurs
3. Clique sur "Modifier" d'un utilisateur
4. Modifie les informations
5. Sauvegarde les changements

---

## 🛠️ Maintenance

### Nettoyer la cache

```bash
php bin/console cache:clear
```

### Optimiser l'autoloader

```bash
composer install --optimize-autoloader --no-dev
```

### Vérifier les migrations manquantes

```bash
php bin/console doctrine:migrations:status
```

### Créer une nouvelle migration

```bash
php bin/console make:migration
php bin/console doctrine:migrations:migrate
```

---

## 📈 Améliorations futures recommandées

1. **Notifications** : Système de notifications pour les réservations
2. **Ratings** : Système d'évaluation des conducteurs
3. **Recherche avancée** : Filtrage par date, prix, lieu
4. **Paiements** : Intégration avec Stripe
5. **SMS** : Notifications par SMS
6. **Historique** : Historique des trajets effectués
7. **Statistiques** : Tableaux de bord détaillés
8. **Export** : Export de données en CSV/PDF

---

## 🐛 Troubleshooting

### Erreur : "SQLSTATE[HY000]"
→ Vérifier la connexion à la base de données dans `.env.local`

### Erreur : "Access Denied for User"
→ Vérifier les permissions du rôle utilisateur

### La CSS/JS ne se charge pas
→ Exécuter : `php bin/console asset-map:compile`

### Les migrations ne passent pas
→ Exécuter : `php bin/console doctrine:database:drop --force && doctrine:database:create`

---

## 📞 Support

Pour tout problème ou question, veuillez :
1. Vérifier la documentation
2. Consulter les logs : `var/log/`
3. Kontacter l'équipe de développement

---

**Version** : 1.0  
**Dernière mise à jour** : April 9, 2026
