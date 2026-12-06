<?php

$methode = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if (!in_array($methode, ['GET', 'POST'], true) || ($page === 'logout' && $methode !== 'POST')) {
    header($page === 'logout' ? 'Allow: POST' : 'Allow: GET, POST');
    http_response_code(405);
    exit('Cette méthode n’est pas autorisée.');
}

$rediriger = static function (string $destination) use ($racine): never {
    header('Location: ' . $racine . '/' . $destination, true, 303);
    exit;
};

$champ = static fn (string $nom): string => is_string($_POST[$nom] ?? null) ? $_POST[$nom] : '';
$csrfValide = $methode === 'POST' && hash_equals($csrf, $champ('csrf'));

if ($page === 'logout') {
    if (!$csrfValide) {
        http_response_code(403);
        exit('Le formulaire a expiré. Recharge la page et réessaie.');
    }

    $_SESSION = [];
    session_regenerate_id(true);
    $rediriger('index.php');
}

if ($utilisateurConnecte) {
    $rediriger('index.php');
}

$estInscription = $page === 'register';
$titreFormulaire = $estInscription ? 'Inscription' : 'Connexion';
$nom = '';
$email = '';
$erreurs = [];
$compteCree = !$estInscription && !empty($_SESSION['compte_cree']);
if ($compteCree) {
    unset($_SESSION['compte_cree']);
}

if ($methode !== 'POST') {
    return;
}

if (!$csrfValide) {
    http_response_code(403);
    $erreurs[] = 'Le formulaire a expiré. Réessaie depuis cette page.';
    return;
}

$nom = trim($champ('nom_affichage'));
$email = strtolower(trim($champ('email')));
$motDePasse = $champ('mot_de_passe');

if ($estInscription && preg_match('/\A[^\p{C}]{1,100}\z/u', $nom) !== 1) {
    $erreurs[] = 'Saisis un nom d’affichage de 1 à 100 caractères.';
}
if (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $erreurs[] = 'Saisis une adresse e-mail valide.';
}

$motDePasseValide = $motDePasse !== '' && strlen($motDePasse) <= 72 && !str_contains($motDePasse, "\0");
if ($estInscription) {
    if (!$motDePasseValide || preg_match('/.{8}/us', $motDePasse) !== 1) {
        $erreurs[] = 'Le mot de passe doit contenir au moins 8 caractères et au plus 72 octets.';
    }
    if ($motDePasse !== $champ('confirmation')) {
        $erreurs[] = 'Les deux mots de passe doivent correspondre.';
    }
} elseif (!$motDePasseValide) {
    $erreurs[] = 'Saisis un mot de passe valide.';
}

if ($erreurs) {
    http_response_code(422);
    return;
}

require __DIR__ . '/../models/utilisateur.php';

try {
    $bd = connexionMusicode();
    if ($estInscription) {
        creerUtilisateur($bd, $nom, $email, password_hash($motDePasse, PASSWORD_DEFAULT));
        $_SESSION['compte_cree'] = true;
        $rediriger('login');
    }

    $compte = trouverUtilisateurParEmail($bd, $email);
    if (!$compte || !password_verify($motDePasse, $compte['mot_de_passe_hash'])) {
        http_response_code(401);
        $erreurs[] = 'Adresse e-mail ou mot de passe incorrect.';
        return;
    }

    session_regenerate_id(true);
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
    $_SESSION['utilisateur'] = ['id' => (int) $compte['id_utilisateur'], 'nom' => $compte['nom_affichage']];
    $rediriger('index.php');
} catch (PDOException $exception) {
    if ($estInscription && (int) ($exception->errorInfo[1] ?? 0) === 1062) {
        http_response_code(409);
        $erreurs[] = 'Cette adresse e-mail est déjà utilisée.';
        return;
    }

    http_response_code(503);
    error_log('Connexion Musicode indisponible (' . $exception->getCode() . ').');
    $erreurs[] = 'Le service de compte est temporairement indisponible.';
}
