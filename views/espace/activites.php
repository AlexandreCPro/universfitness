<div class="container esp">

    <div class="page-head">
        <div>
            <h2>Activités</h2>
            <p class="muted">Ce que propose la salle. Clique sur une activité pour voir ses prochains cours.</p>
        </div>
    </div>

    <div class="esp-grille esp-grille-large">
    <?php foreach ($activites as $a):
        $p = $prochains[$a->getId()] ?? null; ?>
        <article class="card esp-activite">
            <h3><?= e($a->getNom()) ?></h3>
            <p class="muted"><?= $a->getCapacite() ?> places maximum · <?= e($a->getDureeAffichee()) ?><?= $a->getNomSalle() ? ' · ' . e($a->getNomSalle()) : '' ?></p>
            <?php $coachs = $a->getCoachs(); if ($coachs): ?>
                <p class="muted">Coach : <?= e(implode(', ', $coachs)) ?></p>
            <?php endif; ?>
            <p>
                <?php if ($p): ?>
                    Prochain cours : <strong><?= e(jourRelatif($p['Date_Res'])) ?> à <?= e($p['Heure_Res']) ?></strong><br>
                    <span class="muted"><?= e($p['Nom_Salle']) ?></span>
                <?php else: ?>
                    <span class="muted">Aucun cours programmé pour le moment.</span>
                <?php endif; ?>
            </p>
            <a href="<?= url('/espace/planning') ?>?activite=<?= $a->getId() ?>" class="btn-edit">Voir le planning</a>
        </article>
    <?php endforeach; ?>
    </div>
</div>
