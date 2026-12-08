<?php if (!$utilisateurConnecte): ?>
    <a class="bibliotheque-lien" href="<?= $echapper($racine) ?>/login">Connectez-vous pour ajouter</a>
<?php elseif (isset($collection[(int) $musique['id_musique']])): ?>
    <a class="bibliotheque-lien" href="<?= $echapper($racine) ?>/library">Dans ma bibliothèque</a>
<?php else: ?>
    <form class="action-musique" action="<?= $echapper($racine) ?>/library" method="post">
        <input type="hidden" name="csrf" value="<?= $echapper($csrf) ?>">
        <input type="hidden" name="id_musique" value="<?= (int) $musique['id_musique'] ?>">
        <button class="<?= $vue === 'musique' ? 'bouton-musique bouton-fiche' : 'bouton-musique bouton-ajouter' ?>"
                type="submit" name="action" value="ajouter" aria-label="<?= $echapper('Ajouter ' . $musique['titre'] . ' à ma bibliothèque') ?>">
            <?= $vue === 'musique' ? 'Ajouter à ma bibliothèque' : 'Ajouter' ?>
        </button>
    </form>
<?php endif; ?>
