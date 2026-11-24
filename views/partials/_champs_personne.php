<?php // Champs communs Employé / Administrateur. Variables attendues : $editing, $item (si modification) ?>
<div class="form-row">
    <div class="form-group">
        <label for="prenom">Prénom *</label>
        <input type="text" id="prenom" name="prenom" class="form-control" maxlength="50" required value="<?= e(old('prenom', $editing ? $item->getPrenomPer() : '')) ?>">
    </div>
    <div class="form-group">
        <label for="nom">Nom *</label>
        <input type="text" id="nom" name="nom" class="form-control" maxlength="50" required value="<?= e(old('nom', $editing ? $item->getNomPer() : '')) ?>">
    </div>
</div>
<div class="form-row">
    <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" class="form-control" maxlength="50" value="<?= e(old('email', $editing ? $item->getEmailPer() : '')) ?>">
    </div>
    <div class="form-group">
        <label for="tel">Téléphone</label>
        <input type="text" id="tel" name="tel" class="form-control" maxlength="15" value="<?= e(old('tel', $editing ? $item->getTelPer() : '')) ?>">
    </div>
</div>
<?php if ($editing): ?>
    <p class="muted">Identifiant de connexion : <strong><?= e($item->getLoginPer()) ?></strong></p>
<?php endif; ?>
<div class="form-group">
    <label for="mdp"><?= $editing ? 'Nouveau mot de passe (laisser vide pour ne pas changer)' : 'Mot de passe *' ?></label>
    <input type="password" id="mdp" name="mdp" class="form-control" autocomplete="new-password" <?= $editing ? '' : 'required' ?>>
</div>
<div class="form-group">
    <label for="idRoleStaff">Rôle *</label>
    <select id="idRoleStaff" name="idRoleStaff" class="form-control" required>
        <option value="">-- Choisir --</option>
        <?php $roleCourant = (string)old('idRoleStaff', $editing ? (string)$item->getIdRoleStaff() : ''); ?>
        <?php foreach ($roles as $r): ?>
            <option value="<?= (int)$r['Id_RoleStaff'] ?>" <?= $roleCourant === (string)$r['Id_RoleStaff'] ? 'selected' : '' ?>><?= e($r['Libelle_Staff']) ?></option>
        <?php endforeach; ?>
    </select>
</div>
