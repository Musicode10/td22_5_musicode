<?php

if (!$utilisateurConnecte) {
    $rediriger('login');
}
if (!in_array($methode, ['GET', 'HEAD', 'POST'], true)) {
    header('Allow: GET, HEAD, POST');
    http_response_code(405);
    exit('Cette méthode n’est pas autorisée.');
}

require __DIR__ . '/../models/utilisateur.php';

$identifiant = (int) $utilisateurConnecte['id'];
$nom = $utilisateurConnecte['nom'];
$erreurs = [];
$compteModifie = $methode !== 'POST' && !empty($_SESSION['compte_modifie']);
unset($_SESSION['compte_modifie']);

try {
    $bd = connexionMusicode();
    $nomEnregistre = trouverNomUtilisateur($bd, $identifiant);
    if ($nomEnregistre === false) {
        $_SESSION = [];
        session_regenerate_id(true);
        $rediriger('login');
    }
    $nom = $nomEnregistre;

    if ($methode !== 'POST') {
        return;
    }
    if (!$csrfValide) {
        http_response_code(403);
        $erreurs[] = 'Le formulaire a expiré. Réessaie depuis cette page.';
        return;
    }

    require __DIR__ . '/validation_compte.php';
    $nom = trim($champ('nom_affichage'));
    $motDePasse = $champ('mot_de_passe');
    $confirmation = $champ('confirmation');
    $changeMotDePasse = $motDePasse !== '' || $confirmation !== '';

    if (!nomAffichageValide($nom)) {
        $erreurs[] = 'Saisis un nom d’affichage de 1 à 100 caractères.';
    }
    if ($changeMotDePasse) {
        $erreurs = array_merge($erreurs, erreursNouveauMotDePasse($motDePasse, $confirmation));
    }
    if ($erreurs) {
        http_response_code(422);
        return;
    }

    $hachage = $changeMotDePasse ? password_hash($motDePasse, PASSWORD_DEFAULT) : null;
    modifierUtilisateur($bd, $identifiant, $nom, $hachage);
    if ($changeMotDePasse) {
        session_regenerate_id(true);
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    $_SESSION['utilisateur']['nom'] = $nom;
    $_SESSION['compte_modifie'] = true;
    $rediriger('account');
} catch (PDOException $exception) {
    http_response_code(503);
    error_log('Modification du compte Musicode indisponible (' . $exception->getCode() . ').');
    $erreurs[] = 'Le service de compte est temporairement indisponible.';
}
