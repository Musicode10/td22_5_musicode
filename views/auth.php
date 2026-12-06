<main class="conteneur zone-auth" id="formulaire" tabindex="-1">
    <section class="carte-auth" aria-labelledby="titre-auth">
        <h1 id="titre-auth"><?= $echapper($titreFormulaire) ?></h1>

        <?php if ($erreurs): ?>
            <ul class="auth-message auth-erreur" role="alert">
                <?php foreach ($erreurs as $erreur): ?>
                    <li><?= $echapper($erreur) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
        <?php if ($compteCree): ?>
            <p class="auth-message auth-succes" role="status">Ton compte est créé. Tu peux te connecter.</p>
        <?php endif; ?>

        <form class="formulaire-auth" action="<?= $echapper($racine . '/' . $page) ?>" method="post">
            <input type="hidden" name="csrf" value="<?= $echapper($csrf) ?>">

            <?php if ($estInscription): ?>
                <label for="nom-affichage">Nom d’affichage</label>
                <input id="nom-affichage" name="nom_affichage" type="text" autocomplete="nickname" maxlength="100" value="<?= $echapper($nom) ?>" required>
            <?php endif; ?>

            <label for="email">Adresse e-mail</label>
            <input id="email" name="email" type="email" autocomplete="email" maxlength="254" value="<?= $echapper($email) ?>" required>

            <label for="mot-de-passe">Mot de passe</label>
            <input id="mot-de-passe" name="mot_de_passe" type="password" autocomplete="<?= $estInscription ? 'new-password' : 'current-password' ?>"<?= $estInscription ? ' minlength="8" maxlength="72"' : '' ?> required>

            <?php if ($estInscription): ?>
                <label for="confirmation">Confirme le mot de passe</label>
                <input id="confirmation" name="confirmation" type="password" autocomplete="new-password" minlength="8" maxlength="72" required>
            <?php endif; ?>

            <button type="submit" class="auth-action"><?= $estInscription ? 'Créer mon compte' : 'Se connecter' ?></button>
        </form>

        <p class="auth-alternative">
            <?php if ($estInscription): ?>
                Déjà inscrit ? <a href="<?= $echapper($racine) ?>/login">Se connecter</a>
            <?php else: ?>
                Pas encore de compte ? <a href="<?= $echapper($racine) ?>/register">Créer un compte</a>
            <?php endif; ?>
        </p>
    </section>
</main>
