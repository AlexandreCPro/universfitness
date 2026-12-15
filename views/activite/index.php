<div class="container container-wide">
    <div class="page-head">
        <div>
            <h2>Activités</h2>
            <p class="muted"><?= count($items) ?> activité<?= count($items) > 1 ? 's' : '' ?></p>
        </div>
        <a href="<?= url('/activite/new') ?>" class="btn-neon">+ Nouvelle activité</a>
    </div>

    <div class="card">
        <?php if (!$items): ?><p class="muted">Aucune activité pour l'instant.</p><?php endif; ?>
        <?php if ($items): ?>
        <table class="crud-table">
            <thead><tr><th>Nom</th><th>Capacité</th><th>Durée</th><th>Salle</th><th>Coach</th><th>Réservations</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($items as $a): ?>
                <tr>
                    <td><?= e($a->getNom()) ?></td>
                    <td><?= $a->getCapacite() ?> pers.</td>
                    <td><?= e($a->getDureeAffichee()) ?></td>
                    <td><?= e($a->getNomSalle() ?: '—') ?></td>
                    <td><?= e(implode(', ', $a->getCoachs()) ?: '—') ?></td>
                    <td><?= $a->getNbReservations() ?></td>
                    <td>
                        <a class="btn-edit" href="<?= url('/activite/edit') ?>?id=<?= $a->getId() ?>">Modifier</a>
                        <form method="POST" action="<?= url('/activite/destroy') ?>" class="inline-form" onsubmit="return confirm('Supprimer cette activité ?');">
                            <?= csrfField() ?>
                            <input type="hidden" name="_method" value="DELETE">
                            <input type="hidden" name="id" value="<?= $a->getId() ?>">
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
