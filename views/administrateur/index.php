<div class="container container-wide">
    <div class="page-head">
        <div>
            <h2>Utilisateurs &amp; rôles</h2>
            <p class="muted"><?= count($items) ?> administrateur<?= count($items) > 1 ? 's' : '' ?></p>
        </div>
        <a href="<?= url('/administrateur/new') ?>" class="btn-neon">+ Nouvel administrateur</a>
    </div>
    <?php include VIEWS . 'partials/_onglets_staff.php'; ?>

    <div class="card">
        <?php if (!$items): ?><p class="muted">Aucun administrateur.</p><?php endif; ?>
        <?php if ($items): ?>
        <table class="crud-table">
            <thead><tr><th>Nom</th><th>Identifiant</th><th>Email</th><th>Rôle</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($items as $p): ?>
                <tr>
                    <td><?= e($p->getNomComplet()) ?></td>
                    <td><?= e($p->getLoginPer()) ?></td>
                    <td><?= e($p->getEmailPer() ?: '—') ?></td>
                    <td><?= e($libellesRoles[$p->getIdRoleStaff()] ?? '—') ?></td>
                    <td>
                        <a class="btn-edit" href="<?= url('/administrateur/edit') ?>?id=<?= $p->getIdPer() ?>">Modifier</a>
                        <form method="POST" action="<?= url('/administrateur/destroy') ?>" class="inline-form" onsubmit="return confirm('Supprimer ce compte ?');">
                            <?= csrfField() ?>
                            <input type="hidden" name="_method" value="DELETE">
                            <input type="hidden" name="id" value="<?= $p->getIdPer() ?>">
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
