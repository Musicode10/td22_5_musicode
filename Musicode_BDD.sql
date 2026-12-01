CREATE DATABASE IF NOT EXISTS Musicode
    DEFAULT CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE Musicode;

CREATE TABLE IF NOT EXISTS Utilisateur (
    id_utilisateur    INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nom_affichage     VARCHAR(100) NOT NULL,
    email             VARCHAR(254) NOT NULL,
    mot_de_passe_hash VARCHAR(255) NOT NULL,
    PRIMARY KEY (id_utilisateur),
    UNIQUE KEY uq_utilisateur_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS Musique (
    id_musique     INT UNSIGNED NOT NULL AUTO_INCREMENT,
    titre          VARCHAR(255) NOT NULL,
    auteur         VARCHAR(255) NOT NULL,
    duree_secondes INT UNSIGNED NOT NULL,
    album          VARCHAR(255) NULL DEFAULT NULL,
    PRIMARY KEY (id_musique),
    CONSTRAINT chk_musique_duree CHECK (duree_secondes > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS Bibliotheque (
    id_utilisateur INT UNSIGNED NOT NULL,
    id_musique     INT UNSIGNED NOT NULL,
    note           TINYINT UNSIGNED NULL DEFAULT NULL,
    PRIMARY KEY (id_utilisateur, id_musique),
    CONSTRAINT fk_bibliotheque_utilisateur
        FOREIGN KEY (id_utilisateur) REFERENCES Utilisateur(id_utilisateur)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_bibliotheque_musique
        FOREIGN KEY (id_musique) REFERENCES Musique(id_musique)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT chk_bibliotheque_note CHECK (note IS NULL OR note BETWEEN 0 AND 5)
);
