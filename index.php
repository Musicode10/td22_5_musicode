<?php

$racine = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php')), '/.');
$chemin = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$chemin = is_string($chemin) ? $chemin : '/';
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

$echapper = static fn (string $valeur): string => htmlspecialchars($valeur, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$formatDuree = static fn (int $secondes): string => sprintf('%02d:%02d', intdiv($secondes, 60), $secondes % 60);
$rediriger = static function (string $destination) use ($racine): never {
    header('Location: ' . $racine . '/' . $destination, true, 303);
    exit;
};
$champ = static fn (string $nom): string => is_string($_POST[$nom] ?? null) ? $_POST[$nom] : '';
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
$csrf = $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
$csrfValide = $methode === 'POST' && hash_equals($csrf, $champ('csrf'));
$routesAuth = ['login', 'register', 'logout'];
$idContenu = 'contenu';
$navigationCatalogue = false;

if (in_array($page, $routesAuth, true)) {
    $vue = 'auth';
    $idContenu = 'formulaire';
    require __DIR__ . '/controllers/auth.php';
    $titrePage = $titreFormulaire;
} elseif ($page === 'account') {
    $vue = 'compte';
    $titrePage = 'Mon compte';
    require __DIR__ . '/controllers/compte.php';
} elseif ($page === 'musics/new') {
    $vue = 'ajout_musique';
    $titrePage = 'Ajouter une musique';
    require __DIR__ . '/controllers/ajout_musique.php';
} elseif ($page === 'library') {
    $vue = 'bibliotheque';
    $titrePage = 'Ma bibliothèque';
    require __DIR__ . '/controllers/bibliotheque.php';
} elseif ($page === '' || $page === 'musics' || preg_match('~\Amusics/([^/]+)\z~', $page, $segments)) {
    $navigationCatalogue = true;
    $identifiantMusique = $segments[1] ?? null;
    require __DIR__ . '/controllers/musiques.php';
} else {
    http_response_code(404);
    $vue = 'erreur';
    $titrePage = 'Page introuvable';
    $message = 'La page demandée est introuvable.';
}

require __DIR__ . '/views/cadre.php';
