<div class="container container-narrow">
    <p><a href="<?= url('/abonnement') ?>" class="link-muted">&larr; Retour aux formules</a></p>
    <div class="card"><h3 class="card-title">Modifier la formule</h3><?php include VIEWS . 'abonnement/_form.php'; ?></div>

    <!-- Collection : les avantages (offres) de cette formule -->
    <div class="card">
        <h3 class="card-title">Avantages inclus</h3>
        <?php if (!$item->getOffres()): ?><p class="muted">Aucun avantage pour l'instant.</p><?php endif; ?>
        <?php if ($item->getOffres()): ?>
        <table class="crud-table">
            <tbody>
            <?php foreach ($item->getOffres() as $offre): ?>
                <tr>
                    <td>✓ <?= e($offre->getLibelle()) ?></td>
                    <td>
                        <form method="POST" action="<?= url('/offre/destroy') ?>" class="inline-form" onsubmit="return confirm('Supprimer cet avantage ?');">
                            <?= csrfField() ?>
                            <input type="hidden" name="_method" value="DELETE">
                            <input type="hidden" name="id" value="<?= $offre->getId() ?>">
                            <button type="submit" class="btn-delete">Supprimer</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>

        <form method="POST" action="<?= url('/offre/store') ?>" class="form" style="margin-top:16px">
            <?= csrfField() ?>
            <input type="hidden" name="idTypeAbo" value="<?= $item->getId() ?>">
            <div class="form-row">
                <div class="form-group">
                    <label for="avantage">Nouvel avantage</label>
                    <input type="text" id="avantage" name="libelle" class="form-control" maxlength="50" required placeholder="ex. Accès 7j/7">
                </div>
            </div>
            <div class="form-actions"><button type="submit" class="btn-neon">Ajouter l'avantage</button></div>
        </form>
    </div>
</div>
