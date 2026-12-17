# REVIEWEO : critiques de séries TV

Plateforme web où les utilisateurs consultent, likent et publient des critiques de séries TV.
Projet BTC 1ère année, IPSSI.

## Fonctionnalités

| Rôle | Ce qu'il peut faire |
|---|---|
| **Visiteur** | Voir la liste des critiques, les filtrer (recherche, catégorie, note) et les trier, lire une critique, s'inscrire, se connecter |
| **Utilisateur** | Tout ce qui précède + liker / unliker une critique (AJAX, sans rechargement) |
| **Critique** | Tout ce qui précède + publier, modifier, supprimer ses critiques, tableau de bord (nombre de critiques, likes reçus, note moyenne) |
| **Administrateur** | Tout ce qui précède + gérer toutes les critiques (modifier, supprimer), gérer les utilisateurs (changer le rôle, supprimer), épingler des critiques, statistiques |

Bonus réalisés : likes en AJAX, épinglage, Bootstrap 5.

Design : thème sombre « salle de cinéma », affiches générées en CSS pour chaque série (couleur calculée à partir du nom), note en anneau, et animations (écran de chargement, apparition des cartes au défilement, survol des affiches, cœurs au like, compteurs animés).

## Technologies

- HTML5, CSS3, Bootstrap 5.3 et Bootstrap Icons (fournis en local dans `assets/vendor`, le site marche sans internet)
- JavaScript (filtrage et tri dynamiques, likes en AJAX avec `fetch`)
- PHP 8 avec PDO (requêtes préparées)
- MySQL / MariaDB
- Git et GitHub

## Installation avec WAMP

1. Copier le dossier `revieweo` dans `C:\wamp64\www\` (le chemin doit être `C:\wamp64\www\revieweo`).
2. Lancer WAMP (icône verte).
3. Ouvrir http://localhost/phpmyadmin (utilisateur `root`, mot de passe vide), onglet **Importer**, choisir `sql/revieweo.sql`, puis **Exécuter**. La base `revieweo` est créée avec des données de test.
4. Ouvrir http://localhost/revieweo

Si votre configuration est différente (mot de passe MySQL, autre nom de dossier), modifier `config/config.php` (`DB_PASS`, `BASE_URL`).

## Comptes de test

Mot de passe pour tous : `Password123!`

| Rôle | E-mail |
|---|---|
| Administrateur | admin@revieweo.test |
| Critique | critique1@revieweo.test |
| Critique | critique2@revieweo.test |
| Utilisateur | user@revieweo.test |

## Structure du projet

```
revieweo/
├── index.php            Liste des critiques + filtres
├── critique.php         Lecture d'une critique + like
├── register.php / login.php / logout.php
├── dashboard.php        Tableau de bord du critique
├── critique_form.php    Création / modification d'une critique
├── critique_delete.php  Suppression (POST)
├── admin/               Statistiques, gestion des utilisateurs et des critiques
├── api/like.php         Point d'entrée AJAX pour les likes (JSON)
├── includes/            Connexion BDD, fonctions, en-tête, pied de page
├── config/config.php    Paramètres de connexion
├── assets/              CSS, JavaScript, Bootstrap
├── sql/revieweo.sql     Création de la base + jeu de données
└── docs/                MCD, MLD, captures d'écran
```

## Base de données

Voir [docs/conception.md](docs/conception.md) pour les règles de gestion, le MCD et le MLD.

## Sécurité

- Mots de passe hachés avec `password_hash()` / `password_verify()`
- Requêtes préparées PDO partout (protection contre les injections SQL)
- Échappement de tous les affichages avec `htmlspecialchars()` (protection XSS)
- Jeton CSRF sur tous les formulaires et sur l'appel AJAX
- Contrôle du rôle côté serveur sur chaque page protégée (`require_role()`), et vérification qu'un critique ne modifie que ses propres critiques
- `session_regenerate_id()` à la connexion

## Équipe

| Membre | Rôle | Réalisations |
|---|---|---|
| Anicet SALANON | Chef de projet, développeur principal | Organisation et GitHub, design cinéma et animations (`assets/css/style.css`), CRUD des critiques et tableau de bord (`critique_form.php`, `critique_delete.php`, `dashboard.php`, `critique.php`) |
| David SERI | Base de données | MCD, MLD, `sql/revieweo.sql`, données de test |
| Yoann NIOULE | Back-end et sécurité | Inscription, connexion, rôles, CSRF (`login.php`, `register.php`, `includes/functions.php`) |
| Kylian MERABLI | Administration | Gestion des utilisateurs, modération, épinglage (`admin/`) |
| Thaveesha PANAPURA | JavaScript | Filtres et tri dynamiques, likes AJAX (`assets/js/app.js`, `api/like.php`) |
