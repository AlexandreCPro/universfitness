<?php
// Cours regroupés par jour : "2026-12-16" => [cours, cours...]
$parJour = [];
foreach ($cours as $c) {
    $parJour[$c['Date_Res']][] = $c;
}

$lAct = array_map(fn($a) => ['id' => $a->getId(), 'libelle' => $a->getNom()], $activites);
$lSal = array_map(fn($s) => ['id' => $s->getId(), 'libelle' => $s->getNom()], $salles);
?>
<div class="container esp">

    <div class="page-head">
        <div>
            <h2>Planning des cours</h2>
            <p class="muted">Les 14 prochains jours. Un clic sur « Réserver » et c'est fait.</p>
        </div>
        <?php if ($quota !== null && $quota > 0): ?>
            <span class="esp-pastille">Cours ce mois-ci : <strong><?= $coursMois ?> / <?= $quota ?></strong></span>
        <?php endif; ?>
    </div>

    <?php if ($blocage): ?>
        <div class="esp-bandeau esp-bandeau-off">
            <div><strong><?= e($blocage) ?></strong></div>
            <?php if ($formule): ?><a href="<?= url('/espace/abonnement') ?>" class="btn-neon">Mon abonnement</a><?php endif; ?>
        </div>
    <?php endif; ?>

    <!-- Filtre par activité -->
    <nav class="esp-puces" aria-label="Filtrer par activité">
        <a href="<?= url('/espace/planning') ?>" class="<?= $idAct === 0 ? 'active' : '' ?>">Tous les cours</a>
        <?php foreach ($activites as $a): ?>
            <a href="<?= url('/espace/planning') ?>?activite=<?= $a->getId() ?>" class="<?= $idAct === $a->getId() ? 'active' : '' ?>"><?= e($a->getNom()) ?></a>
        <?php endforeach; ?>
    </nav>

    <?php if (!$parJour): ?>
        <div class="card esp-vide">
            <p><strong>Aucun cours prévu pour l'instant.</strong></p>
            <p class="muted">Propose un horaire ci-dessous : tu seras le premier inscrit et les autres pourront te rejoindre.</p>
        </div>
    <?php endif; ?>

    <?php foreach ($parJour as $jour => $liste): ?>
        <section class="esp-jour">
            <h3><?= e(jourRelatif($jour)) ?></h3>
            <div class="esp-grille">
            <?php foreach ($liste as $c):
                $cle      = $c['Date_Res'] . '|' . $c['Heure_Res'] . '|' . $c['Id_Salle'] . '|' . $c['Id_Act'];
                $idResa   = $reserves[$cle] ?? null;
                $complet  = $c['inscrits'] >= $c['places'];
                $pct      = $c['places'] > 0 ? min(100, (int)round($c['inscrits'] * 100 / $c['places'])) : 0;
                $restant  = max(0, $c['places'] - $c['inscrits']);
            ?>
                <article class="esp-cours <?= $idResa ? 'est-reserve' : '' ?>">
                    <div class="esp-cours-tete">
                        <strong class="esp-gros-petit"><?= e($c['Heure_Res']) ?></strong>
                        <span class="muted"><?= e($c['Duree_Res']) ?></span>
                    </div>
                    <h4><?= e($c['Nom_Act']) ?></h4>
                    <p class="muted"><?= e($c['Nom_Salle']) ?></p>
                    <div class="esp-jauge">
                        <span class="barre-piste"><span class="barre-rempli <?= $complet ? 'off' : ($pct >= 80 ? 'warn' : '') ?>" style="width: <?= $pct ?>%"></span></span>
                        <span class="muted"><?= $complet ? 'Plus de place' : $restant . ' place' . ($restant > 1 ? 's' : '') . ' restante' . ($restant > 1 ? 's' : '') ?></span>
                    </div>

                    <?php if ($idResa): ?>
                        <div class="esp-cours-actions">
                            <span class="badge badge-ok">Réservé</span>
                            <form method="POST" action="<?= url('/espace/annuler') ?>" onsubmit="return confirm('Annuler ce cours ?');">
                                <?= csrfField() ?>
                                <input type="hidden" name="_method" value="PATCH">
                                <input type="hidden" name="id" value="<?= (int)$idResa ?>">
                                <input type="hidden" name="retour" value="planning">
                                <button type="submit" class="btn-ghost btn-danger">Annuler</button>
                            </form>
                        </div>
                    <?php elseif ($blocage): ?>
                        <span class="muted">Réservation indisponible</span>
                    <?php elseif ($complet): ?>
                        <button type="button" class="btn-ghost btn-plein" disabled>Complet</button>
                    <?php else: ?>
                        <form method="POST" action="<?= url('/espace/reserver') ?>">
                            <?= csrfField() ?>
                            <input type="hidden" name="idAct" value="<?= (int)$c['Id_Act'] ?>">
                            <input type="hidden" name="idSalle" value="<?= (int)$c['Id_Salle'] ?>">
                            <input type="hidden" name="date" value="<?= e($c['Date_Res']) ?>">
                            <input type="hidden" name="heure" value="<?= e($c['Heure_Res']) ?>">
                            <input type="hidden" name="duree" value="<?= e($c['Duree_Res']) ?>">
                            <input type="hidden" name="retour" value="planning">
                            <button type="submit" class="btn-neon btn-plein">Réserver</button>
                        </form>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
            </div>
        </section>
    <?php endforeach; ?>

    <!-- Un autre horaire (les listes courtes sont des listes déroulantes) -->
    <?php if (!$blocage): ?>
    <details class="card esp-autre" <?= old('idAct') !== '' ? 'open' : '' ?>>
        <summary>Aucun horaire ne te convient ? Propose le tien</summary>
        <form method="POST" action="<?= url('/espace/reserver') ?>" class="form" data-defauts="<?= defautsActivites($activites) ?>">
            <?= csrfField() ?>
            <input type="hidden" name="retour" value="planning">
            <div class="form-row">
                <div class="form-group">
                    <label for="idAct">Activité *</label>
                    <select id="idAct" name="idAct" class="form-control" required><?= options($lAct, old('idAct')) ?></select>
                </div>
                <div class="form-group">
                    <label for="idSalle">Salle *</label>
                    <select id="idSalle" name="idSalle" class="form-control" required><?= options($lSal, old('idSalle')) ?></select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="date">Date *</label>
                    <input type="date" id="date" name="date" class="form-control" required min="<?= date('Y-m-d') ?>" value="<?= e(old('date')) ?>">
                </div>
                <div class="form-group">
                    <label for="heure">Heure *</label>
                    <input type="time" id="heure" name="heure" class="form-control" required value="<?= e(old('heure')) ?>">
                </div>
                <div class="form-group">
                    <label for="duree">Durée *</label>
                    <select id="duree" name="duree" class="form-control" required>
                        <?php $dureeCourante = old('duree', '1 h'); ?>
                        <?php foreach ($durees as $d): ?>
                            <option value="<?= e($d) ?>" <?= $dureeCourante === $d ? 'selected' : '' ?>><?= e($d) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-actions"><button type="submit" class="btn-neon">Réserver ce créneau</button></div>
        </form>
    </details>
    <?php endif; ?>
</div>
