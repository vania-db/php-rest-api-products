# PHP REST API – Product Management

**BTS SIO SLAM 2 | Développement Web | 2026–2027**

Développement d'une API REST en PHP 8.4 et MySQL permettant de gérer des produits à travers les opérations CRUD (Create, Read, Update, Delete).

Le projet utilise PDO pour communiquer avec la base de données, JSON pour échanger les informations et Apache pour héberger l'API en environnement local WAMP.

## Objectifs du projet

- Comprendre le fonctionnement d'une API REST.
- Utiliser les méthodes HTTP pour communiquer avec un serveur.
- Manipuler des données au format JSON.
- Connecter PHP à MySQL avec PDO.
- Réaliser des opérations CRUD.
- Gérer les réponses HTTP et les codes de statut.
- Tester les requêtes avec REST Client dans Visual Studio Code.
- Appliquer les bonnes pratiques de sécurité.

## Technologies utilisées

| Technologie | Utilisation |
|---|---|
| PHP 8.4 | Développement du back-end |
| MySQL | Gestion de la base de données |
| PDO | Connexion et requêtes SQL sécurisées |
| Apache | Serveur HTTP |
| WAMP | Environnement de développement local |
| JSON | Format d'échange des données |
| REST Client | Test des requêtes HTTP |
| Git / GitHub | Gestion de versions |

## Fonctionnalités

L'API permet de gérer les produits à travers quatre méthodes HTTP :

| Méthode | Opération | Description |
|---|---|---|
| GET | Read | Consulter tous les produits |
| GET | Read | Consulter un produit par son ID |
| POST | Create | Ajouter un nouveau produit |
| PUT | Update | Modifier un produit existant |
| DELETE | Delete | Supprimer un produit |

## Structure du projet

```text
php-rest-api-products/
│
├── api/
│   ├── index.php
│   ├── db_connect.php
│   ├── produits.php
│   └── .htaccess
│
├── RESTClient/
│   └── produits.http
│
├── config.example.php
├── config.local.php
├── .gitignore
└── README.md
```

*Les fichiers de configuration locale sont à créer et à adapter à l'environnement de développement.*

## Installation et configuration

### 1. Prérequis

- WAMP Server installé.
- PHP 8.4.
- MySQL.
- Visual Studio Code.
- Extension REST Client pour VS Code.

### 2. Cloner le repository

```bash
git clone https://github.com/vania-db/php-rest-api-products.git
```

Placer le dossier dans :

```text
C:\wamp64\www\
```

### 3. Configurer la base de données

1. Démarrer WAMP.
2. Ouvrir phpMyAdmin.
3. Créer la base de données utilisée par le projet.
4. Importer le script SQL fourni avec le TP, s'il est disponible.
5. Configurer la connexion PHP avec les informations de la base de données.

### 4. Configurer les identifiants locaux

Les identifiants de connexion ne doivent pas être publiés sur GitHub.

Créer un fichier `config.local.php` contenant les paramètres de connexion locaux.

Exemple :

```php
<?php

return [
    'host' => 'localhost',
    'dbname' => 'api_stock',
    'username' => 'api_stock',
    'password' => 'VOTRE_MOT_DE_PASSE'
];
```

Le fichier `config.example.php` doit contenir uniquement des valeurs fictives.

Ajouter les fichiers sensibles dans `.gitignore` :

```gitignore
config.local.php
.env
```

Adapter ensuite `db_connect.php` pour charger la configuration locale.

**Important :** ne jamais publier de véritables mots de passe ou identifiants de connexion.

### 5. Accéder à l'API

Une fois Apache et MySQL démarrés :

```text
http://localhost/php-rest-api-products/api/produits
```

## Tester les requêtes HTTP

Ouvrir le fichier `RESTClient/produits.http` dans Visual Studio Code.

Exemples :

**Récupérer les produits**

```http
GET http://localhost/php-rest-api-products/api/produits
Accept: application/json
```

**Ajouter un produit**

```http
POST http://localhost/php-rest-api-products/api/produits
Content-Type: application/json

{
    "name": "PEC",
    "description": "Pencil 2H",
    "price": 2.25,
    "category_id": 9
}
```

**Modifier un produit**

```http
PUT http://localhost/php-rest-api-products/api/produits/1
Content-Type: application/json

{
    "name": "MAC",
    "description": "Ordinateur portable",
    "price": 9658.00,
    "category_id": 2
}
```

**Supprimer un produit**

```http
DELETE http://localhost/php-rest-api-products/api/produits/1
```

## Codes de réponse HTTP

| Code | Signification |
|---|---|
| 200 | Requête réussie |
| 201 | Ressource créée |
| 400 | Requête incorrecte |
| 404 | Ressource introuvable |
| 405 | Méthode HTTP non autorisée |
| 500 | Erreur interne du serveur |

## Compétences développées

- Développement back-end en PHP.
- Conception et utilisation d'une API REST.
- Manipulation de bases de données relationnelles.
- Utilisation de PDO et des requêtes préparées.
- Échange de données JSON.
- Gestion des méthodes HTTP.
- Tests et débogage d'une API.
- Gestion de versions avec Git et GitHub.

## Contexte pédagogique

Projet réalisé dans le cadre du **BTS Services Informatiques aux Organisations (SIO), option SLAM**.

L'objectif est de mettre en pratique les notions de développement back-end, de communication client-serveur et de gestion des données à travers une API REST.

---

**Repository :** https://github.com/vania-db/php-rest-api-products