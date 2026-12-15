<div class="container container-wide">
    <div class="page-head">
        <div>
            <h2><?= e($titre) ?></h2>
            <p class="muted"><?= count($items) ?> élément<?= count($items) > 1 ? 's' : '' ?> — listes utilisées dans les formulaires du matériel.</p>
        </div>
    </div>
    <?php include VIEWS . 'partials/_onglets_materiel.php'; ?>

    <div class="layout-2col">
        <div class="card card-sticky">
            <h3 class="card-title">Ajouter</h3>
            <form method="POST" action="<?= url($url . '/store') ?>" class="form">
                <?= csrfField() ?>
                <div class="form-group">
                    <label for="libelle"><?= e($nom) ?> *</label>
                    <input type="text" id="libelle" name="libelle" class="form-control" maxlength="50" required value="<?= e(old('libelle')) ?>">
                </div>
                <button type="submit" class="btn-neon">Ajouter</button>
            </form>
        </div>

        <div class="card">
            <?php if (!$items): ?><p class="muted">Aucun élément pour l'instant.</p><?php endif; ?>
            <?php if ($items): ?>
            <div class="table-defile">
            <table class="crud-table mini">
                <thead><tr><th><?= e($nom) ?></th><th>Équipements</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($items as $i): ?>
                    <tr>
                        <td><?= e($i->getLibelle()) ?></td>
                        <td><?= $i->getNbMateriel() ?></td>
                        <td>
                            <?php if ($i->estProtege()): ?>
                                <span class="badge badge-neutral">Utilisé par le programme</span>
                            <?php else: ?>
                                <a class="btn-edit" href="<?= url($url . '/edit') ?>?id=<?= $i->getId() ?>">Modifier</a>
                                <form method="POST" action="<?= url($url . '/destroy') ?>" class="inline-form" onsubmit="return confirm('Supprimer cet élément ?');">
                                    <?= csrfField() ?>
                                    <input type="hidden" name="_method" value="DELETE">
                                    <input type="hidden" name="id" value="<?= $i->getId() ?>">
                                    <button type="submit" class="btn-delete">Supprimer</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
            <?php endif; ?>
        </div>
    </div>
</div>
