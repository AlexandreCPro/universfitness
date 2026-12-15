<?php $editing = isset($item); ?>
<form method="POST" action="<?= url($editing ? '/maintenance/update' : '/maintenance/store') ?>" class="form">
    <?= csrfField() ?>
    <?php if ($editing): ?>
        <input type="hidden" name="_method" value="PATCH">
        <input type="hidden" name="id" value="<?= $item->getId() ?>">
        <p class="muted">Équipement : <strong><?= e($item->getMateriel()) ?></strong> — demandée le <?= e(dateFr($item->getDateDemande())) ?></p>
    <?php else: ?>
        <div class="form-group">
            <label for="materiel">Équipement en panne *</label>
            <?= champAutocomplete('materiel', 'idMat', url('/materiel/recherche'), old('materiel', $mat ? $mat->getNom() : ''), (string)old('idMat', $mat ? (string)$mat->getId() : ''), 2, 'Nom de l\'équipement (2 lettres minimum)', true) ?>
        </div>
    <?php endif; ?>

    <div class="form-group">
        <label for="probleme">Problème constaté *</label>
        <input type="text" id="probleme" name="probleme" class="form-control" maxlength="255" required
               value="<?= e(old('probleme', $editing ? $item->getProbleme() : '')) ?>" placeholder="Ex. courroie usée, bruit anormal...">
    </div>

    <div class="form-row">
        <div class="form-group">
            <label for="idPriorite">Priorité *</label>
            <select id="idPriorite" name="idPriorite" class="form-control" required><?= options($priorites, old('idPriorite', $editing ? $item->getIdPriorite() : 2)) ?></select>
        </div>
        <?php if ($editing): ?>
        <div class="form-group">
            <label for="idStatut">Statut *</label>
            <select id="idStatut" name="idStatut" class="form-control" required><?= options($statuts, old('idStatut', $item->getIdStatut())) ?></select>
        </div>
        <div class="form-group" id="bloc-etat-apres" hidden>
            <label for="etatApres">État du matériel après l'intervention *</label>
            <select id="etatApres" name="etatApres" class="form-control">
                <option value="<?= Maintenance::ETAT_DISPONIBLE ?>">Remis en service (Disponible)</option>
                <option value="<?= Maintenance::ETAT_HORS_SERVICE ?>">Irréparable (Hors service)</option>
            </select>
        </div>
        <?php endif; ?>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn-neon"><?= $editing ? 'Enregistrer' : 'Déclarer la panne' ?></button>
        <a href="<?= url('/maintenance') ?>" class="link-muted">Annuler</a>
    </div>
</form>
<?php if ($editing): ?>
<script>
// Le choix de l'état final n'apparaît que si on termine l'intervention (statut n°<?= Maintenance::STATUT_TERMINEE ?>)
(function () {
    const statut = document.getElementById('idStatut'), bloc = document.getElementById('bloc-etat-apres');
    function maj() { bloc.hidden = statut.value !== '<?= Maintenance::STATUT_TERMINEE ?>'; }
    statut.addEventListener('change', maj); maj();
})();
</script>
<?php endif; ?>
