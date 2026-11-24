<?php $editing = isset($item); ?>
<form method="POST" action="<?= url($editing ? '/employe/update' : '/employe/store') ?>" class="form">
    <?= csrfField() ?>
    <?php if ($editing): ?>
        <input type="hidden" name="_method" value="PATCH">
        <input type="hidden" name="id" value="<?= $item->getIdPer() ?>">
    <?php endif; ?>

    <?php include VIEWS . 'partials/_champs_personne.php'; ?>

    <div class="form-actions">
        <button type="submit" class="btn-neon"><?= $editing ? 'Enregistrer' : 'Ajouter' ?></button>
        <a href="<?= url('/employe') ?>" class="link-muted">Annuler</a>
    </div>
</form>
