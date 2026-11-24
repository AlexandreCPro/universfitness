<?php $editing = isset($item); ?>
<form method="POST" action="<?= url($editing ? '/activite/update' : '/activite/store') ?>" class="form">
    <?= csrfField() ?>
    <?php if ($editing): ?>
        <input type="hidden" name="_method" value="PATCH">
        <input type="hidden" name="id" value="<?= $item->getId() ?>">
    <?php endif; ?>

    <div class="form-row">
        <div class="form-group">
            <label for="nom">Nom *</label>
            <input type="text" id="nom" name="nom" class="form-control" maxlength="50" required
                   value="<?= e(old('nom', $editing ? $item->getNom() : '')) ?>">
        </div>
        <div class="form-group">
            <label for="capacite">Capacité (personnes) *</label>
            <input type="number" id="capacite" name="capacite" class="form-control" min="1" max="500" required
                   value="<?= e(old('capacite', $editing ? (string)$item->getCapacite() : '')) ?>">
        </div>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn-neon"><?= $editing ? 'Enregistrer' : 'Ajouter' ?></button>
        <a href="<?= url('/activite') ?>" class="link-muted">Annuler</a>
    </div>
</form>
