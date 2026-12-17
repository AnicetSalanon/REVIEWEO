# Conception de la base de données REVIEWEO

## Règles de gestion

1. Un utilisateur a un pseudo et un e-mail uniques, un mot de passe (haché) et un rôle : 1 Utilisateur, 2 Critique, 3 Administrateur.
2. Un utilisateur de rôle Critique (ou Admin) peut rédiger 0 à n critiques. Une critique est rédigée par un et un seul utilisateur.
3. Une critique porte sur une série, a un titre, un contenu, une note de 0 à 10 et une date de création.
4. Une critique appartient à au moins une catégorie (genre). Une catégorie peut regrouper 0 à n critiques.
5. Un utilisateur connecté peut liker 0 à n critiques, une seule fois chacune. Une critique peut être likée 0 à n fois.
6. Un administrateur peut épingler une critique pour la mettre en avant.

## MCD (Merise)

![MCD](mcd.png)

| Association | Côté 1 | Côté 2 |
|---|---|---|
| RÉDIGER | USER 0,n | CRITIQUE 1,1 |
| LIKER | USER 0,n | CRITIQUE 0,n |
| APPARTENIR | CRITIQUE 1,n | CATEGORIE 0,n |

## MLD

Clé primaire soulignée (_x_), clé étrangère précédée de #.

- **user** (_id_, pseudo, email, password, role)
- **critique** (_id_, titre, serie, contenu, note, date_creation, epingle, #id_user)
- **categorie** (_id_, nom)
- **like** (_#id_user_, _#id_critique_)
- **critique_categorie** (_#id_critique_, _#id_categorie_)

Passage MCD vers MLD :
- RÉDIGER est une association 1,1 / 0,n : elle disparaît et la clé de USER migre dans CRITIQUE (`id_user`).
- LIKER et APPARTENIR sont des associations n,n : elles deviennent des tables dont la clé primaire est composée des deux clés étrangères.

## Écarts avec le schéma fourni (justifiés)

- `critique.serie` : nom de la série critiquée, nécessaire pour la thématique séries TV.
- `critique.epingle` : bonus « épingler des critiques ».
- Toutes les clés étrangères sont en `ON DELETE CASCADE` : supprimer un utilisateur supprime ses critiques et ses likes.

Le script complet est dans [`sql/revieweo.sql`](../sql/revieweo.sql).
