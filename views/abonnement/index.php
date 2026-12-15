<div class="container container-wide">
    <div class="page-head">
        <div>
            <h2>Abonnements</h2>
            <p class="muted"><?= count($items) ?> formule<?= count($items) > 1 ? 's' : '' ?> · affichées sur la page d'accueil</p>
        </div>
        <a href="<?= url('/abonnement/new') ?>" class="btn-neon">+ Nouvelle formule</a>
    </div>

    <div class="card">
        <?php if (!$items): ?><p class="muted">Aucune formule pour l'instant.</p><?php endif; ?>
        <?php if ($items): ?>
        <table class="crud-table">
            <thead><tr><th>Formule</th><th>Prix / mois</th><th>Cours par mois</th><th>Avantages</th><th>Adhérents actifs</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($items as $f): ?>
                <tr>
                    <td><?= e($f->getLibelle()) ?></td>
                    <td><?= e($f->getPrixAffiche()) ?></td>
                    <td><?= $f->getCoursParMois() === null ? 'Illimité' : $f->getCoursParMois() ?></td>
                    <td><?= count($f->getOffres()) ?></td>
                    <td><?= $f->getNbAdherents() ?></td>
                    <td>
                        <a class="btn-edit" href="<?= url('/abonnement/edit') ?>?id=<?= $f->getId() ?>">Modifier</a>
                        <form method="POST" action="<?= url('/abonnement/destroy') ?>" class="inline-form" onsubmit="return confirm('Supprimer cette formule ?');">
                            <?= csrfField() ?>
                            <input type="hidden" name="_method" value="DELETE">
                            <input type="hidden" name="id" value="<?= $f->getId() ?>">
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
