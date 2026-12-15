<?php
$jours   = $adh->getJoursRestants();
$prenom  = $adh->getPrenomPer();
$bientot = $jours !== null && $jours >= 0 && $jours <= 7;
$pct     = ($quota !== null && $quota > 0) ? min(100, (int)round($coursMois * 100 / $quota)) : 0;
?>
<div class="container esp">

    <div class="page-head">
        <div>
            <h2>Bonjour <?= e($prenom) ?></h2>
            <p class="muted">Content de te revoir. Voici ton espace.</p>
        </div>
        <a href="<?= url('/espace/planning') ?>" class="btn-neon">Réserver un cours</a>
    </div>

    <?php if ($adh->isExpire() || $adh->getIdStatutAdh() !== Adherent::STATUT_ACTIF): ?>
        <div class="esp-bandeau esp-bandeau-off">
            <div>
                <strong>Ton abonnement n'est pas actif.</strong>
                <span>Renouvelle-le en 1 clic pour réserver à nouveau des cours.</span>
            </div>
            <?php if ($formule): ?><a href="<?= url('/abonnement/choisir') ?>?formule=<?= $formule->getId() ?>" class="btn-neon">Renouveler</a><?php endif; ?>
        </div>
    <?php elseif ($bientot): ?>
        <div class="esp-bandeau esp-bandeau-warn">
            <div>
                <strong>Ton abonnement se termine dans <?= $jours === 0 ? "moins d'un jour" : $jours . ' jour' . ($jours > 1 ? 's' : '') ?>.</strong>
                <span>Pense à le prolonger.</span>
            </div>
            <?php if ($formule): ?><a href="<?= url('/abonnement/choisir') ?>?formule=<?= $formule->getId() ?>" class="btn-neon">Prolonger</a><?php endif; ?>
        </div>
    <?php endif; ?>

    <!-- Prochain cours -->
    <section class="esp-hero">
        <?php if ($prochain): ?>
            <p class="esp-etiquette">Ton prochain cours</p>
            <div class="esp-hero-corps">
                <div class="esp-gros"><?= e($prochain->getHeure()) ?></div>
                <div>
                    <h3><?= e($prochain->getActivite()) ?></h3>
                    <p class="muted"><?= e(jourRelatif($prochain->getDate())) ?> · <?= e($prochain->getSalle()) ?> · <?= e($prochain->getDuree()) ?></p>
                </div>
            </div>
        <?php else: ?>
            <p class="esp-etiquette">Ton prochain cours</p>
            <div class="esp-hero-corps">
                <div>
                    <h3>Rien de prévu pour l'instant</h3>
                    <p class="muted">Choisis un cours dans le planning, ça prend 10 secondes.</p>
                </div>
            </div>
        <?php endif; ?>
    </section>

    <!-- Chiffres clés -->
    <section class="esp-tuiles">
        <a class="esp-tuile" href="<?= url('/espace/abonnement') ?>">
            <span class="esp-tuile-titre">Mon abonnement</span>
            <strong class="esp-tuile-val"><?= $formule ? e($formule->getLibelle()) : '—' ?></strong>
            <span class="badge <?= badgeClass($adh->getLibelleStatutAdh()) ?>"><?= e($adh->getLibelleStatutAdh() ?: '—') ?></span>
        </a>
        <a class="esp-tuile" href="<?= url('/espace/abonnement') ?>">
            <span class="esp-tuile-titre">Valable jusqu'au</span>
            <strong class="esp-tuile-val <?= $adh->isExpire() ? 'txt-off' : '' ?>"><?= e($adh->getDateFinAdhFr()) ?: '—' ?></strong>
            <span class="muted"><?= $jours === null ? '' : ($jours < 0 ? 'terminé' : ($jours === 0 ? 'dernier jour' : "encore $jours jour" . ($jours > 1 ? 's' : ''))) ?></span>
        </a>
        <a class="esp-tuile" href="<?= url('/espace/planning') ?>">
            <span class="esp-tuile-titre">Cours ce mois-ci</span>
            <strong class="esp-tuile-val"><?= $coursMois ?><?= $quota === null ? '' : ' / ' . $quota ?></strong>
            <?php if ($quota === null): ?>
                <span class="muted">Illimité</span>
            <?php elseif ($quota === 0): ?>
                <span class="muted">Non inclus dans ta formule</span>
            <?php else: ?>
                <span class="barre-piste"><span class="barre-rempli <?= $coursMois >= $quota ? 'warn' : '' ?>" style="width: <?= $pct ?>%"></span></span>
            <?php endif; ?>
        </a>
    </section>

    <!-- Prochains cours -->
    <section class="card esp-carte">
        <div class="esp-carte-tete">
            <h3 class="card-title">Mes prochains cours</h3>
            <?php if ($nbAVenir > 0): ?><a href="<?= url('/espace/reservations') ?>" class="link-muted">Tout voir (<?= $nbAVenir ?>)</a><?php endif; ?>
        </div>
        <?php if (!$aVenir): ?>
            <p class="muted">Aucun cours à venir.</p>
        <?php endif; ?>
        <?php foreach ($aVenir as $r): $retour = 'accueil'; include __DIR__ . '/_reservation.php'; endforeach; ?>
    </section>
</div>
