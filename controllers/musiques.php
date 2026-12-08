<?php

if (!in_array($methode, ['GET', 'HEAD'], true)) {
    header('Allow: GET, HEAD');
    http_response_code(405);
    $vue = 'erreur';
    $titrePage = 'Méthode non autorisée';
    $message = 'Ouvre le catalogue pour consulter les musiques.';
    return;
}

require __DIR__ . '/../models/musique.php';

$formatDuree = static fn (int $secondes): string => sprintf('%02d:%02d', intdiv($secondes, 60), $secondes % 60);

try {
    if ($identifiantMusique === null) {
        $musiques = listerMusiques(connexionMusicode());
        $musiqueAjoutee = !empty($_SESSION['ajout_musique']);
        unset($_SESSION['ajout_musique']);
        $vue = 'catalogue';
        $titrePage = 'Catalogue des musiques';
        return;
    }

    $identifiant = filter_var($identifiantMusique, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $musique = $identifiant === false ? false : trouverMusique(connexionMusicode(), $identifiant);
    if ($musique !== false) {
        $vue = 'musique';
        $titrePage = $musique['titre'];
        return;
    }

    http_response_code(404);
    $vue = 'erreur';
    $titrePage = 'Musique introuvable';
    $message = 'Ce morceau ne figure pas dans le catalogue.';
} catch (PDOException $exception) {
    http_response_code(503);
    error_log('Catalogue Musicode indisponible (' . $exception->getCode() . ').');
    $vue = 'erreur';
    $titrePage = 'Catalogue indisponible';
    $message = 'Les musiques sont temporairement indisponibles. Réessaie dans un instant.';
}
