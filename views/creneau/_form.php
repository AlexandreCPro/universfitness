<?php
// Listes au format [id, libelle] pour options()
$lAct = array_map(fn($a) => ['id' => $a->getId(), 'libelle' => $a->getNom() . ' (' . $a->getCapacite() . ' pl.)'], $activites);
$lSal = array_map(fn($s) => ['id' => $s->getId(), 'libelle' => $s->getNom() . ' (' . $s->getCapacite() . ' pl.)' . ($s->getIdEtat() === Reservation::SALLE_OUVERTE ? '' : ' - fermée')], $salles);
?>
<form method="POST" action="<?= url('/creneau/store') ?>" class="form" data-defauts="<?= defautsActivites($activites) ?>">
    <?= csrfField() ?>
    <p class="muted">Un créneau est un cours ouvert à la réservation. Personne n'y est inscrit au départ : les adhérents le rejoignent ensuite depuis leur espace.</p>

    <div class="form-row">
        <div class="form-group">
            <label for="idAct">Activité *</label>
            <select id="idAct" name="idAct" class="form-control" required><?= options($lAct, old('idAct', $_GET['idAct'] ?? '')) ?></select>
        </div>
        <div class="form-group">
            <label for="idSalle">Salle *</label>
            <select id="idSalle" name="idSalle" class="form-control" required><?= options($lSal, old('idSalle', $_GET['idSalle'] ?? '')) ?></select>
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label for="date">Date *</label>
            <input type="date" id="date" name="date" class="form-control" required min="<?= e(date('Y-m-d')) ?>" value="<?= e(old('date', $_GET['date'] ?? '')) ?>">
        </div>
        <div class="form-group">
            <label for="heure">Heure *</label>
            <input type="time" id="heure" name="heure" class="form-control" required value="<?= e(old('heure', $_GET['heure'] ?? '')) ?>">
        </div>
        <div class="form-group">
            <label for="duree">Durée *</label>
            <select id="duree" name="duree" class="form-control" required>
                <?php $dureeCourante = old('duree', $_GET['duree'] ?? '1 h'); ?>
                <?php foreach (Reservation::DUREES as $d): ?>
                    <option value="<?= e($d) ?>" <?= $dureeCourante === $d ? 'selected' : '' ?>><?= e($d) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn-neon">Créer le créneau</button>
        <a href="<?= url('/creneau') ?>" class="link-muted">Annuler</a>
    </div>
</form>
