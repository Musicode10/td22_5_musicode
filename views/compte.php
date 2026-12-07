<main class="conteneur zone-auth" id="contenu" tabindex="-1">
    <section class="carte-auth carte-compte" aria-labelledby="titre-compte">
        <h1 id="titre-compte">Mon compte</h1>

        <?php if ($erreurs): ?>
            <ul class="auth-message auth-erreur" role="alert">
                <?php foreach ($erreurs as $erreur): ?>
                    <li><?= $echapper($erreur) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
        <?php if ($compteModifie && !$erreurs): ?>
            <p class="auth-message auth-succes" role="status">Tes informations ont été mises à jour.</p>
        <?php endif; ?>

        <form class="formulaire-auth formulaire-compte" action="<?= $echapper($racine) ?>/account" method="post">
            <input type="hidden" name="csrf" value="<?= $echapper($csrf) ?>">

            <label for="nom-affichage">Nom d’affichage</label>
            <input id="nom-affichage" name="nom_affichage" type="text" autocomplete="nickname" maxlength="100" value="<?= $echapper($nom) ?>" required>

            <div class="champs-mot-de-passe">
                <div>
                    <label for="mot-de-passe">Nouveau mot de passe</label>
                    <input id="mot-de-passe" name="mot_de_passe" type="password" autocomplete="new-password" minlength="8" maxlength="72" aria-describedby="aide-mot-de-passe">
                </div>
                <div>
                    <label for="confirmation">Confirmation</label>
                    <input id="confirmation" name="confirmation" type="password" autocomplete="new-password" minlength="8" maxlength="72">
                </div>
            </div>
            <p class="compte-aide" id="aide-mot-de-passe">Laisse les deux champs vides pour conserver ton mot de passe actuel.</p>

            <button type="submit" class="auth-action compte-action">Mettre à jour</button>
        </form>
    </section>
</main>
