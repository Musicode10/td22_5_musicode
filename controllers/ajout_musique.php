<?php

if (!$utilisateurConnecte) {
    $rediriger('login');
}
if (!in_array($methode, ['GET', 'HEAD', 'POST'], true)) {
    header('Allow: GET, HEAD, POST');
    http_response_code(405);
    exit('Cette méthode n’est pas autorisée.');
}

$titre = '';
$auteur = '';
$album = '';
$minutes = '0';
$secondes = '0';
$erreurs = [];

if ($methode !== 'POST') {
    return;
}
if (!$csrfValide) {
    http_response_code(403);
    $erreurs[] = 'Le formulaire a expiré. Réessaie depuis cette page.';
    return;
}

$titre = trim($champ('titre'));
$auteur = trim($champ('auteur'));
$album = trim($champ('album'));
$minutes = trim($champ('minutes'));
$secondes = trim($champ('secondes'));
$formatTexte = '/\A[^\p{C}]{1,255}\z/u';

if (preg_match($formatTexte, $titre) !== 1) {
    $erreurs[] = 'Saisis un titre de 1 à 255 caractères.';
}
if (preg_match($formatTexte, $auteur) !== 1) {
    $erreurs[] = 'Saisis un nom d’artiste de 1 à 255 caractères.';
}
if ($album !== '' && preg_match($formatTexte, $album) !== 1) {
    $erreurs[] = 'Saisis un nom d’album de 255 caractères maximum.';
}
$duree = 0;
$minutesValides = ctype_digit($minutes) && strlen($minutes) <= 8;
$secondesValides = ctype_digit($secondes) && strlen($secondes) <= 2 && (int) $secondes < 60;
if ($minutesValides && $secondesValides) {
    $duree = (int) $minutes * 60 + (int) $secondes;
}
if ($duree < 1 || $duree > 4294967295) {
    $erreurs[] = 'Saisis une durée positive avec des secondes comprises entre 0 et 59.';
}
if ($erreurs) {
    http_response_code(422);
    return;
}

require __DIR__ . '/../models/musique.php';

try {
    $bd = connexionMusicode();
    $albumEnBase = $album === '' ? null : $album;
    creerMusique($bd, $titre, $auteur, $duree, $albumEnBase);
    $_SESSION['ajout_musique'] = true;
    $rediriger('musics');
} catch (PDOException $exception) {
    http_response_code(503);
    error_log('Ajout de musique indisponible (' . $exception->getCode() . ').');
    $erreurs[] = 'Le morceau n’a pas pu être enregistré. Réessaie dans un instant.';
}
