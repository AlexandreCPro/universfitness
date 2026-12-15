<?php
$editing = isset($item);

// Listes au format [id, libelle] pour options()
$lAct = array_map(fn($a) => ['id' => $a->getId(), 'libelle' => $a->getNom() . ' (' . $a->getCapacite() . ' pl.)'], $activites);
$lSal = array_map(fn($s) => ['id' => $s->getId(), 'libelle' => $s->getNom() . ' (' . $s->getCapacite() . ' pl.)' . ($s->getIdEtat() === Reservation::SALLE_OUVERTE ? '' : ' - fermée')], $salles);

// Valeurs de départ : saisie précédente, sinon la réservation, sinon les paramètres de l'URL (lien depuis le planning)
$val = fn(string $champ, string $getter, string $defaut = '') => old($champ, $editing ? (string)$item->$getter() : ($_GET[$champ] ?? $defaut));
?>
<form method="POST" action="<?= url($editing ? '/reservation/update' : '/reservation/store') ?>" class="form" data-defauts="<?= defautsActivites($activites) ?>">
    <?= csrfField() ?>
    <?php if ($editing): ?>
        <input type="hidden" name="_method" value="PATCH">
        <input type="hidden" name="id" value="<?= $item->getId() ?>">
    <?php endif; ?>

    <div class="form-row">
        <div class="form-group">
            <label for="idAdh">Adhérent *</label>
            <?= champAutocomplete('adherent', 'idAdh', url('/adherent/recherche'), old('adherent', $editing ? $item->getAdherent() : ($_GET['adherent'] ?? '')), $val('idAdh', 'getIdAdh'), 2, 'Nom, prénom ou identifiant', true) ?>
        </div>
        <div class="form-group">
            <label for="idAct">Activité *</label>
            <select id="idAct" name="idAct" class="form-control" required><?= options($lAct, $val('idAct', 'getIdAct')) ?></select>
        </div>
        <div class="form-group">
            <label for="idSalle">Salle *</label>
            <select id="idSalle" name="idSalle" class="form-control" required><?= options($lSal, $val('idSalle', 'getIdSalle')) ?></select>
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label for="date">Date *</label>
            <input type="date" id="date" name="date" class="form-control" required value="<?= e($val('date', 'getDate')) ?>">
        </div>
        <div class="form-group">
            <label for="heure">Heure *</label>
            <input type="time" id="heure" name="heure" class="form-control" required value="<?= e($val('heure', 'getHeure')) ?>">
        </div>
        <div class="form-group">
            <label for="duree">Durée *</label>
            <select id="duree" name="duree" class="form-control" required>
                <?php $dureeCourante = $val('duree', 'getDuree', '1 h'); ?>
                <?php foreach ($durees as $d): ?>
                    <option value="<?= e($d) ?>" <?= $dureeCourante === $d ? 'selected' : '' ?>><?= e($d) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <?php if ($editing): ?>
    <div class="form-group">
        <label for="idStatut">Statut *</label>
        <select id="idStatut" name="idStatut" class="form-control" required><?= options($statuts, old('idStatut', (string)$item->getIdStatut())) ?></select>
    </div>
    <?php endif; ?>

    <div class="form-actions">
        <button type="submit" class="btn-neon"><?= $editing ? 'Enregistrer' : 'Réserver' ?></button>
        <a href="<?= url('/reservation') ?>" class="link-muted">Annuler</a>
    </div>
</form>
