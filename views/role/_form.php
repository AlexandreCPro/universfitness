<?php $editing = isset($item); ?>
<form method="POST" action="<?= url($editing ? '/role/update' : '/role/store') ?>" class="form">
    <?= csrfField() ?>
    <?php if ($editing): ?>
        <input type="hidden" name="_method" value="PATCH">
        <input type="hidden" name="id" value="<?= $item->getId() ?>">
    <?php endif; ?>

    <div class="form-row">
        <div class="form-group">
            <label for="libelle">Nom du rôle *</label>
            <input type="text" id="libelle" name="libelle" class="form-control" maxlength="50" required value="<?= e(old('libelle', $editing ? $item->getLibelle() : '')) ?>">
        </div>
        <div class="form-group">
            <label for="idAct">Activité encadrée (facultatif)</label>
            <select id="idAct" name="idAct" class="form-control">
                <option value="">Aucune</option>
                <?php $actCourante = (string)old('idAct', $editing ? (string)$item->getIdAct() : ''); ?>
                <?php foreach ($activites as $a): ?>
                    <option value="<?= $a->getId() ?>" <?= $actCourante === (string)$a->getId() ? 'selected' : '' ?>><?= e($a->getNom()) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn-neon"><?= $editing ? 'Enregistrer' : 'Ajouter' ?></button>
        <a href="<?= url('/role') ?>" class="link-muted">Annuler</a>
    </div>
</form>
