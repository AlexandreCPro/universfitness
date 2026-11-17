<?php
/**
 * Formulaire adhérent, partagé entre la création (new.php) et la modification (edit.php).
 * $item : l'Adhérent à modifier, ou absent pour une création.
 */
$editing = isset($item);
$statuts = Adherent::getStatuts();
$types   = Adherent::getTypesAbo();

// statut par défaut à la création : "Actif" s'il existe
$statutDefaut = '';
foreach ($statuts as $s) {
    if (mb_strtolower($s['Libelle_StatutAdh'] ?? '') === 'actif') {
        $statutDefaut = (string)$s['Id_StatutAdh'];
    }
}

$v = [
    'nom'       => old('nom',       $editing ? $item->getNomPer() : ''),
    'prenom'    => old('prenom',    $editing ? $item->getPrenomPer() : ''),
    'email'     => old('email',     $editing ? $item->getEmailPer() : ''),
    'tel'       => old('tel',       $editing ? $item->getTelPer() : ''),
    'commune'   => old('commune',   $editing ? $item->getLibelleCommune() : ''),
    'codeInsee' => old('codeInsee', $editing ? $item->getCodeInsee() : ''),
    'dateIns'   => old('dateIns',   $editing ? $item->getDateInsAdhFr() : date('d-m-Y')),
    'dateFin'   => old('dateFin',   $editing ? $item->getDateFinAdhFr() : ''),
    'idStatut'  => old('idStatut',  $editing ? (string)$item->getIdStatutAdh() : $statutDefaut),
    'idTypeAbo' => old('idTypeAbo', $editing ? (string)($item->getIdTypeAbo() ?? '') : ''),
];
?>
<form method="POST" action="<?= url($editing ? '/adherent/update' : '/adherent/store') ?>" class="form" autocomplete="off">
    <?= csrfField() ?>
    <?php if ($editing): ?>
        <input type="hidden" name="_method" value="PATCH">
        <input type="hidden" name="id" value="<?= $item->getIdPer() ?>">
    <?php endif; ?>

    <div class="form-row">
        <div class="form-group">
            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom" value="<?= e($v['nom']) ?>" class="form-control" maxlength="50" required>
        </div>
        <div class="form-group">
            <label for="prenom">Prénom</label>
            <input type="text" id="prenom" name="prenom" value="<?= e($v['prenom']) ?>" class="form-control" maxlength="50" required>
        </div>
    </div>

    <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= e($v['email']) ?>" class="form-control" maxlength="50" placeholder="prenom.nom@exemple.fr">
    </div>

    <div class="form-group">
        <label for="tel">Téléphone</label>
        <input type="tel" id="tel" name="tel" value="<?= e($v['tel']) ?>" class="form-control" maxlength="15" placeholder="06 12 34 56 78">
    </div>

    <div class="form-group">
        <label for="commune">Commune</label>
        <div class="recherche-commune" data-url="<?= url('/commune/recherche') ?>">
            <input type="text" id="commune" name="commune" value="<?= e($v['commune']) ?>" class="form-control"
                   maxlength="100" autocomplete="off" placeholder="Tape au moins 3 lettres (ex. bri)"
                   role="combobox" aria-autocomplete="list" aria-expanded="false" aria-controls="resultats-commune">
            <div id="resultats-commune" class="resultats" role="listbox" hidden></div>
        </div>
        <input type="hidden" id="codeInsee" name="codeInsee" value="<?= e($v['codeInsee']) ?>">
        <small id="messageCommune" class="muted" aria-live="polite"></small>
    </div>

    <div class="form-group">
        <label for="mdp">Mot de passe</label>
        <input type="password" id="mdp" name="mdp" class="form-control" minlength="6" autocomplete="new-password"
               <?= $editing ? 'placeholder="Laisser vide pour ne pas le changer"' : 'required placeholder="6 caractères minimum"' ?>>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label for="dateIns">Inscription</label>
            <input type="text" id="dateIns" name="dateIns" value="<?= e($v['dateIns']) ?>" class="form-control datepicker" autocomplete="off" placeholder="JJ-MM-AAAA" required>
        </div>
        <div class="form-group">
            <label for="dateFin">Fin d'abonnement</label>
            <input type="text" id="dateFin" name="dateFin" value="<?= e($v['dateFin']) ?>" class="form-control datepicker" autocomplete="off" placeholder="JJ-MM-AAAA">
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label for="idStatut">Statut</label>
            <select id="idStatut" name="idStatut" class="form-control" required>
                <option value="">-- Choisir --</option>
                <?php foreach ($statuts as $s): ?>
                    <option value="<?= (int)$s['Id_StatutAdh'] ?>" <?= (string)$s['Id_StatutAdh'] === $v['idStatut'] ? 'selected' : '' ?>><?= e($s['Libelle_StatutAdh'] ?? '') ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="idTypeAbo">Abonnement</label>
            <select id="idTypeAbo" name="idTypeAbo" class="form-control">
                <option value="">-- Aucun --</option>
                <?php foreach ($types as $t): ?>
                    <option value="<?= (int)$t['Id_TypeAbo'] ?>" <?= (string)$t['Id_TypeAbo'] === $v['idTypeAbo'] ? 'selected' : '' ?>><?= e($t['Libelle_TypeAbo'] ?? '') ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn-neon"><?= $editing ? 'Enregistrer' : 'Ajouter l\'adhérent' ?></button>
        <a href="<?= url('/adherent') ?>" class="link-muted">Annuler</a>
    </div>
</form>
