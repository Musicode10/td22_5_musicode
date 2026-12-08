<?php

require_once __DIR__ . '/connexion.php';

function listerBibliotheque(PDO $bd, int $utilisateur): array
{
    $requete = $bd->prepare(
        'SELECT m.id_musique, m.titre, m.auteur, m.duree_secondes, m.album, b.note
         FROM Bibliotheque b JOIN Musique m ON m.id_musique = b.id_musique
         WHERE b.id_utilisateur = ? ORDER BY m.titre, m.id_musique'
    );
    $requete->execute([$utilisateur]);
    return $requete->fetchAll(PDO::FETCH_ASSOC);
}

function listerIdentifiantsBibliotheque(PDO $bd, int $utilisateur): array
{
    $requete = $bd->prepare('SELECT id_musique FROM Bibliotheque WHERE id_utilisateur = ?');
    $requete->execute([$utilisateur]);
    return array_fill_keys($requete->fetchAll(PDO::FETCH_COLUMN), true);
}

function ajouterBibliotheque(PDO $bd, int $utilisateur, int $musique): bool
{
    $requete = $bd->prepare(
        'INSERT INTO Bibliotheque (id_utilisateur, id_musique)
         SELECT ?, id_musique FROM Musique WHERE id_musique = ?'
    );
    $requete->execute([$utilisateur, $musique]);
    return $requete->rowCount() > 0;
}

function noterBibliotheque(PDO $bd, int $utilisateur, int $musique, int $note): bool
{
    $requete = $bd->prepare('UPDATE Bibliotheque SET note = ? WHERE id_utilisateur = ? AND id_musique = ?');
    $requete->execute([$note, $utilisateur, $musique]);
    if ($requete->rowCount() > 0) {
        return true;
    }

    $requete = $bd->prepare('SELECT 1 FROM Bibliotheque WHERE id_utilisateur = ? AND id_musique = ?');
    $requete->execute([$utilisateur, $musique]);
    return $requete->fetchColumn() !== false;
}

function retirerBibliotheque(PDO $bd, int $utilisateur, int $musique): bool
{
    $requete = $bd->prepare('DELETE FROM Bibliotheque WHERE id_utilisateur = ? AND id_musique = ?');
    $requete->execute([$utilisateur, $musique]);
    return $requete->rowCount() > 0;
}
