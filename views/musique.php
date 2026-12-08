<main class="conteneur zone-fiche" id="contenu" tabindex="-1">
    <a class="fiche-retour" href="<?= $echapper($racine) ?>/musics">← Retour au catalogue</a>
    <article class="carte-musique-detail" aria-labelledby="titre-musique">
        <?php $duree = (int) $musique['duree_secondes']; ?>
        <h1 id="titre-musique"><?= $echapper($musique['titre']) ?></h1>
        <p class="fiche-auteur">Par <?= $echapper($musique['auteur']) ?></p>
        <dl class="fiche-infos">
            <div>
                <dt>Album</dt>
                <dd><?= $musique['album'] !== null && $musique['album'] !== '' ? $echapper($musique['album']) : 'Non renseigné' ?></dd>
            </div>
            <div>
                <dt>Durée</dt>
                <dd><time datetime="PT<?= $duree ?>S"><?= $formatDuree($duree) ?></time></dd>
            </div>
        </dl>
        <div class="fiche-actions">
            <?php require __DIR__ . '/ajout_bibliotheque.php'; ?>
        </div>
    </article>
</main>
