# Préparation de la soutenance REVIEWEO

Le support est `REVIEWEO_soutenance.pptx` (15 slides, environ 12 à 15 minutes). Le texte à dire pour chaque slide est dans les **notes du présentateur** (dans PowerPoint : Affichage > Mode Présentateur).

## À compléter avant le jour J

- [ ] Slide 1 : numéro de groupe (les noms sont déjà mis)
- [ ] Slide 13 : adapter au contenu réel du cours
- [ ] Slide 14 : vos vraies difficultés

## Répartition de l'oral (environ 3 minutes chacun)

Le nom de la personne qui présente est noté au début des notes de chaque slide.

| Membre | Slides | Fichiers à connaître pour les questions |
|---|---|---|
| Anicet SALANON | 1 à 4 (intro, contexte, équipe), 9 (début : design et animations), 10 (espace critique), 14 (conclusion), 15 (questions) | `assets/css/style.css`, `includes/critique_card.php`, `critique_form.php`, `critique_delete.php`, `dashboard.php`, `critique.php` |
| Yoann NIOULE | 5 (problématique), 12 (sécurité) | `login.php`, `register.php`, `includes/functions.php` |
| Kylian MERABLI | 6 (les 3 rôles), 11 (administration) | `admin/index.php`, `admin/users.php`, `admin/critiques.php` |
| David SERI | 7 (architecture), 8 (base de données) | `sql/revieweo.sql`, `docs/conception.md`, `includes/db.php` |
| Thaveesha PANAPURA | 9 (fin : filtres et like), 13 (lien avec le cours) | `assets/js/app.js`, `api/like.php` |

Pour la démonstration : Anicet montre l'accueil et les animations, Thaveesha les filtres et le like, Anicet publie une critique depuis son tableau de bord, puis Kylian l'épingle depuis l'administration.

## Mettre le code sur GitHub (avec vos comptes)

Chaque membre doit avoir des commits à son nom : c'est ce que regarde le référent.

```bash
cd C:\wamp64\www\revieweo
git init
git add .
git commit -m "Base de données et structure du projet"
git branch -M main
git remote add origin https://github.com/<votre-compte>/revieweo.git
git push -u origin main
```

Ensuite, chaque membre clone le dépôt et fait des commits sur les fichiers de sa partie (voir le tableau ci-dessus), par exemple en les relisant et en ajoutant des commentaires.

## Démonstration conseillée (3 minutes)

1. Accueil en visiteur : filtrer par « Science-fiction », trier par likes.
2. Se connecter avec `user@revieweo.test` : liker une critique, montrer que le compteur change sans recharger.
3. Se connecter avec `critique1@revieweo.test` : tableau de bord, publier une critique, la modifier.
4. Se connecter avec `admin@revieweo.test` : épingler la nouvelle critique, la voir en tête de l'accueil, changer le rôle de `tom`.

Mot de passe de tous les comptes : `Password123!`. Réimporter `sql/revieweo.sql` juste avant pour repartir de données propres.

## Questions probables du jury et réponses

**Pourquoi le rôle est un entier ?**
Pour comparer simplement : `role >= 2` veut dire « critique ou admin ». C'est la fonction `has_role()` dans `includes/functions.php`.

**Comment empêchez-vous un critique de modifier la critique d'un autre ?**
Côté serveur, `can_edit_critique()` vérifie que `id_user` de la critique est l'utilisateur connecté, sauf si c'est un admin. Cacher le bouton ne suffit pas, car on peut taper l'URL à la main.

**Qu'est-ce qu'une requête préparée ?**
La requête est envoyée avec des `?`, et les valeurs sont envoyées à part. MySQL ne peut donc pas les interpréter comme du SQL : c'est la protection contre l'injection SQL.

**Comment sont stockés les mots de passe ?**
Hachés avec `password_hash()` (bcrypt, avec un sel automatique). À la connexion, `password_verify()` compare. On ne peut pas retrouver le mot de passe d'origine.

**C'est quoi le CSRF ?**
Un site malveillant pourrait faire envoyer un formulaire à notre site à la place de l'utilisateur connecté. On ajoute un jeton secret, stocké en session, dans chaque formulaire, et on vérifie qu'il correspond.

**Comment fonctionne le like en AJAX ?**
Le JavaScript (`assets/js/app.js`) envoie une requête `fetch` en POST à `api/like.php`. Le PHP ajoute ou supprime la ligne dans la table `like` et renvoie du JSON `{liked, count}`. Le JS met à jour le bouton sans recharger la page.

**Pourquoi la clé primaire de `like` est composée ?**
`(id_user, id_critique)` garantit qu'un utilisateur ne peut liker qu'une fois la même critique : la base refuse le doublon.

**Que se passe-t-il si on supprime un utilisateur ?**
Les clés étrangères sont en `ON DELETE CASCADE` : ses critiques, ses likes, et les liens critique-catégorie sont supprimés automatiquement.

**Pourquoi « like » est entre backticks dans les requêtes ?**
`LIKE` est un mot réservé SQL (`WHERE nom LIKE '%a%'`). Les backticks indiquent que c'est un nom de table.

**Pourquoi une transaction dans le formulaire de critique ?**
On enregistre la critique puis ses catégories. Si une étape échoue, rien n'est enregistré : pas de critique sans catégorie.

**Comment fonctionnent les filtres ?**
Chaque carte a des attributs `data-categories`, `data-note`, etc. Le JavaScript lit ces attributs et masque les cartes qui ne correspondent pas, sans appel au serveur.

**Qu'est-ce que vous amélioreriez ?**
Pagination côté serveur s'il y a beaucoup de critiques, commentaires sous les critiques, affiches des séries récupérées via une API publique, réinitialisation du mot de passe par e-mail.

**Comment sont faites les affiches des séries ? (question pour Anicet)**
Il n'y a pas d'images : `poster_hue()` calcule une couleur à partir du nom de la série (avec `crc32`), toujours la même pour une série donnée. Le CSS dessine l'affiche avec des dégradés et les initiales de la série. La note en anneau est un `conic-gradient`.

**Comment marchent les animations ? (question pour Anicet)**
En CSS avec `@keyframes` et `transition` (bobine de chargement, survol des affiches, pellicule qui défile). L'apparition des cartes au défilement utilise un `IntersectionObserver` en JavaScript qui ajoute la classe `visible`.
