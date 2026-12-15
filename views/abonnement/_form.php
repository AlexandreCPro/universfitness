<?php $editing = isset($item); ?>
<form method="POST" action="<?= url($editing ? '/abonnement/update' : '/abonnement/store') ?>" class="form">
    <?= csrfField() ?>
    <?php if ($editing): ?>
        <input type="hidden" name="_method" value="PATCH">
        <input type="hidden" name="id" value="<?= $item->getId() ?>">
    <?php endif; ?>

    <div class="form-row">
        <div class="form-group">
            <label for="libelle">Nom de la formule *</label>
            <input type="text" id="libelle" name="libelle" class="form-control" maxlength="50" required
                   value="<?= e(old('libelle', $editing ? $item->getLibelle() : '')) ?>">
        </div>
        <div class="form-group">
            <label for="prix">Prix par mois (€) *</label>
            <input type="number" id="prix" name="prix" class="form-control" min="0.01" max="999" step="0.01" required
                   value="<?= e(old('prix', $editing ? (string)$item->getPrix() : '')) ?>">
        </div>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn-neon"><?= $editing ? 'Enregistrer' : 'Créer la formule' ?></button>
        <a href="<?= url('/abonnement') ?>" class="link-muted">Annuler</a>
    </div>
</form>
