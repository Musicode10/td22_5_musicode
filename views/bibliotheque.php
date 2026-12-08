<main class="conteneur catalogue" id="contenu" tabindex="-1">
    <?php if ($erreur !== ''): ?>
        <p class="auth-message auth-erreur message-bibliotheque" role="alert"><?= $echapper($erreur) ?></p>
    <?php elseif ($confirmation !== ''): ?>
        <p class="auth-message message-musique" role="status"><?= $echapper($confirmation) ?></p>
    <?php endif; ?>

    <h1>Ma bibliothèque</h1>
    <p class="catalogue-intro">Gérez vos morceaux préférés et ajustez vos notes.</p>

    <?php if (!$musiques && $erreur === ''): ?>
        <p class="catalogue-vide">Ta bibliothèque est vide. <a class="fiche-action" href="<?= $echapper($racine) ?>/musics">Parcourir le catalogue</a></p>
    <?php elseif ($musiques): ?>
        <ul class="grille-musiques grille-bibliotheque" aria-label="Morceaux de ma bibliothèque">
            <?php foreach ($musiques as $musique): ?>
                <?php $identifiant = (int) $musique['id_musique']; ?>
                <li>
                    <article class="carte-musique">
                        <h2><?= $echapper($musique['titre']) ?></h2>
                        <?php require __DIR__ . '/resume_musique.php'; ?>

                        <form class="action-musique formulaire-note" action="<?= $echapper($racine) ?>/library" method="post">
                            <input type="hidden" name="csrf" value="<?= $echapper($csrf) ?>">
                            <input type="hidden" name="id_musique" value="<?= $identifiant ?>">
                            <label for="note-<?= $identifiant ?>">Note</label>
                            <input id="note-<?= $identifiant ?>" name="note" type="number" min="0" max="5"
                                   value="<?= $musique['note'] === null ? '' : (int) $musique['note'] ?>" required>
                            <button class="bouton-musique bouton-noter" name="action" value="noter" type="submit">Mettre à jour</button>
                        </form>
                        <form class="action-musique formulaire-retrait" action="<?= $echapper($racine) ?>/library" method="post">
                            <input type="hidden" name="csrf" value="<?= $echapper($csrf) ?>">
                            <input type="hidden" name="id_musique" value="<?= $identifiant ?>">
                            <button class="bouton-musique bouton-retirer" name="action" value="retirer" type="submit">Retirer de ma bibliothèque</button>
                        </form>
                    </article>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</main>
