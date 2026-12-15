<div class="container container-wide">
    <div class="page-head">
        <div>
            <h2>Matériel</h2>
            <p class="muted"><?= count($items) ?> équipement<?= count($items) > 1 ? 's' : '' ?></p>
        </div>
        <a href="<?= url('/materiel/new') ?>" class="btn-neon">+ Nouveau matériel</a>
    </div>

    <?php include VIEWS . 'partials/_onglets_materiel.php'; ?>

    <form method="GET" action="<?= url('/materiel') ?>" class="filtres">
        <select name="salle" class="form-control"><?= options($salles, $idSalle, 'Toutes les salles') ?></select>
        <select name="etat" class="form-control"><?= options($etats, $idEtat, 'Tous les états') ?></select>
        <button type="submit" class="btn-edit">Filtrer</button>
        <a href="<?= url('/materiel') ?>" class="link-muted">Réinitialiser</a>
    </form>

    <div class="card">
        <?php if (!$items): ?><p class="muted">Aucun matériel.</p><?php endif; ?>
        <?php if ($items): ?>
        <table class="crud-table">
            <thead><tr><th>N°</th><th>Nom</th><th>Modèle</th><th>Marque</th><th>Salle</th><th>État</th><th>Dernière maintenance</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($items as $m): ?>
                <?php
                    $etat   = mb_strtolower($m->getEtat());
                    $classe = str_contains($etat, 'dispo') ? 'badge-ok' : (str_contains($etat, 'mainten') ? 'badge-warn' : 'badge-off');
                    $aPrevoir = $m->getDateMaintenance() === '' || $m->getDateMaintenance() < $limite;
                ?>
                <tr>
                    <td><?= $m->getId() ?></td>
                    <td><a class="name-link" href="<?= url('/materiel/show') ?>?id=<?= $m->getId() ?>"><?= e($m->getNom()) ?></a></td>
                    <td><?= e($m->getModele()) ?></td>
                    <td><?= e($m->getMarque()) ?></td>
                    <td><?= e($m->getSalle()) ?></td>
                    <td><span class="badge <?= $classe ?>"><?= e($m->getEtat()) ?></span></td>
                    <td class="<?= $aPrevoir ? 'txt-off' : '' ?>"><?= e(dateFr($m->getDateMaintenance()) ?: '—') ?><?= $aPrevoir ? ' (à prévoir)' : '' ?></td>
                    <td>
                        <a class="btn-edit" href="<?= url('/materiel/edit') ?>?id=<?= $m->getId() ?>">Modifier</a>
                        <form method="POST" action="<?= url('/materiel/destroy') ?>" class="inline-form" onsubmit="return confirm('Supprimer ce matériel ?');">
                            <?= csrfField() ?>
                            <input type="hidden" name="_method" value="DELETE">
                            <input type="hidden" name="id" value="<?= $m->getId() ?>">
                            <button type="submit" class="btn-delete">Supprimer</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>
