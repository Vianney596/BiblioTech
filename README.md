# 📚 BiblioTech

**Application web de gestion d'une bibliothèque de département développée avec Laravel.**

## 📌 Présentation du projet

BiblioTech est une application web conçue pour informatiser et faciliter la gestion d'une bibliothèque de département.

Développée dans le cadre du module **Développement Backend avec Laravel**, cette application permet de centraliser la gestion des ressources documentaires, des auteurs, des genres littéraires ainsi que le suivi des emprunts effectués par les étudiants.

L'application a été développée entièrement avec Laravel, en utilisant **Blade** pour la conception et le rendu des interfaces utilisateur.

## 🎯 Objectifs

Le projet vise principalement à mettre en pratique les concepts fondamentaux du développement backend avec Laravel, notamment :

- La gestion des routes et des contrôleurs.
- La création et l'évolution des bases de données avec les migrations.
- La manipulation des données avec Eloquent ORM.
- L'implémentation des opérations CRUD.
- La validation des données avec les Form Requests.
- La mise en place des relations entre les modèles.
- La création d'interfaces dynamiques avec Blade.

## ✨ Fonctionnalités

### 📖 Gestion des livres
- Ajouter un livre.
- Consulter la liste des livres.
- Afficher les détails d'un livre.
- Modifier les informations d'un livre.
- Supprimer un livre.

### ✍️ Gestion des auteurs
- Ajouter des auteurs.
- Consulter la liste des auteurs.
- Afficher les livres associés à un auteur.

### 🗂️ Gestion des genres
- Ajouter des genres.
- Consulter les genres disponibles.
- Associer plusieurs genres à un même livre.
- Filtrer les livres par genre.

### 🔄 Gestion des emprunts
- Enregistrer un nouvel emprunt.
- Consulter l'historique des emprunts d'un livre.
- Suivre les dates d'emprunt et de retour.

### ✅ Validation des données
- Vérification des champs obligatoires.
- Contrôle des longueurs des champs.
- Vérification de l'unicité des ISBN.
- Affichage des erreurs de validation dans les formulaires.

## 🏗️ Architecture et conception

L'application repose sur l'architecture MVC (Model-View-Controller) proposée par Laravel.

### Modèles et relations

Le système repose sur quatre modèles principaux :

| Modèle | Table | Rôle |
|---|---|---|
| Author | authors | Gestion des auteurs |
| Book | books | Gestion des livres |
| Genre | genres | Gestion des genres |
| Loan | loans | Gestion des emprunts |

Une table pivot `book_genre` assure la relation plusieurs-à-plusieurs entre les livres et les genres.

### Relations Eloquent

Les relations suivantes sont implémentées :

- **Author → Book :** relation One-to-Many (`hasMany` / `belongsTo`).
- **Book → Loan :** relation One-to-Many (`hasMany` / `belongsTo`).
- **Book ↔ Genre :** relation Many-to-Many (`belongsToMany`).

## 🛠️ Technologies utilisées

- **PHP :** langage de programmation backend.
- **Laravel :** framework backend.
- **Blade :** moteur de templates de Laravel.
- **HTML5 :** structure des interfaces.
- **CSS3 :** mise en forme des interfaces.
- **JavaScript :** interactions côté client.
- **SQL :** gestion des données relationnelles.

## ⚙️ Prérequis

Un environnement de développement compatible avec Laravel est nécessaire.

Il doit notamment disposer de :
- PHP.
- Composer.
- Un système de gestion de base de données compatible avec la configuration du projet.

## 🚀 Installation

### 1. Cloner le projet

```bash
git clone URL_DU_DEPOT
```

### 2. Accéder au dossier

```bash
cd BiblioTech
```

### 3. Installer les dépendances

```bash
composer install
```

### 4. Configurer l'environnement

```bash
cp .env.example .env
```

Configurer ensuite les informations de connexion à la base de données dans le fichier `.env`.

### 5. Générer la clé de l'application

```bash
php artisan key:generate
```

### 6. Exécuter les migrations

```bash
php artisan migrate
```

### 7. Démarrer le serveur

```bash
php artisan serve
```

L'application sera accessible à l'adresse :

`http://127.0.0.1:8000`

## 📝 Particularités du projet

BiblioTech a été conçu dans une démarche d'apprentissage pratique du framework Laravel.

Les données sont enregistrées manuellement à travers les formulaires de l'application, conformément aux consignes du projet académique.

Le projet met l'accent sur la compréhension et l'utilisation des mécanismes natifs de Laravel, sans recours à une API ou à une architecture backend externe.

## 👨‍💻 Auteur

Projet académique individuel réalisé dans le cadre du module **Développement Backend avec Laravel**.

**BiblioTech — La gestion d'une bibliothèque simplifiée et centralisée.**
