<main class="conteneur catalogue" id="contenu" tabindex="-1">
    <div class="zone-ajout-musique">
        <a class="fiche-retour" href="<?= $echapper($racine) ?>/musics">← Retour au catalogue</a>
        <h1>Ajouter une musique</h1>
        <p class="catalogue-intro">Complétez les informations ci-dessous pour publier un nouveau morceau dans le catalogue.</p>

        <?php if ($erreurs): ?>
            <ul class="auth-message auth-erreur" role="alert">
                <?php foreach ($erreurs as $erreur): ?>
                    <li><?= $echapper($erreur) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <form class="formulaire-auth formulaire-musique" action="<?= $echapper($racine) ?>/musics/new" method="post">
            <input type="hidden" name="csrf" value="<?= $echapper($csrf) ?>">

            <label for="titre-musique">Titre *</label>
            <input id="titre-musique" name="titre" type="text" maxlength="255" value="<?= $echapper($titre) ?>" required>

            <label for="auteur-musique">Artiste *</label>
            <input id="auteur-musique" name="auteur" type="text" maxlength="255" value="<?= $echapper($auteur) ?>" required>

            <label for="album-musique">Album</label>
            <input id="album-musique" name="album" type="text" maxlength="255" placeholder="Optionnel" value="<?= $echapper($album) ?>">

            <fieldset class="duree-musique-champs">
                <legend>Durée *</legend>
                <div class="duree-musique-grille">
                    <div>
                        <input id="duree-minutes" name="minutes" type="number" min="0" max="71582788" value="<?= $echapper($minutes) ?>" required>
                        <label for="duree-minutes">Minutes</label>
                    </div>
                    <span aria-hidden="true">:</span>
                    <div>
                        <input id="duree-secondes" name="secondes" type="number" min="0" max="59" value="<?= $echapper($secondes) ?>" required>
                        <label for="duree-secondes">Secondes</label>
                    </div>
                </div>
            </fieldset>

            <button type="submit" class="bouton-musique">Enregistrer la musique</button>
        </form>
    </div>
</main>
