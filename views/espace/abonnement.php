<?php $jours = $adh->getJoursRestants(); ?>
<div class="container container-narrow esp">

    <div class="page-head">
        <div>
            <h2>Mon abonnement</h2>
            <p class="muted">Ta formule, ta date de fin et tes cours du mois.</p>
        </div>
    </div>

    <div class="card">
        <div class="show-head">
            <div>
                <h3 class="card-title"><?= $formule ? e($formule->getLibelle()) : 'Aucune formule' ?></h3>
                <?php if ($formule): ?><p class="esp-prix"><?= e($formule->getPrixAffiche()) ?> <span class="muted">par mois</span></p><?php endif; ?>
            </div>
            <span class="badge <?= badgeClass($adh->getLibelleStatutAdh()) ?>"><?= e($adh->getLibelleStatutAdh() ?: '—') ?></span>
        </div>

        <dl class="details">
            <dt>Valable jusqu'au</dt>
            <dd class="<?= $adh->isExpire() ? 'txt-off' : '' ?>">
                <?= e($adh->getDateFinAdhFr()) ?: '—' ?>
                <?php if ($jours !== null): ?>
                    (<?= $jours < 0 ? 'terminé' : ($jours === 0 ? 'dernier jour' : "encore $jours jour" . ($jours > 1 ? 's' : '')) ?>)
                <?php endif; ?>
            </dd>
            <?php if ($formule): ?>
                <dt>Cours ce mois-ci</dt>
                <dd><?= $coursMois ?><?= $quota === null ? ' (illimité)' : ' / ' . $quota ?></dd>
            <?php endif; ?>
        </dl>

        <?php if ($formule && $formule->getOffres()): ?>
            <h4 class="esp-sous-titre">Ce qui est inclus</h4>
            <ul class="esp-avantages">
                <?php foreach ($formule->getOffres() as $o): ?><li><?= e($o->getLibelle()) ?></li><?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <div class="form-actions">
            <?php if ($formule): ?>
                <a href="<?= url('/abonnement/choisir') ?>?formule=<?= $formule->getId() ?>" class="btn-neon">Renouveler (<?= e($formule->getPrixAffiche()) ?>)</a>
            <?php endif; ?>
            <a href="<?= url('/') ?>#tarifs" class="link-muted">Changer de formule</a>
            <?php if ($formule): ?><a href="<?= url('/abonnement/recu') ?>" class="link-muted">Dernier reçu</a><?php endif; ?>
        </div>
    </div>
</div>
