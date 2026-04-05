# Laravel Modular E-Commerce API

Une API e-commerce modulaire développée avec Laravel et `nwidart/laravel-modules` afin de démontrer une architecture backend propre, scalable et maintenable.

Ce projet a été conçu comme un terrain d’apprentissage avancé pour maîtriser :

* l’architecture modulaire avec Laravel
* la séparation des responsabilités
* l’authentification JWT
* la communication entre modules
* les bonnes pratiques backend
* l’organisation de projets complexes

---

# Objectif du projet

L’objectif de ce projet est de construire une API e-commerce réaliste en adoptant une architecture modulaire proche de ce que l’on retrouve dans des projets professionnels de taille moyenne ou grande.

Chaque domaine métier est isolé dans son propre module afin de rendre le code plus lisible, réutilisable, testable et facile à faire évoluer.

---

# Stack technique

* Laravel
* PHP 8+
* MySQL
* JWT Authentication (`php-open-source-saver/jwt-auth`)
* Laravel Modules (`nwidart/laravel-modules`)
* Eloquent ORM
* Form Requests
* Services Layer
* API Resources
* Middleware personnalisés
* Audit Logs

---

# Architecture du projet

```txt
Modules/
├── Auth/
├── User/
├── Category/
├── Product/
├── Order/
├── Payment/
├── Blog/
├── Audit/
```

Chaque module possède sa propre structure interne :

```txt
Module/
├── App/
│   ├── Models/
│   ├── Services/
│   ├── Http/
│   │   ├── Controllers/
│   │   ├── Requests/
│   │   └── Resources/
│   ├── Providers/
│   └── Traits/
├── Database/
│   ├── Migrations/
│   ├── Factories/
│   └── Seeders/
├── Routes/
└── module.json
```

---

# Modules disponibles

## Auth Module

Gère toute la logique d’authentification :

* Register
* Login
* Logout
* Refresh Token
* JWT Authentication
* Gestion des sessions
* Historique de connexion

## User Module

Gère les informations utilisateur :

* Profil utilisateur
* Mise à jour du profil
* Avatar
* Gestion des rôles
* Historique des connexions

## Category Module

Gère les catégories de produits :

* Création de catégories
* Mise à jour
* Suppression
* Arborescence de catégories

## Product Module

Gère les produits de la boutique :

* CRUD produits
* Prix
* Promotions
* Stock
* Images
* Catégories

## Order Module

Gère les commandes :

* Création de commande
* Historique des commandes
* Statuts de commande
* Détails de commande

## Payment Module

Gère les paiements :

* Paiement des commandes
* Historique des transactions
* États de paiement
* Intégration future de passerelles de paiement

## Blog Module

Gère le contenu marketing de la plateforme :

* Articles
* Catégories d’articles
* Tags
* Publication

## Audit Module

Gère la traçabilité des actions importantes :

* Connexions
* Créations
* Modifications
* Suppressions
* Historique d’activité

---

# Principes d’architecture appliqués

Ce projet applique plusieurs principes importants :

* Single Responsibility Principle
* Separation of Concerns
* Modular Architecture
* Service Layer Pattern
* Clean Code
* Reusable Components
* API-first Design

Exemple :

* Le module `Auth` ne contient que la logique d’authentification
* Le module `User` ne contient que les informations utilisateur
* Le module `Product` ne contient que les produits
* Le module `Order` orchestre les commandes sans mélanger la logique métier des autres modules

---

# Exemple de communication entre modules

Le module `Auth` dépend du module `User`.

Par exemple :

* `AuthService` utilise le modèle `User`
* `Order` peut utiliser `Product`
* `Payment` peut utiliser `Order`
* `Audit` peut être utilisé par tous les modules

Cela permet de construire une application modulaire mais cohérente.

---

# Fonctionnalités prévues

* Authentification JWT complète - Terminé
* Gestion des utilisateurs
* Catalogue produits
* Panier
* Commandes
* Paiements
* Coupons / promotions
* Wishlist
* Gestion du stock
* Notifications email
* Dashboard administrateur
* Audit logs
* Tests unitaires et d’intégration

---

# Installation

```bash
git clone https://github.com/your-username/your-project.git
cd your-project
composer install
cp .env.example .env
php artisan key:generate
php artisan jwt:secret
php artisan migrate
php artisan db:seed
php artisan serve
```

---

# Pourquoi ce projet ?

Ce projet a été réalisé pour démontrer ma capacité à :

* concevoir une architecture Laravel propre
* organiser un projet backend complexe
* mettre en place une API modulaire
* appliquer les bonnes pratiques de développement
* structurer du code maintenable et évolutif
* préparer une base solide pour des projets SaaS ou e-commerce réels

---

# Auteur

Développé par un développeur backend Laravel passionné par :

* les architectures propres
* les API REST
* Laravel avancé
* les systèmes modulaires
* les applications métier évolutives
