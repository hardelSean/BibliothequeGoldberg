# 📚 Bibliothèque Goldberg

Une application web complète de gestion de bibliothèque réalisée avec **Symfony 7.4**.
Ce projet permet aux utilisateurs de consulter un catalogue, de s'inscrire et d'emprunter des livres, et aux administrateurs de gérer le stock et les contenus.

## ✨ Fonctionnalités

### 👤 Partie Publique (Front-Office)
* **Catalogue Interactif :** Liste des livres avec pagination, recherche par mots-clés et filtres par genre.
* **Fiches Détaillées :** Affichage dynamique des couvertures (Uploads personnalisés ou API OpenLibrary).
* **Compte Lecteur :** Inscription, connexion sécurisée, gestion du profil et changement de mot de passe.
* **Emprunts :** Réservation de livres et vérification des stocks en temps réel.
* **Design :** Interface responsive et moderne (Bootstrap 5 + Animations GSAP).

### 🛡️ Administration (Back-Office)
* **Dashboard :** Statistiques globales (nombre de livres, utilisateurs, genres).
* **CRUD Complet :** Création, modification et suppression des Auteurs, Genres et Livres.
* **Upload d'Images :** Gestion des couvertures de livres via VichUploader.
* **Sécurité :** Accès restreint aux administrateurs (ROLE_ADMIN).

## 🛠️ Stack Technique

* **Framework :** Symfony 7.4 (LTS)
* **Langage :** PHP 8.2+
* **Base de données :** MySQL / MariaDB (via Doctrine ORM)
* **Frontend :** Twig, Bootstrap 5, GSAP (Animations)
* **Gestion des fichiers :** VichUploaderBundle
* **Pagination :** KnpPaginatorBundle

## 🚀 Installation

Prérequis : PHP, Composer et une base de données MySQL locale (ou Docker).

1.  **Cloner le projet**
    ```bash
    git clone [https://github.com/TON_PSEUDO/bibliotheque-goldberg.git](https://github.com/TON_PSEUDO/bibliotheque-goldberg.git)
    cd bibliotheque-goldberg
    ```

2.  **Installer les dépendances**
    ```bash
    composer install
    ```

3.  **Configurer l'environnement**
    Créez un fichier `.env.local` et configurez votre base de données :
    ```dotenv
    DATABASE_URL="mysql://root:root@127.0.0.1:3306/bibliotheque_goldberg?serverVersion=8.0"
    ```

4.  **Créer la base de données et les tables**
    ```bash
    php bin/console doctrine:database:create
    php bin/console doctrine:migrations:migrate
    ```

5.  **Charger les fausses données (Fixtures)**
    Pour avoir des livres, des auteurs et des utilisateurs de test :
    ```bash
    php bin/console doctrine:fixtures:load
    ```

6.  **Lancer le serveur**
    ```bash
    symfony server:start
    ```
    Accédez au site sur : `http://127.0.0.1:8000`

## 🔑 Utilisateurs de Test

Suite au chargement des fixtures, vous pouvez utiliser ces comptes :

* **Administrateur :**
    * Email : `admin@bibliotheque.com`
    * Mot de passe : `admin123`
* **Lecteur (Adhérent) :**
    * Email : (n'importe quel email généré par les fixtures)
    * Mot de passe : `password123`

## 📸 Aperçu

![Page d'accueil de la Bibliothèque](public/images/screenshots/homepage.png)

## 👨‍💻 Auteur

Ce projet a été développé par **Sean Hardel**.

* 🌍 **Mon Portfolio** : [Voir mon site](https://hardelsean.github.io/PortFolio/)
* 💼 **LinkedIn** : [Sean Hardel](https://www.linkedin.com/in/sean-hardel-2b4201355/)
* 🐙 **GitHub** : [@hardelSean](https://github.com/hardelSean)