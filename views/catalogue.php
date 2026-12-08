<main class="conteneur catalogue" id="contenu" tabindex="-1">
    <div class="catalogue-entete">
        <div>
            <h1>Catalogue des musiques</h1>
            <p class="catalogue-intro">Découvrez les morceaux disponibles.</p>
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
                <?php $duree = (int) $musique['duree_secondes']; ?>
                <li>
                    <article class="carte-musique">
                        <h2><?= $echapper($musique['titre']) ?></h2>
                        <p class="musique-infos">
                            <?= $echapper($musique['auteur']) ?>
                            <?php if ($musique['album'] !== null && $musique['album'] !== ''): ?>
                                <span aria-hidden="true">·</span>
                                Album&nbsp;: <?= $echapper($musique['album']) ?>
                            <?php endif; ?>
                        </p>
                        <p class="musique-duree">Durée&nbsp;: <time datetime="PT<?= $duree ?>S"><?= $formatDuree($duree) ?></time></p>
                        <div class="musique-actions">
                            <a class="fiche-action" href="<?= $echapper($racine) ?>/musics/<?= (int) $musique['id_musique'] ?>" aria-label="<?= $echapper('Voir la fiche de ' . $musique['titre']) ?>">Voir la fiche</a>
                        </div>
                    </article>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</main>
