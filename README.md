# 📚 BiblioTech

**BiblioTech** est une application web de gestion de bibliothèque développée avec le framework Laravel. Elle permet de centraliser et de simplifier la gestion des ressources documentaires, des utilisateurs ainsi que des opérations d'emprunt et de retour de livres.

L'application a été développée de bout en bout avec Laravel, en utilisant Blade pour la création et le rendu des interfaces utilisateur.

## 🎯 Objectifs du projet

L'objectif principal de BiblioTech est de proposer une solution numérique permettant de faciliter l'administration et le suivi des activités d'une bibliothèque.

L'application vise notamment à :
- Centraliser les informations relatives aux livres, auteurs et catégories.
- Simplifier la gestion des utilisateurs.
- Assurer le suivi des emprunts et des retours.
- Faciliter la gestion des retards et des pénalités.
- Offrir une vue globale de l'activité de la bibliothèque grâce à un tableau de bord statistique.

## ✨ Fonctionnalités principales

### 📖 Gestion des livres
- Ajouter de nouveaux livres.
- Modifier les informations des livres existants.
- Supprimer des livres.
- Consulter les livres enregistrés.

### 🗂️ Gestion des catégories
- Ajouter des catégories.
- Modifier les catégories existantes.
- Supprimer des catégories.

### ✍️ Gestion des auteurs
- Enregistrer de nouveaux auteurs.
- Modifier les informations des auteurs.
- Supprimer des auteurs.

### 👥 Gestion des utilisateurs
- Ajouter et gérer les utilisateurs.
- Modifier les informations des utilisateurs.
- Consulter les utilisateurs enregistrés.

### 🔄 Gestion des emprunts et des retours
- Enregistrer les emprunts de livres.
- Suivre les emprunts en cours.
- Enregistrer les retours de livres.
- Consulter l'historique des opérations.

### ⏰ Gestion des retards et pénalités
- Identifier les emprunts en retard.
- Assurer le suivi des retards.
- Gérer les pénalités associées.

### 🔐 Authentification et gestion des rôles
- Authentification des utilisateurs.
- Gestion des accès selon les rôles.
- Protection des fonctionnalités de l'application.

### 📊 Tableau de bord
- Visualisation des statistiques de la bibliothèque.
- Suivi global des activités.
- Consultation des indicateurs de gestion.

## 🛠️ Technologies utilisées

- **Backend :** PHP / Laravel
- **Frontend :** Blade, HTML, CSS, JavaScript
- **Moteur de templates :** Laravel Blade
- **Base de données :** À préciser.

## ⚙️ Prérequis

Pour exécuter BiblioTech, il est nécessaire de disposer d'un environnement de développement compatible avec Laravel.

Cet environnement doit notamment fournir PHP, Composer et un système de gestion de base de données compatible avec la configuration du projet.

## 🚀 Installation

1. Cloner le dépôt :

   ```bash
   git clone URL_DU_DEPOT
   ```

2. Accéder au répertoire du projet :

   ```bash
   cd BiblioTech
   ```

3. Installer les dépendances :

   ```bash
   composer install
   ```

4. Créer le fichier de configuration :

   ```bash
   cp .env.example .env
   ```

5. Générer la clé de l'application :

   ```bash
   php artisan key:generate
   ```

6. Configurer les paramètres de connexion à la base de données dans le fichier `.env`.

7. Exécuter les migrations :

   ```bash
   php artisan migrate
   ```

8. Démarrer le serveur de développement :

   ```bash
   php artisan serve
   ```

L'application sera accessible à l'adresse :

`http://127.0.0.1:8000`

## 👨‍💻 Auteur

Projet développé dans le cadre d'un travail académique et personnel.

**BiblioTech — Une solution numérique pour simplifier la gestion des bibliothèques.**
