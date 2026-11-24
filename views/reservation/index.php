<div class="container container-wide">
    <div class="page-head">
        <div>
            <h2>Réservations</h2>
            <p class="muted"><?= count($items) ?> réservation<?= count($items) > 1 ? 's' : '' ?></p>
        </div>
        <a href="<?= url('/reservation/new') ?>" class="btn-neon">+ Nouvelle réservation</a>
    </div>

    <form method="GET" action="<?= url('/reservation') ?>" class="filtres">
        <input type="date" name="date" class="form-control" value="<?= e($date) ?>">
        <select name="statut" class="form-control"><?= options($statuts, $idStatut, 'Tous les statuts') ?></select>
        <button type="submit" class="btn-edit">Filtrer</button>
        <a href="<?= url('/reservation') ?>" class="link-muted">Réinitialiser</a>
    </form>

    <div class="card">
        <?php if (!$items): ?><p class="muted">Aucune réservation.</p><?php endif; ?>
        <?php if ($items): ?>
        <table class="crud-table">
            <thead><tr><th>Date</th><th>Heure</th><th>Adhérent</th><th>Activité</th><th>Salle</th><th>Statut</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($items as $r): ?>
                <?php
                    $s = $r->getIdStatut();
                    $classe = $s === Reservation::STATUT_ANNULEE ? 'badge-off' : ($s === Reservation::STATUT_RESERVEE ? 'badge-warn' : 'badge-ok');
                ?>
                <tr>
                    <td><?= e(dateFr($r->getDate())) ?></td>
                    <td><?= e($r->getHeure()) ?> <span class="muted">(<?= e($r->getDuree()) ?>)</span></td>
                    <td><?= e($r->getAdherent() ?: '—') ?></td>
                    <td><?= e($r->getActivite()) ?></td>
                    <td><?= e($r->getSalle() ?: '—') ?></td>
                    <td><span class="badge <?= $classe ?>"><?= e($r->getStatut()) ?></span></td>
                    <td>
                        <a class="btn-edit" href="<?= url('/reservation/edit') ?>?id=<?= $r->getId() ?>">Modifier</a>
                        <form method="POST" action="<?= url('/reservation/destroy') ?>" class="inline-form" onsubmit="return confirm('Supprimer cette réservation ?');">
                            <?= csrfField() ?>
                            <input type="hidden" name="_method" value="DELETE">
                            <input type="hidden" name="id" value="<?= $r->getId() ?>">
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
