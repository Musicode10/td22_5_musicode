<?php

$routesAuth = ['login', 'register', 'logout'];
$page = $_GET['page'] ?? '';
if ($page === '') {
    $chemin = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    $segment = is_string($chemin) ? basename(rtrim($chemin, '/')) : '';
    $page = in_array($segment, $routesAuth, true) ? $segment : '';
}

// conserve les liens du projet d’origine qui pointent vers un article.
if (is_file(__DIR__ . '/controllers/single.php') && is_string($page) && !empty($page) && !in_array($page, $routesAuth, true)) {
    require __DIR__ . '/vendor/autoload.php';

    $dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
    $dotenv->load();

    require __DIR__ . '/controllers/single.php';
    return;
}

$racine = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php')), '/.');
$echapper = static fn (string $valeur): string => htmlspecialchars($valeur, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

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
$afficheFormulaire = in_array($page, $routesAuth, true);
if ($afficheFormulaire) {
    require __DIR__ . '/controllers/auth.php';
}

$musiques = [
    ['titre' => 'Bohemian Rhapsody', 'auteur' => 'Queen', 'album' => 'A Night at the Opera', 'duree_secondes' => 355],
    ['titre' => 'Imagine', 'auteur' => 'John Lennon', 'album' => 'Imagine', 'duree_secondes' => 183],
    ['titre' => 'Stairway to Heaven', 'auteur' => 'Led Zeppelin', 'album' => 'Led Zeppelin IV', 'duree_secondes' => 482],
];

$titrePage = $afficheFormulaire ? $titreFormulaire : 'Catalogue des musiques';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $echapper($titrePage) ?> - Musicode</title>
    <link rel="stylesheet" href="<?= $echapper($racine) ?>/assets/css/musicode.css">
</head>
<body>
    <a class="lien-evitement" href="#<?= $afficheFormulaire ? 'formulaire' : 'catalogue' ?>">Aller au contenu</a>

    <header class="en-tete">
        <div class="conteneur en-tete-contenu">
            <a class="marque" href="<?= $echapper($racine) ?>/index.php">
                <svg class="marque-logo" viewBox="0 0 96 96" aria-hidden="true" focusable="false">
                    <defs>
                        <linearGradient id="musicode-accent" x1="20" y1="29" x2="77" y2="68" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#78DFFF"/>
                            <stop offset="1" stop-color="#A9A1FF"/>
                        </linearGradient>
                    </defs>
                    <rect x="3" y="3" width="90" height="90" rx="24" fill="#0F172A"/>
                    <g fill="none" stroke="url(#musicode-accent)" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M29.5 35.5 18.5 47.5 29.5 59.5m38-24 11 12-11 12" stroke-width="5.6"/>
                        <path d="M50.8 57V31.5c2.8 4.5 7.2 4.6 9.2 8.4" stroke-width="6.1"/>
                    </g>
                    <ellipse cx="43.7" cy="61.4" rx="10" ry="7.1" transform="rotate(-19 43.7 61.4)" fill="url(#musicode-accent)"/>
                </svg>
                <span>Musicode</span>
            </a>

            <nav class="navigation" aria-label="Navigation principale">
                <a class="navigation-item" href="<?= $echapper($racine) ?>/index.php#catalogue"<?= $afficheFormulaire ? '' : ' aria-current="page"' ?>>Catalogue</a>
                <?php if ($utilisateurConnecte): ?>
                    <span class="navigation-item">Bonjour <?= $echapper($utilisateurConnecte['nom']) ?></span>
                    <form class="navigation-formulaire" action="<?= $echapper($racine) ?>/logout" method="post">
                        <input type="hidden" name="csrf" value="<?= $echapper($csrf) ?>">
                        <button class="navigation-item navigation-deconnexion" type="submit">Déconnexion</button>
                    </form>
                <?php else: ?>
                    <a class="navigation-item" href="<?= $echapper($racine) ?>/login"<?= $page === 'login' ? ' aria-current="page"' : '' ?>>Connexion</a>
                    <a class="navigation-item" href="<?= $echapper($racine) ?>/register"<?= $page === 'register' ? ' aria-current="page"' : '' ?>>Inscription</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <?php if ($afficheFormulaire): ?>
        <?php require __DIR__ . '/views/auth.php'; ?>
    <?php else: ?>
    <main class="conteneur catalogue" id="catalogue" tabindex="-1">
        <h1>Catalogue des musiques</h1>
        <p class="catalogue-intro">Découvrez les morceaux disponibles et ajoutez-les à votre bibliothèque.</p>

        <ul class="grille-musiques" aria-label="Morceaux du catalogue">
            <?php foreach ($musiques as $musique): ?>
                <?php
                $minutes = intdiv($musique['duree_secondes'], 60);
                $secondes = $musique['duree_secondes'] % 60;
                ?>
                <li>
                    <article class="carte-musique">
                        <h2><?= $echapper($musique['titre']) ?></h2>
                        <p class="musique-infos">
                            <?= $echapper($musique['auteur']) ?>
                            <span aria-hidden="true">·</span>
                            Album&nbsp;: <?= $echapper($musique['album']) ?>
                        </p>
                        <p class="musique-duree">Durée&nbsp;: <time datetime="PT<?= $musique['duree_secondes'] ?>S"><?= sprintf('%02d:%02d', $minutes, $secondes) ?></time></p>
                        <div class="musique-actions">
                            <button class="fiche-action" type="button" disabled>Voir la fiche</button>
                            <?php if (!$utilisateurConnecte): ?>
                                <span class="bibliotheque-aide">Connectez-vous pour ajouter</span>
                            <?php endif; ?>
                        </div>
                    </article>
                </li>
            <?php endforeach; ?>
        </ul>
    </main>
    <?php endif; ?>

    <footer class="pied-de-page">
        <div class="conteneur">© Musicode · IUT de Laval</div>
    </footer>
</body>
</html>
