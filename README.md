# 📚 Fiche Projet – Application Symfony de Gestion de Bibliothèque

## 🔖 Présentation

Ce projet est une **application web** développée avec **Symfony 7** permettant la gestion d'une bibliothèque. Il offre une interface intuitive pour deux types d'utilisateurs :

- **Les adhérents** peuvent consulter les livres, les emprunter, les ajouter à leurs favoris et suivre leurs emprunts via un tableau de bord.
- **Les administrateurs** peuvent gérer les livres, les emprunts et consulter les informations des adhérents depuis un tableau de bord sécurisé.

---

## 🧰 Technologies utilisées

| Technologie | Rôle |
|-------------|------|
| PHP 8.2+ | Langage backend |
| Symfony 7.x | Framework principal |
| Doctrine ORM | Accès et manipulation de la base de données |
| Twig | Moteur de templates |
| FakerPHP | Génération de fausses données |
| Bootstrap / CSS | Mise en page et design |
| Symfony Security | Authentification / gestion des rôles |
| SQLite ou MySQL | Base de données |
| Composer | Gestionnaire de dépendances PHP |

---

## 👥 Utilisateurs & rôles

### 🧑 Adhérent
- Création de compte (inscription)
- Connexion sécurisée
- Accès à son **tableau de bord**
- Visualisation du **catalogue de livres**
- Ajout/retrait de **livres en favoris**
- Emprunt de livres (avec historique des emprunts)

### 👨‍💼 Administrateur
- Connexion via compte spécial `ROLE_ADMIN`
- Accès à un **tableau de bord admin**
- **CRUD complet** des livres (ajout, modification, suppression)
- Visualisation des **adhérents inscrits**
- Suivi des **emprunts en cours**

---

## 🧪 Données de test (Fixtures)

Des **fixtures Faker** permettent de générer automatiquement :
- Des **livres aléatoires**
- Des **adhérents fictifs**
- Des **emprunts associés**
- Des **favoris** par utilisateur

### 👤 Compte administrateur (inclus dans les fixtures)
- **Email** : `admin@admin.fr`
- **Mot de passe** : `admin`

Les mots de passe des utilisateurs Faker sont hashés, donc inutilisables sans modification.

---

## 🔐 Sécurité

- Authentification via Symfony Security
- Rôles : `ROLE_ADHERENT` pour les adhérents, `ROLE_ADMIN` pour les admins
- Redirection automatique post-login :
  - Adhérent → `/adherent/dashboard`
  - Admin → `/adherent/admin`

---

## 🧭 Routes principales

| URL | Description | Accès |
|-----|-------------|-------|
| `/` | Page d’accueil | Tous |
| `/login` | Connexion | Tous |
| `/register` | Inscription | Tous |
| `/adherent/dashboard` | Tableau de bord adhérent | ROLE_ADHERENT |
| `/adherent/admin` | Tableau de bord admin | ROLE_ADMIN |

---

## 🔄 Cycle de vie d’un livre

1. **Ajout** d’un livre via l’interface admin
2. **Consultation** par les utilisateurs
3. **Ajout aux favoris** par un adhérent (facultatif)
4. **Emprunt** du livre (date d’emprunt et retour)
5. **Retour** et disponibilité pour un autre utilisateur

---

## 🚀 Installation du projet

1. Cloner le dépôt :
```bash
git clone https://github.com/ton-utilisateur/projet-bibliotheque.git
cd projet-bibliotheque
```

2. Installer les dépendances :
```bash
composer install
```

3. Créer la base de données et charger les fixtures :
```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
php bin/console doctrine:fixtures:load
```

4. Lancer le serveur Symfony :
```bash
symfony server:start
```

---

## ✅ Fonctionnalités terminées

✔ Authentification / rôles  
✔ Tableau de bord adhérent avec emprunts et favoris  
✔ Tableau de bord admin  
✔ CRUD des livres  
✔ Système de favoris  
✔ Système d’emprunt avec dates  
✔ Fixtures de test  
✔ Redirection après connexion selon le rôle

---

## 💡 Idées d'amélioration

- Système de pagination pour les listes
- Recherche avancée de livres
- Envoi automatique d’e-mails pour les retards d’emprunt
- Interface mobile-friendly
- Filtrage par genre ou auteur

---

## 👨‍💻 Auteur

Projet réalisé par **Hardel Sean**  
BTS SIO SLAM – Année scolaire 2024–2025
