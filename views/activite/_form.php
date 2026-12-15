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

    <div class="form-row">
        <div class="form-group">
            <label for="duree">Durée</label>
            <select id="duree" name="duree" class="form-control">
                <?php $dureeCourante = old('duree', $editing ? (string)$item->getDuree() : ''); ?>
                <option value="">Libre (choisie à chaque réservation)</option>
                <?php foreach (Reservation::DUREES as $d): ?>
                    <option value="<?= e($d) ?>" <?= $dureeCourante === $d ? 'selected' : '' ?>><?= e($d) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="idSalle">Salle</label>
            <select id="idSalle" name="idSalle" class="form-control"><?= options($salles, old('idSalle', $editing ? (string)$item->getIdSalle() : ''), 'Aucune salle imposée') ?></select>
        </div>
    </div>

    <?php if ($editing): ?>
        <?php $coachs = $item->getCoachs(); ?>
        <p class="muted">Coach<?= count($coachs) > 1 ? 's' : '' ?> : <?= $coachs ? e(implode(', ', $coachs)) : 'aucun' ?>.
            Pour en ajouter un : page <?= (utilisateur()['role'] ?? '') === 'admin' ? '<a href="' . url('/role') . '">Rôles</a>' : 'Rôles' ?> (un rôle « coach » lié à cette activité), puis choisir ce rôle pour l'employé.</p>
    <?php endif; ?>

    <div class="form-actions">
        <button type="submit" class="btn-neon"><?= $editing ? 'Enregistrer' : 'Ajouter' ?></button>
        <a href="<?= url('/activite') ?>" class="link-muted">Annuler</a>
    </div>
</form>
