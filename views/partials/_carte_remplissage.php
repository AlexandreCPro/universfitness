<?php /* Carte « Taux de remplissage » (admin + employé) : attend $remplissage (voir Stats::tauxRemplissage) */ ?>
<div class="card">
    <h3 class="card-title">Taux de remplissage des cours</h3>
    <p class="muted"><?= $remplissage['inscrits'] ?> place<?= $remplissage['inscrits'] > 1 ? 's' : '' ?> réservée<?= $remplissage['inscrits'] > 1 ? 's' : '' ?> sur <?= $remplissage['places'] ?> (<?= $remplissage['nbCours'] ?> cours, 7 prochains jours)</p>
    <?php if (!$remplissage['parActivite']): ?><p class="muted">Aucun cours réservé sur la période.</p><?php endif; ?>
    <?php foreach ($remplissage['parActivite'] as $nom => $taux): ?>
        <div class="barre-ligne">
            <span class="barre-nom"><?= e((string)$nom) ?></span>
            <span class="barre-piste"><span class="barre-rempli <?= $taux >= 90 ? 'off' : ($taux >= 70 ? 'warn' : 'ok') ?>" style="width: <?= (int)$taux ?>%"></span></span>
            <span class="barre-val"><?= (int)$taux ?> %</span>
        </div>
    <?php endforeach; ?>
</div>
