<?php

if (!$utilisateurConnecte) {
    $rediriger('login');
}
if (!in_array($methode, ['GET', 'HEAD', 'POST'], true)) {
    header('Allow: GET, HEAD, POST');
    http_response_code(405);
    exit('Cette méthode n’est pas autorisée.');
}

require __DIR__ . '/../models/bibliotheque.php';

$utilisateur = (int) $utilisateurConnecte['id'];
$musiques = [];
$erreur = '';
$confirmation = $_SESSION['confirmation_bibliotheque'] ?? '';
unset($_SESSION['confirmation_bibliotheque']);

$action = $champ('action');
if ($methode === 'POST') {
    $identifiant = filter_var($champ('id_musique'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $note = filter_var($champ('note'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 5]]);

    if (!$csrfValide) {
        http_response_code(403);
        $erreur = 'Le formulaire a expiré. Réessaie depuis cette page.';
    } elseif ($identifiant === false || !in_array($action, ['ajouter', 'noter', 'retirer'], true)) {
        http_response_code(422);
        $erreur = 'Impossible d’identifier la musique ou l’action demandée.';
    } elseif ($action === 'noter' && $note === false) {
        http_response_code(422);
        $erreur = 'Saisis une note entière entre 0 et 5.';
    }
}

try {
    $bd = connexionMusicode();

    if ($methode === 'POST' && $erreur === '') {
        switch ($action) {
            case 'ajouter':
                $effectue = ajouterBibliotheque($bd, $utilisateur, $identifiant);
                $message = 'Musique ajoutée à votre bibliothèque.';
                break;
            case 'noter':
                $effectue = noterBibliotheque($bd, $utilisateur, $identifiant, $note);
                $message = 'Note mise à jour.';
                break;
            case 'retirer':
                $effectue = retirerBibliotheque($bd, $utilisateur, $identifiant);
                $message = 'Musique retirée de votre bibliothèque.';
                break;
        }

        if ($effectue) {
            $_SESSION['confirmation_bibliotheque'] = $message;
            $rediriger('library');
        }

        http_response_code(404);
        $erreur = $action === 'ajouter'
            ? 'Ce morceau ne figure pas dans le catalogue.'
            : 'Ce morceau ne figure pas dans ta bibliothèque.';
    }

    $musiques = listerBibliotheque($bd, $utilisateur);
} catch (PDOException $exception) {
    // le code mysql 1062 indique que le morceau est déjà dans la bibliothèque.
    if ($methode === 'POST' && $action === 'ajouter' && (int) ($exception->errorInfo[1] ?? 0) === 1062) {
        $_SESSION['confirmation_bibliotheque'] = 'Cette musique figure déjà dans ta bibliothèque.';
        $rediriger('library');
    }

    http_response_code(503);
    error_log('Bibliothèque Musicode indisponible (' . $exception->getCode() . ').');
    $erreur = 'Ta bibliothèque est temporairement indisponible. Réessaie dans un instant.';
}
