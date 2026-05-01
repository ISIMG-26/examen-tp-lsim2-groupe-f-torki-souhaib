# Little Lemon 🍋 – Mini-Projet Web

> LSIM 2 – Technologies & Programmation Web 2025-2026  
> Enseignante : Neila CHETTAOUI

---

## 👥 Membres du groupe

| Nom & Prénom | Section |
|---|---|
| _(à compléter)_ | Groupe _ |
| _(à compléter)_ | Groupe _ |
| _(à compléter)_ | Groupe _ |

---

## 📋 Description du projet

**Little Lemon** est un site web dynamique pour un restaurant méditerranéen fictif.  
Il permet de :
- Consulter le menu avec filtrage par catégorie et recherche en temps réel (AJAX)
- Réserver une table en ligne (AJAX, sans rechargement de page)
- S'inscrire et se connecter (authentification sécurisée avec `password_hash`)
- Vérifier la disponibilité d'un email en temps réel lors de l'inscription (AJAX)

---

## 🗂️ Structure du projet

```
little_lemon/
├── index.php              ← Page d'accueil
├── README.md
│
├── html/
│   ├── menu.php           ← Page menu avec filtres et recherche
│   ├── reservation.php    ← Page réservation
│   └── auth.php           ← Page connexion / inscription
│
├── css/
│   └── style.css          ← Feuille de style externe unique
│
├── js/
│   └── main.js            ← JavaScript externe (DOM, validation, AJAX)
│
├── images/
│   ├── logo.png
│   └── ...
│
├── back/                  ← Scripts PHP (back-end)
│   ├── db.php             ← Connexion PDO MySQL
│   ├── login.php          ← Traitement connexion
│   ├── register.php       ← Traitement inscription
│   ├── logout.php         ← Déconnexion
│   ├── check_email.php    ← AJAX : vérification email
│   ├── search_menu.php    ← AJAX : recherche menu
│   └── save_reservation.php ← AJAX : enregistrement réservation
│
└── database/
    └── script.sql         ← Schéma + données de test MySQL
```

---

## ⚙️ Installation locale (XAMPP / WAMP)

1. Copier le dossier `little_lemon/` dans `htdocs/` (XAMPP) ou `www/` (WAMP)
2. Démarrer **Apache** et **MySQL**
3. Ouvrir **phpMyAdmin** → importer `database/script.sql`
4. Vérifier les identifiants dans `back/db.php` :
   ```php
   define('DB_USER', 'root');
   define('DB_PASS', '');  // votre mot de passe MySQL si défini
   ```
5. Accéder à : `http://localhost/little_lemon/`

---

## ✅ Checklist des exigences respectées

### Structure HTML
- [x] Au minimum trois pages interconnectées (`index.php`, `menu.php`, `reservation.php`, `auth.php`)
- [x] Balises sémantiques (`<header>`, `<nav>`, `<main>`, `<section>`, `<article>`, `<aside>`, `<footer>`)
- [x] Menu de navigation fonctionnel sur toutes les pages

### CSS
- [x] Fichier CSS externe (`css/style.css`)
- [x] Cohérence graphique (palette Little Lemon : jaune `#F4CE14`, vert `#495E57`)
- [x] Mise en page responsive (Grid, Flexbox, media queries)

### JavaScript – DOM
- [x] Sélection d'éléments (`getElementById`, `querySelector`, `querySelectorAll`)
- [x] Modification dynamique du contenu (salutation selon l'heure)
- [x] Ajout / suppression d'éléments (alerte dismissible, résultats AJAX)
- [x] Gestion des événements (`click`, `input`, `submit`)
- [x] Fonctionnalité interactive : filtrage du menu par catégorie

### Validation des formulaires (JS côté client)
- [x] Champs obligatoires vérifiés
- [x] Validation format email et longueur mot de passe
- [x] Messages d'erreur affichés inline
- [x] Blocage soumission si données invalides

### AJAX
- [x] `fetch()` utilisé (pas de `XMLHttpRequest`)
- [x] Mise à jour sans rechargement : recherche menu en temps réel
- [x] Vérification disponibilité email à l'inscription
- [x] Soumission réservation sans rechargement de page

### PHP (Back-end)
- [x] `$_POST` et `$_GET` utilisés
- [x] Traitement complet des formulaires (login, register, réservation)
- [x] Code organisé en scripts distincts (`back/`)
- [x] Génération de contenu dynamique (menu depuis DB)

### Base de données MySQL
- [x] 4 tables liées : `utilisateurs`, `categories_menu`, `menu_items`, `reservations`
- [x] Clés étrangères entre tables
- [x] SELECT, INSERT utilisés dans l'application
- [x] UPDATE/DELETE disponibles via phpMyAdmin + vues SQL

### Interface & Qualité
- [x] Design cohérent avec la charte Little Lemon
- [x] Responsive mobile (hamburger menu)
- [x] Navigation intuitive

---

## 🔐 Sécurité

- Mots de passe hashés avec `password_hash()` / `password_verify()`
- Requêtes préparées PDO (protection injection SQL)
- `htmlspecialchars()` sur toutes les sorties (protection XSS)
- Sessions PHP sécurisées

---

## 📦 Technologies utilisées

| Technologie | Usage |
|---|---|
| HTML5 sémantique | Structure des pages |
| CSS3 natif | Mise en forme (Grid, Flexbox, Variables CSS) |
| JavaScript natif (ES6+) | DOM, validation, AJAX (`fetch`) |
| PHP 8 natif | Back-end, sessions, traitement formulaires |
| MySQL 8 | Base de données |
| PDO | Connexion sécurisée à la base de données |

> ⚠️ Aucun framework ni template utilisé (React, Angular, Laravel, Bootstrap interdits).
