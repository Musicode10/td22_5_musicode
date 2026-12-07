<?php

require_once __DIR__ . '/connexion.php';

function creerUtilisateur(PDO $bd, string $nom, string $email, string $hachage): void
{
    $requete = $bd->prepare('INSERT INTO Utilisateur (nom_affichage, email, mot_de_passe_hash) VALUES (?, ?, ?)');
    $requete->execute([$nom, $email, $hachage]);
}

function trouverUtilisateurParEmail(PDO $bd, string $email): array|false
{
    $requete = $bd->prepare('SELECT id_utilisateur, nom_affichage, mot_de_passe_hash FROM Utilisateur WHERE email = ?');
    $requete->execute([$email]);
    return $requete->fetch(PDO::FETCH_ASSOC);
}

function trouverNomUtilisateur(PDO $bd, int $identifiant): string|false
{
    $requete = $bd->prepare('SELECT nom_affichage FROM Utilisateur WHERE id_utilisateur = ?');
    $requete->execute([$identifiant]);
    return $requete->fetchColumn();
}

function modifierUtilisateur(PDO $bd, int $identifiant, string $nom, ?string $hachage): void
{
    $requete = $bd->prepare(
        'UPDATE Utilisateur
         SET nom_affichage = ?, mot_de_passe_hash = COALESCE(?, mot_de_passe_hash)
         WHERE id_utilisateur = ?'
    );
    $requete->execute([$nom, $hachage, $identifiant]);
}
