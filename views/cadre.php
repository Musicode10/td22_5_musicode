<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $echapper($titrePage) ?> - Musicode</title>
    <link rel="stylesheet" href="<?= $echapper($racine) ?>/assets/css/musicode.css">
</head>
<body>
    <a class="lien-evitement" href="#<?= $idContenu ?>">Aller au contenu</a>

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
                <a class="navigation-item" href="<?= $echapper($racine) ?>/musics"<?= $navigationCatalogue ? ' aria-current="true"' : '' ?>>Catalogue</a>
                <?php if ($utilisateurConnecte): ?>
                    <?php if ($vue === 'catalogue' || $vue === 'ajout_musique'): ?>
                        <a class="navigation-item" href="<?= $echapper($racine) ?>/musics/new"<?= $page === 'musics/new' ? ' aria-current="page"' : '' ?>>Ajouter une musique</a>
                    <?php endif; ?>
                    <a class="navigation-item" href="<?= $echapper($racine) ?>/library"<?= $page === 'library' ? ' aria-current="page"' : '' ?>>Ma bibliothèque</a>
                    <a class="navigation-item" href="<?= $echapper($racine) ?>/account"<?= $page === 'account' ? ' aria-current="page"' : '' ?>>Mon compte</a>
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

    <?php require __DIR__ . '/' . $vue . '.php'; ?>

    <footer class="pied-de-page">
        <div class="conteneur">© Musicode · IUT de Laval</div>
    </footer>
</body>
</html>
