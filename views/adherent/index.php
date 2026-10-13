<div class="container">

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; padding-bottom: 20px; border-bottom: 1px solid #222;">
        <div>
            <h2 style="margin: 0;">Adhérents</h2>
            <p style="color: var(--text-gray); margin: 5px 0 0 0;">Univers Fitness — <?= date('d/m/Y') ?></p>
        </div>
        <div style="background: var(--card-bg); padding: 15px 25px; border-radius: 4px; text-align: center;">
            <div style="color: var(--neon-green); font-size: 1.8rem; font-weight: bold;"><?= count($items) ?></div>
            <div style="color: var(--text-gray); font-size: 0.8rem;">Adhérents</div>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 30px;">

        <div style="background: var(--card-bg); padding: 25px; border-radius: 4px; border: 1px solid #222;">
            <h4 style="margin-top: 0; color: var(--neon-green);">+ Nouvel Adhérent</h4>
            <form method="POST" action="<?= url('/adherent/store') ?>">
                <div class="form-group">
                    <label>Numéro Adhérent</label>
                    <input type="number" name="num" class="form-control" placeholder="ex: 12345" required>
                </div>
                <div class="form-group">
                    <label>ID Statut</label>
                    <input type="number" name="idStatut" class="form-control" placeholder="ex: 1" required>
                </div>
                <button type="submit" class="btn-neon" style="width: 100%;">Ajouter</button>
            </form>
        </div>

        <div>
            <table class="crud-table" style="margin-top: 0;">
                <thead>
                    <tr><th>ID</th><th>Numéro</th><th>Statut</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <?php if (!empty($items)): ?>
                        <?php foreach ($items as $item): ?>
                        <tr>
                            <td>#<?= $item->getIdPer() ?></td>
                            <td style="font-weight: bold;"><?= $item->getNumAdh() ?></td>
                            <td><?= $item->getIdStatutAdh() ?></td>
                            <td>
                                <a href="<?= url('/adherent/show?id=' . $item->getIdPer()) ?>" class="btn-show">Voir</a>
                                <a href="<?= url('/adherent/edit?id=' . $item->getIdPer()) ?>" class="btn-edit">Modifier</a>
                                <form method="POST" action="<?= url('/adherent/destroy') ?>" class="inline-form" onsubmit="return confirm('Supprimer ?')">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <input type="hidden" name="id" value="<?= $item->getIdPer() ?>">
                                    <button type="submit" class="btn-delete">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="4" style="text-align:center;color:var(--text-gray);padding:30px;">Aucun adhérent.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
