<div class="container container-wide">
    <div class="page-head">
        <div>
            <h2>Salles</h2>
            <p class="muted"><?= count($items) ?> salle<?= count($items) > 1 ? 's' : '' ?></p>
        </div>
        <a href="<?= url('/salle/new') ?>" class="btn-neon">+ Nouvelle salle</a>
    </div>

    <div class="card">
        <?php if (!$items): ?><p class="muted">Aucune salle pour l'instant.</p><?php endif; ?>
        <?php if ($items): ?>
        <table class="crud-table">
            <thead><tr><th>Nom</th><th>Capacité</th><th>Superficie</th><th>Localisation</th><th>État</th><th>Matériel</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($items as $s): ?>
                <tr>
                    <td><a class="name-link" href="<?= url('/salle/show') ?>?id=<?= $s->getId() ?>"><?= e($s->getNom()) ?></a></td>
                    <td><?= $s->getCapacite() ?> pers.</td>
                    <td><?= e($s->getSuperficie() ?: '—') ?></td>
                    <td><?= e($s->getLocalisation() ?: '—') ?></td>
                    <td><span class="badge <?= $s->getIdEtat() === 1 ? 'badge-ok' : 'badge-off' ?>"><?= e($s->getLibelleEtat()) ?></span></td>
                    <td><?= $s->getNbMateriel() ?></td>
                    <td>
                        <a class="btn-edit" href="<?= url('/salle/edit') ?>?id=<?= $s->getId() ?>">Modifier</a>
                        <form method="POST" action="<?= url('/salle/destroy') ?>" class="inline-form" onsubmit="return confirm('Supprimer cette salle ?');">
                            <?= csrfField() ?>
                            <input type="hidden" name="_method" value="DELETE">
                            <input type="hidden" name="id" value="<?= $s->getId() ?>">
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
