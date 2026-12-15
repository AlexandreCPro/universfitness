<div class="container container-wide">
    <div class="page-head">
        <div>
            <h2>Maintenance du matériel</h2>
            <p class="muted"><?= count($items) ?> intervention<?= count($items) > 1 ? 's' : '' ?> (<?= e(mb_strtolower($filtres[$filtre])) ?>)</p>
        </div>
        <a href="<?= url('/maintenance/new') ?>" class="btn-neon">+ Déclarer une panne</a>
    </div>
    <?php include VIEWS . 'partials/_onglets_materiel.php'; ?>

    <nav class="onglets onglets-sec">
        <?php foreach ($filtres as $cle => $nom): ?>
            <a href="<?= url('/maintenance') ?>?filtre=<?= e($cle) ?>" class="<?= $cle === $filtre ? 'active' : '' ?>"><?= e($nom) ?></a>
        <?php endforeach; ?>
    </nav>

    <div class="card">
        <?php if (!$items): ?><p class="muted">Aucune intervention.</p><?php endif; ?>
        <?php if ($items): ?>
        <div class="table-defile">
        <table class="crud-table">
            <thead><tr><th>Équipement</th><th>Salle</th><th>Problème</th><th>Priorité</th><th>Statut</th><th>Demandée le</th><th>Terminée le</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($items as $m): ?>
                <tr>
                    <td><a class="name-link" href="<?= url('/materiel/show') ?>?id=<?= $m->getIdMat() ?>"><?= e($m->getMateriel()) ?></a></td>
                    <td><?= e($m->getSalle() ?: '—') ?></td>
                    <td><?= e($m->getProbleme()) ?></td>
                    <td><span class="badge <?= classePriorite($m->getIdPriorite()) ?>"><?= e($m->getPriorite()) ?></span></td>
                    <td><?= e($m->getStatut()) ?></td>
                    <td><?= e(dateFr($m->getDateDemande())) ?></td>
                    <td><?= e($m->getDateFin() !== '' ? dateFr($m->getDateFin()) : '—') ?></td>
                    <td><?php if (!$m->estTerminee()): ?><a class="btn-edit" href="<?= url('/maintenance/edit') ?>?id=<?= $m->getId() ?>">Mettre à jour</a><?php endif; ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
        <?php endif; ?>
    </div>
</div>
