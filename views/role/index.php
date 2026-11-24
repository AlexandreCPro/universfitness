<div class="container container-wide">
    <div class="page-head">
        <div>
            <h2>Utilisateurs &amp; rôles</h2>
            <p class="muted"><?= count($items) ?> rôle<?= count($items) > 1 ? 's' : '' ?></p>
        </div>
        <a href="<?= url('/role/new') ?>" class="btn-neon">+ Nouveau rôle</a>
    </div>
    <?php include VIEWS . 'partials/_onglets_staff.php'; ?>

    <div class="card">
        <table class="crud-table">
            <thead><tr><th>Rôle</th><th>Activité encadrée</th><th>Personnes</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($items as $r): ?>
                <tr>
                    <td><?= e($r->getLibelle()) ?></td>
                    <td><?= e($r->getNomActivite() ?: '—') ?></td>
                    <td><?= $r->getNbPersonnes() ?></td>
                    <td>
                        <a class="btn-edit" href="<?= url('/role/edit') ?>?id=<?= $r->getId() ?>">Modifier</a>
                        <form method="POST" action="<?= url('/role/destroy') ?>" class="inline-form" onsubmit="return confirm('Supprimer ce rôle ?');">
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
    </div>
</div>
