<?php

$racine = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php')), '/.');
$chemin = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
if (!is_string($chemin)) {
    $chemin = '/';
}
if ($racine !== '' && str_starts_with($chemin, $racine . '/')) {
    $chemin = substr($chemin, strlen($racine));
}

$page = trim($chemin, '/');
if ($page === '' || $page === 'index.php') {
    $anciennePage = $_GET['page'] ?? '';
    $page = is_string($anciennePage) ? $anciennePage : '';
}

// conserve les liens du projet d’origine qui pointent vers un article.
if (ctype_digit($page) && is_file(__DIR__ . '/controllers/single.php')) {
    $_GET['page'] = $page;
    require __DIR__ . '/vendor/autoload.php';
    Dotenv\Dotenv::createImmutable(__DIR__)->load();
    require __DIR__ . '/controllers/single.php';
    return;
}

$echapper = function (string $valeur): string {
    return htmlspecialchars($valeur, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$formatDuree = function (int $duree): string {
    $minutes = intdiv($duree, 60);
    $secondes = $duree % 60;
    return sprintf('%02d:%02d', $minutes, $secondes);
};
$rediriger = function (string $destination) use ($racine): void {
    header('Location: ' . $racine . '/' . $destination, true, 303);
    exit;
};
$champ = function (string $nom): string {
    $valeur = $_POST[$nom] ?? '';
    return is_string($valeur) ? $valeur : '';
};
$methode = $_SERVER['REQUEST_METHOD'] ?? 'GET';

session_name('MUSICODE_SESSION');
session_start([
    'use_strict_mode' => 1,
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
    'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'cookie_path' => $racine . '/',
]);
header('Cache-Control: no-store');

$utilisateurConnecte = $_SESSION['utilisateur'] ?? null;
if (!isset($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}
$csrf = $_SESSION['csrf'];
$csrfValide = $methode === 'POST' && hash_equals($csrf, $champ('csrf'));
$idContenu = 'contenu';
$navigationCatalogue = false;

$route = $page;
$identifiantMusique = null;
$segments = explode('/', $page);
if (count($segments) === 2 && $segments[0] === 'musics' && $segments[1] !== '' && $segments[1] !== 'new') {
    $route = 'musics';
    $identifiantMusique = $segments[1];
}

switch ($route) {
    case 'login':
    case 'register':
    case 'logout':
        $vue = 'auth';
        $idContenu = 'formulaire';
        require __DIR__ . '/controllers/auth.php';
        $titrePage = $titreFormulaire;
        break;

    case 'account':
        $vue = 'compte';
        $titrePage = 'Mon compte';
        require __DIR__ . '/controllers/compte.php';
        break;

    case 'musics/new':
        $vue = 'ajout_musique';
        $titrePage = 'Ajouter une musique';
        require __DIR__ . '/controllers/ajout_musique.php';
        break;

    case 'library':
        $vue = 'bibliotheque';
        $titrePage = 'Ma bibliothèque';
        require __DIR__ . '/controllers/bibliotheque.php';
        break;

    case '':
    case 'musics':
        $navigationCatalogue = true;
        require __DIR__ . '/controllers/musiques.php';
        break;

    default:
        http_response_code(404);
        $vue = 'erreur';
        $titrePage = 'Page introuvable';
        $message = 'La page demandée est introuvable.';
}

require __DIR__ . '/views/cadre.php';
