<div class="container container-narrow">
    <p><a href="<?= url('/salle') ?>" class="link-muted">&larr; Retour à la liste</a></p>
    <div class="card">
        <h3 class="card-title"><?= e($item->getNom()) ?></h3>
        <dl class="details">
            <dt>Capacité</dt><dd><?= $item->getCapacite() ?> personnes</dd>
            <dt>Superficie</dt><dd><?= e($item->getSuperficie() ?: '—') ?></dd>
            <dt>Localisation</dt><dd><?= e($item->getLocalisation() ?: '—') ?></dd>
            <dt>État</dt><dd><span class="badge <?= $item->getIdEtat() === 1 ? 'badge-ok' : 'badge-off' ?>"><?= e($item->getLibelleEtat()) ?></span></dd>
        </dl>
        <p><a href="<?= url('/salle/edit') ?>?id=<?= $item->getId() ?>" class="btn-edit">Modifier</a></p>
    </div>

    <div class="card">
        <h3 class="card-title">Équipements par type</h3>
        <?php if (!$equipements): ?><p class="muted">Aucun équipement dans cette salle.</p><?php endif; ?>
        <?php if ($equipements): ?>
        <div class="table-defile">
        <table class="crud-table mini">
            <thead><tr><th>Type</th><th class="centre">Total</th><th class="centre">Disponibles</th><th class="centre">Maintenance</th><th class="centre">Hors service</th></tr></thead>
            <?php foreach ($equipements as $q): ?>
                <tr>
                    <td><?= e($q['Libelle_Mod']) ?></td>
                    <td class="centre"><strong><?= (int)$q['total'] ?></strong></td>
                    <td class="centre"><?= (int)$q['disponibles'] ?></td>
                    <td class="centre"><?= (int)$q['maintenance'] ?></td>
                    <td class="centre"><?= (int)$q['hors_service'] ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
        </div>
        <?php endif; ?>
    </div>

    <div class="card">
        <h3 class="card-title">Détail du matériel (<?= count($materiel) ?>)</h3>
        <?php if (!$materiel): ?><p class="muted">Aucun matériel dans cette salle.</p><?php endif; ?>
        <?php if ($materiel): ?>
        <table class="crud-table mini">
            <?php foreach ($materiel as $m): ?>
                <tr><td><?= e($m['Nom_Mat']) ?></td><td class="muted"><?= e((string)$m['Libelle_EtatMat']) ?></td></tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
</div>
