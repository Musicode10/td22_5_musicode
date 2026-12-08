<?php

require_once __DIR__ . '/connexion.php';

function listerMusiques(PDO $bd): array
{
    $requete = $bd->query(
        'SELECT id_musique, titre, auteur, duree_secondes, album
         FROM Musique ORDER BY titre, id_musique'
    );
    return $requete->fetchAll(PDO::FETCH_ASSOC);
}

function trouverMusique(PDO $bd, int $identifiant): array|false
{
    $requete = $bd->prepare(
        'SELECT id_musique, titre, auteur, duree_secondes, album FROM Musique WHERE id_musique = ?'
    );
    $requete->execute([$identifiant]);
    return $requete->fetch(PDO::FETCH_ASSOC);
}

function creerMusique(PDO $bd, string $titre, string $auteur, int $duree, ?string $album): void
{
    $requete = $bd->prepare(
        'INSERT INTO Musique (titre, auteur, duree_secondes, album) VALUES (?, ?, ?, ?)'
    );
    $requete->execute([$titre, $auteur, $duree, $album]);
}
