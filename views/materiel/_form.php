<?php $editing = isset($item); ?>
<form method="POST" action="<?= url($editing ? '/materiel/update' : '/materiel/store') ?>" class="form">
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
            <label for="idCat">Catégorie *</label>
            <select id="idCat" name="idCat" class="form-control" required><?= options($categories, old('idCat', $editing ? $item->getIdCat() : '')) ?></select>
        </div>
        <div class="form-group">
            <label for="idMod">Modèle *</label>
            <select id="idMod" name="idMod" class="form-control" required><?= options($modeles, old('idMod', $editing ? $item->getIdMod() : '')) ?></select>
        </div>
        <div class="form-group">
            <label for="idMar">Marque *</label>
            <select id="idMar" name="idMar" class="form-control" required><?= options($marques, old('idMar', $editing ? $item->getIdMar() : '')) ?></select>
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label for="idSalle">Salle *</label>
            <select id="idSalle" name="idSalle" class="form-control" required><?= options($salles, old('idSalle', $editing ? $item->getIdSalle() : '')) ?></select>
        </div>
        <div class="form-group">
            <label for="idEtat">État *</label>
            <select id="idEtat" name="idEtat" class="form-control" required><?= options($etats, old('idEtat', $editing ? $item->getIdEtat() : '')) ?></select>
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label for="dateAchat">Date d'achat</label>
            <input type="date" id="dateAchat" name="dateAchat" class="form-control" value="<?= e(old('dateAchat', $editing ? $item->getDateAchat() : '')) ?>">
        </div>
        <div class="form-group">
            <label for="prixAchat">Prix d'achat (€)</label>
            <input type="text" id="prixAchat" name="prixAchat" class="form-control" inputmode="decimal" placeholder="ex : 2500,00" value="<?= e(old('prixAchat', $editing ? (string)$item->getPrixAchat() : '')) ?>">
        </div>
        <div class="form-group">
            <label for="dateMaintenance">Dernière maintenance</label>
            <input type="date" id="dateMaintenance" name="dateMaintenance" class="form-control" value="<?= e(old('dateMaintenance', $editing ? $item->getDateMaintenance() : '')) ?>">
        </div>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn-neon"><?= $editing ? 'Enregistrer' : 'Ajouter' ?></button>
        <a href="<?= url('/materiel') ?>" class="link-muted">Annuler</a>
    </div>
</form>
