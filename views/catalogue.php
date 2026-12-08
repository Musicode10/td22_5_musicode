<main class="conteneur catalogue" id="contenu" tabindex="-1">
    <div class="catalogue-entete">
        <div>
            <h1>Catalogue des musiques</h1>
            <p class="catalogue-intro">Découvrez les morceaux disponibles et ajoutez-les à votre bibliothèque.</p>
        </div>
        <?php if ($utilisateurConnecte): ?>
            <a class="bouton-musique" href="<?= $echapper($racine) ?>/musics/new">+ Nouvelle musique</a>
        <?php endif; ?>
    </div>

    <?php if ($musiqueAjoutee): ?>
        <p class="auth-message message-musique" role="status">Musique ajoutée au catalogue.</p>
    <?php endif; ?>

    <?php if (!$musiques): ?>
        <p class="catalogue-vide">Le catalogue ne contient encore aucune musique.</p>
    <?php else: ?>
        <ul class="grille-musiques" aria-label="Morceaux du catalogue">
            <?php foreach ($musiques as $musique): ?>
                <li>
                    <article class="carte-musique">
                        <h2><?= $echapper($musique['titre']) ?></h2>
                        <?php require __DIR__ . '/resume_musique.php'; ?>
                        <div class="musique-actions">
                            <a class="fiche-action" href="<?= $echapper($racine) ?>/musics/<?= (int) $musique['id_musique'] ?>" aria-label="<?= $echapper('Voir la fiche de ' . $musique['titre']) ?>">Voir la fiche</a>
                            <?php require __DIR__ . '/ajout_bibliotheque.php'; ?>
                        </div>
                    </article>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</main>
