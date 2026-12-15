<div class="container container-wide">
    <div class="page-head">
        <div>
            <h2>Créneaux</h2>
            <p class="muted">Planning à partir du <?= e(dateFr($depuis)) ?> — <?= count($creneaux) ?> créneau<?= count($creneaux) > 1 ? 'x' : '' ?></p>
        </div>
        <div>
            <a href="<?= url('/creneau/new') ?>" class="btn-neon">+ Nouveau créneau</a>
            <a href="<?= url('/reservation/new') ?>" class="btn-edit">+ Nouvelle réservation</a>
        </div>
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
        <div class="table-defile"><table class="crud-table">
            <thead><tr><th>Date</th><th>Heure</th><th>Activité</th><th>Salle</th><th>Remplissage</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($creneaux as $c): ?>
                <?php
                    $pct    = $c['places'] > 0 ? min(100, (int)round($c['inscrits'] * 100 / $c['places'])) : 0;
                    $complet = $c['inscrits'] >= $c['places'];
                    $lien   = lienReserver($c);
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
                    <td>
                        <?php if (!$complet): ?><a class="btn-edit" href="<?= e($lien) ?>">Réserver</a><?php endif; ?>
                        <?php if ($c['Id_Cre'] > 0 && $c['inscrits'] === 0): ?>
                            <form method="POST" action="<?= url('/creneau/destroy') ?>" class="inline-form" onsubmit="return confirm('Supprimer ce créneau ?');">
                                <?= csrfField() ?>
                                <input type="hidden" name="_method" value="DELETE">
                                <input type="hidden" name="id" value="<?= (int)$c['Id_Cre'] ?>">
                                <button type="submit" class="btn-delete">Supprimer</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
        <?php endif; ?>
    </div>
</div>
