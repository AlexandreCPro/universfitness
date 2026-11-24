<div class="container container-wide">
    <div class="page-head">
        <div>
            <h2>Créneaux</h2>
            <p class="muted">Planning à partir du <?= e(dateFr($depuis)) ?> — <?= count($creneaux) ?> créneau<?= count($creneaux) > 1 ? 'x' : '' ?></p>
        </div>
        <a href="<?= url('/reservation/new') ?>" class="btn-neon">+ Nouvelle réservation</a>
    </div>

    <form method="GET" action="<?= url('/creneau') ?>" class="filtres">
        <label class="muted" for="depuis">À partir du</label>
        <input type="date" id="depuis" name="depuis" class="form-control" value="<?= e($depuis) ?>">
        <select name="salle" class="form-control">
            <option value="">Toutes les salles</option>
            <?php foreach ($salles as $s): ?>
                <option value="<?= $s->getId() ?>" <?= $idSalle === $s->getId() ? 'selected' : '' ?>><?= e($s->getNom()) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn-edit">Filtrer</button>
    </form>

    <div class="card">
        <?php if (!$creneaux): ?><p class="muted">Aucun créneau sur cette période.</p><?php endif; ?>
        <?php if ($creneaux): ?>
        <table class="crud-table">
            <thead><tr><th>Date</th><th>Heure</th><th>Activité</th><th>Salle</th><th>Remplissage</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($creneaux as $c): ?>
                <?php
                    $pct    = $c['places'] > 0 ? min(100, (int)round($c['inscrits'] * 100 / $c['places'])) : 0;
                    $complet = $c['inscrits'] >= $c['places'];
                    $lien   = url('/reservation/new') . '?' . http_build_query([
                        'idAct' => $c['Id_Act'], 'idSalle' => $c['Id_Salle'], 'date' => $c['Date_Res'],
                        'heure' => substr($c['Heure_Res'], 0, 5), 'duree' => $c['Duree_Res'],
                    ]);
                ?>
                <tr>
                    <td><?= e(dateFr($c['Date_Res'])) ?></td>
                    <td><?= e(substr($c['Heure_Res'], 0, 5)) ?> <span class="muted">(<?= e($c['Duree_Res']) ?>)</span></td>
                    <td><?= e($c['Nom_Act']) ?></td>
                    <td><?= e($c['Nom_Salle']) ?></td>
                    <td>
                        <span class="barre-piste mini-piste"><span class="barre-rempli <?= $complet ? 'off' : '' ?>" style="width: <?= $pct ?>%"></span></span>
                        <?= $c['inscrits'] ?>/<?= $c['places'] ?><?= $complet ? ' <span class="badge badge-off">Complet</span>' : '' ?>
                    </td>
                    <td><?php if (!$complet): ?><a class="btn-edit" href="<?= e($lien) ?>">Réserver</a><?php endif; ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>
