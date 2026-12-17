-- =====================================================================
--  REVIEWEO - Plateforme de critiques de séries TV
--  Script de création de la base de données (MySQL / MariaDB - WAMP)
--  Import : phpMyAdmin > Importer > revieweo.sql
-- =====================================================================

DROP DATABASE IF EXISTS revieweo;
CREATE DATABASE revieweo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE revieweo;

-- ---------------------------------------------------------------------
-- Table user
-- role : 1 = Utilisateur, 2 = Critique, 3 = Administrateur
-- ---------------------------------------------------------------------
CREATE TABLE `user` (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    pseudo   VARCHAR(50)  NOT NULL UNIQUE,
    email    VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role     INT          NOT NULL DEFAULT 1
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Table critique
-- Champs ajoutés au schéma imposé :
--   serie   : nom de la série TV critiquée
--   epingle : bonus "épingler une critique" (0 = non, 1 = oui)
-- ---------------------------------------------------------------------
CREATE TABLE critique (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    titre         VARCHAR(150) NOT NULL,
    serie         VARCHAR(150) NOT NULL,
    contenu       TEXT         NOT NULL,
    note          INT          NOT NULL CHECK (note BETWEEN 0 AND 10),
    date_creation DATE         NOT NULL,
    epingle       TINYINT(1)   NOT NULL DEFAULT 0,
    id_user       INT          NOT NULL,
    CONSTRAINT fk_critique_user FOREIGN KEY (id_user)
        REFERENCES `user`(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Table categorie (genres de séries)
-- ---------------------------------------------------------------------
CREATE TABLE categorie (
    id  INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Table like (association User <-> Critique)
-- "like" est un mot réservé SQL : toujours l'écrire entre backticks
-- ---------------------------------------------------------------------
CREATE TABLE `like` (
    id_user     INT NOT NULL,
    id_critique INT NOT NULL,
    PRIMARY KEY (id_user, id_critique),
    CONSTRAINT fk_like_user FOREIGN KEY (id_user)
        REFERENCES `user`(id) ON DELETE CASCADE,
    CONSTRAINT fk_like_critique FOREIGN KEY (id_critique)
        REFERENCES critique(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Table critique_categorie (association Critique <-> Categorie)
-- ---------------------------------------------------------------------
CREATE TABLE critique_categorie (
    id_critique  INT NOT NULL,
    id_categorie INT NOT NULL,
    PRIMARY KEY (id_critique, id_categorie),
    CONSTRAINT fk_cc_critique FOREIGN KEY (id_critique)
        REFERENCES critique(id) ON DELETE CASCADE,
    CONSTRAINT fk_cc_categorie FOREIGN KEY (id_categorie)
        REFERENCES categorie(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- =====================================================================
--  Données de test
--  Mot de passe de tous les comptes : Password123!
-- =====================================================================
INSERT INTO `user` (pseudo, email, password, role) VALUES
('admin',     'admin@revieweo.test',  '$2y$10$R4FdzMJTqPcW8Jc5LH6CNepNZjEjv1RVyU4TOH84M75ZTz1B6ZXOW', 3),
('serievore', 'critique1@revieweo.test', '$2y$10$R4FdzMJTqPcW8Jc5LH6CNepNZjEjv1RVyU4TOH84M75ZTz1B6ZXOW', 2),
('binge_lea', 'critique2@revieweo.test', '$2y$10$R4FdzMJTqPcW8Jc5LH6CNepNZjEjv1RVyU4TOH84M75ZTz1B6ZXOW', 2),
('tom',       'user@revieweo.test',   '$2y$10$R4FdzMJTqPcW8Jc5LH6CNepNZjEjv1RVyU4TOH84M75ZTz1B6ZXOW', 1);

INSERT INTO categorie (nom) VALUES
('Drame'), ('Comédie'), ('Science-fiction'), ('Thriller'),
('Fantastique'), ('Policier'), ('Animation'), ('Historique');

INSERT INTO critique (titre, serie, contenu, note, date_creation, epingle, id_user) VALUES
('Un chef-d''œuvre de tension', 'Breaking Bad',
 'La transformation de Walter White est l''une des plus réussies de l''histoire de la télévision. Chaque saison monte d''un cran, la mise en scène est précise et les seconds rôles sont tous mémorables. Une série à voir au moins une fois.',
 10, '2026-11-02', 1, 2),
('Nostalgie années 80 réussie', 'Stranger Things',
 'Une ambiance rétro soignée, des personnages attachants et une bande-son excellente. Les dernières saisons s''essoufflent un peu, mais le plaisir reste intact.',
 8, '2026-11-05', 0, 2),
('Glaçant et nécessaire', 'Black Mirror',
 'Chaque épisode est une petite fable sur nos usages de la technologie. Inégal selon les épisodes, mais les meilleurs restent en tête longtemps après le visionnage.',
 8, '2026-11-12', 0, 3),
('Le rire en open space', 'The Office',
 'L''humour gênant n''est pas pour tout le monde, mais une fois dedans on s''attache à toute l''équipe de Dunder Mifflin. Les premières saisons sont les meilleures.',
 7, '2026-11-20', 0, 3),
('Une fresque historique ambitieuse', 'The Crown',
 'Une reconstitution impressionnante et un casting remarquable. Le rythme est lent, ce qui peut rebuter, mais la qualité d''écriture est constante.',
 7, '2026-12-01', 0, 2),
('Animation et émotion', 'Arcane',
 'Une direction artistique unique et une histoire de sœurs bouleversante. Même sans connaître le jeu, on est embarqué dès le premier épisode.',
 9, '2026-12-08', 1, 3);

INSERT INTO critique_categorie (id_critique, id_categorie) VALUES
(1, 1), (1, 4), (1, 6),
(2, 3), (2, 5),
(3, 3), (3, 4),
(4, 2),
(5, 1), (5, 8),
(6, 7), (6, 5);

INSERT INTO `like` (id_user, id_critique) VALUES
(4, 1), (4, 2), (4, 6), (3, 1), (2, 6);
