<?php
$v = [
    'nom'       => old('nom',       $adh->getNomPer()),
    'prenom'    => old('prenom',    $adh->getPrenomPer()),
    'email'     => old('email',     $adh->getEmailPer()),
    'tel'       => old('tel',       $adh->getTelPer()),
    'login'     => old('login',     $adh->getLoginPer()),
    'commune'   => old('commune',   $adh->getLibelleCommune()),
    'codeInsee' => old('codeInsee', $adh->getCodeInsee()),
];
?>
<div class="container container-narrow esp">

    <div class="page-head">
        <div>
            <h2>Mon profil</h2>
            <p class="muted">Modifie tes informations personnelles et ton mot de passe.</p>
        </div>
    </div>

    <div class="card">
        <h3 class="card-title">Mes informations</h3>
        <form method="POST" action="<?= url('/espace/profil') ?>" class="form" autocomplete="off">
            <?= csrfField() ?>
            <input type="hidden" name="_method" value="PATCH">

            <div class="form-row">
                <div class="form-group">
                    <label for="prenom">Prénom</label>
                    <input type="text" id="prenom" name="prenom" value="<?= e($v['prenom']) ?>" class="form-control" maxlength="50" required>
                </div>
                <div class="form-group">
                    <label for="nom">Nom</label>
                    <input type="text" id="nom" name="nom" value="<?= e($v['nom']) ?>" class="form-control" maxlength="50" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?= e($v['email']) ?>" class="form-control" maxlength="50" placeholder="prenom.nom@exemple.fr">
                </div>
                <div class="form-group">
                    <label for="tel">Téléphone</label>
                    <input type="tel" id="tel" name="tel" value="<?= e($v['tel']) ?>" class="form-control" maxlength="15" placeholder="06 12 34 56 78">
                </div>
            </div>

            <div class="form-group">
                <label for="commune">Commune</label>
                <?= champAutocomplete('commune', 'codeInsee', url('/commune/recherche'), $v['commune'], $v['codeInsee'], 3, 'Tape au moins 3 lettres (ex. bri)') ?>
            </div>

            <div class="form-group">
                <label for="login">Identifiant de connexion</label>
                <input type="text" id="login" name="login" value="<?= e($v['login']) ?>" class="form-control" minlength="3" maxlength="30" pattern="[a-z0-9._\-]{3,30}" required>
                <small class="muted">Minuscules, chiffres, point, tiret ou underscore. C'est lui que tu tapes pour te connecter.</small>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-neon">Enregistrer</button>
            </div>
        </form>
    </div>

    <div class="card" style="margin-top:20px">
        <h3 class="card-title">Mot de passe</h3>
        <form method="POST" action="<?= url('/espace/profil/mdp') ?>" class="form" autocomplete="off">
            <?= csrfField() ?>
            <input type="hidden" name="_method" value="PATCH">

            <div class="form-group">
                <label for="mdp_actuel">Mot de passe actuel</label>
                <input type="password" id="mdp_actuel" name="mdp_actuel" class="form-control" autocomplete="current-password" required>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="mdp_nouveau">Nouveau mot de passe</label>
                    <input type="password" id="mdp_nouveau" name="mdp_nouveau" class="form-control" minlength="8" autocomplete="new-password" placeholder="8 caractères minimum" required>
                </div>
                <div class="form-group">
                    <label for="mdp_confirm">Confirmer</label>
                    <input type="password" id="mdp_confirm" name="mdp_confirm" class="form-control" minlength="8" autocomplete="new-password" required>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-neon">Changer le mot de passe</button>
            </div>
        </form>
    </div>
</div>
