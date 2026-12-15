<div class="container container-narrow">
    <p><a href="<?= url('/materiel') ?>" class="link-muted">&larr; Retour à la liste</a></p>
    <div class="card">
        <h3 class="card-title"><?= e($item->getNom()) ?> <span class="muted">(n° <?= $item->getId() ?>)</span></h3>
        <dl class="details">
            <dt>Catégorie</dt><dd><?= e($item->getCategorie()) ?></dd>
            <dt>Modèle</dt><dd><?= e($item->getModele()) ?></dd>
            <dt>Marque</dt><dd><?= e($item->getMarque()) ?></dd>
            <dt>Salle</dt><dd><?= e($item->getSalle()) ?></dd>
            <dt>État</dt><dd><?= e($item->getEtat()) ?></dd>
            <dt>Date d'achat</dt><dd><?= e(dateFr($item->getDateAchat()) ?: '—') ?></dd>
            <dt>Prix d'achat</dt><dd><?= $item->getPrixAchat() !== null ? e(number_format((float)$item->getPrixAchat(), 2, ',', ' ')) . ' €' : '—' ?></dd>
            <dt>Dernière maintenance</dt><dd><?= e(dateFr($item->getDateMaintenance()) ?: '—') ?></dd>
        </dl>
        <p><a href="<?= url('/materiel/edit') ?>?id=<?= $item->getId() ?>" class="btn-edit">Modifier</a></p>
    </div>

    <?php $maintenances = $item->getMaintenances(); ?>
    <div class="card">
        <h3 class="card-title">Historique des maintenances</h3>
        <p><a href="<?= url('/maintenance/new') ?>?materiel=<?= $item->getId() ?>" class="btn-neon">Déclarer une panne</a></p>
        <?php if (!$maintenances): ?><p class="muted">Aucune intervention enregistrée.</p><?php endif; ?>
        <?php if ($maintenances): ?>
        <div class="table-defile">
        <table class="crud-table mini">
            <thead><tr><th>Demandée le</th><th>Problème</th><th>Priorité</th><th>Statut</th><th>Terminée le</th></tr></thead>
            <tbody>
            <?php foreach ($maintenances as $m): ?>
                <tr>
                    <td><?= e(dateFr($m->getDateDemande())) ?></td>
                    <td><?= e($m->getProbleme()) ?></td>
                    <td><span class="badge <?= classePriorite($m->getIdPriorite()) ?>"><?= e($m->getPriorite()) ?></span></td>
                    <td><?= e($m->getStatut()) ?></td>
                    <td><?= e($m->getDateFin() !== '' ? dateFr($m->getDateFin()) : '—') ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
        <?php endif; ?>
    </div>
</div>
