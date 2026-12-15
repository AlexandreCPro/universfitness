<?php $editing = isset($item); ?>
<form method="POST" action="<?= url($editing ? '/salle/update' : '/salle/store') ?>" class="form">
    <?= csrfField() ?>
    <?php if ($editing): ?>
        <input type="hidden" name="_method" value="PATCH">
        <input type="hidden" name="id" value="<?= $item->getId() ?>">
    <?php endif; ?>

    <div class="form-group">
        <label for="nom">Nom *</label>
        <input type="text" id="nom" name="nom" class="form-control" maxlength="50" required
               value="<?= e(old('nom', $editing ? $item->getNom() : '')) ?>">
    </div>

    <div class="form-row">
        <div class="form-group">
            <label for="capacite">Capacité (personnes) *</label>
            <input type="number" id="capacite" name="capacite" class="form-control" min="1" max="1000" required
                   value="<?= e(old('capacite', $editing ? (string)$item->getCapacite() : '')) ?>">
        </div>
        <div class="form-group">
            <label for="superficie">Superficie</label>
            <input type="text" id="superficie" name="superficie" class="form-control" maxlength="50" placeholder="ex : 120 m²"
                   value="<?= e(old('superficie', $editing ? $item->getSuperficie() : '')) ?>">
        </div>
    </div>

    <div class="form-group">
        <label for="localisation">Localisation</label>
        <input type="text" id="localisation" name="localisation" class="form-control" maxlength="100" placeholder="ex : Rez-de-chaussée, aile nord"
               value="<?= e(old('localisation', $editing ? $item->getLocalisation() : '')) ?>">
    </div>

    <div class="form-group">
        <label for="idEtat">État *</label>
        <select id="idEtat" name="idEtat" class="form-control" required>
            <option value="">-- Choisir --</option>
            <?php $courant = (string)old('idEtat', $editing ? (string)$item->getIdEtat() : ''); ?>
            <?php foreach ($etats as $et): ?>
                <option value="<?= (int)$et['Id_EtatSalle'] ?>" <?= $courant === (string)$et['Id_EtatSalle'] ? 'selected' : '' ?>><?= e($et['Libelle_EtatSalle']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn-neon"><?= $editing ? 'Enregistrer' : 'Ajouter' ?></button>
        <a href="<?= url('/salle') ?>" class="link-muted">Annuler</a>
    </div>
</form>
