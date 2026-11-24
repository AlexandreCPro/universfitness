<div class="container container-narrow">
    <p><a href="<?= url('/salle') ?>" class="link-muted">&larr; Retour à la liste</a></p>
    <div class="card">
        <h3 class="card-title"><?= e($item->getNom()) ?></h3>
        <dl class="details">
            <dt>Capacité</dt><dd><?= $item->getCapacite() ?> personnes</dd>
            <dt>Superficie</dt><dd><?= e($item->getSuperficie() ?: '—') ?></dd>
            <dt>État</dt><dd><span class="badge <?= $item->getIdEtat() === 1 ? 'badge-ok' : 'badge-off' ?>"><?= e($item->getLibelleEtat()) ?></span></dd>
        </dl>
        <p><a href="<?= url('/salle/edit') ?>?id=<?= $item->getId() ?>" class="btn-edit">Modifier</a></p>
    </div>

    <div class="card">
        <h3 class="card-title">Matériel de la salle (<?= count($materiel) ?>)</h3>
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
