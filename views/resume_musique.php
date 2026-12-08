<?php $duree = (int) $musique['duree_secondes']; ?>
<p class="musique-infos">
    <?= $echapper($musique['auteur']) ?>
    <?php if ($musique['album'] !== null && $musique['album'] !== ''): ?>
        <span aria-hidden="true">·</span>
        Album&nbsp;: <?= $echapper($musique['album']) ?>
    <?php endif; ?>
</p>
<p class="musique-duree">Durée&nbsp;: <time datetime="PT<?= $duree ?>S"><?= $formatDuree($duree) ?></time></p>
