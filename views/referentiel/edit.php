<div class="container container-narrow">
    <p><a href="<?= url($url) ?>" class="link-muted">&larr; Retour à la liste</a></p>
    <div class="card">
        <h3 class="card-title">Modifier : <?= e($item->getLibelle()) ?></h3>
        <form method="POST" action="<?= url($url . '/update') ?>" class="form">
            <?= csrfField() ?>
            <input type="hidden" name="_method" value="PATCH">
            <input type="hidden" name="id" value="<?= $item->getId() ?>">
            <div class="form-group">
                <label for="libelle"><?= e($nom) ?> *</label>
                <input type="text" id="libelle" name="libelle" class="form-control" maxlength="50" required value="<?= e(old('libelle', $item->getLibelle())) ?>">
            </div>
            <div class="form-actions">
                <button type="submit" class="btn-neon">Enregistrer</button>
                <a href="<?= url($url) ?>" class="link-muted">Annuler</a>
            </div>
        </form>
    </div>
</div>
