<?php
// Une réservation à venir sous forme de ligne : heure, activité, salle, bouton Annuler.
// Variables : $r (Reservation), $retour ('accueil' | 'planning' | 'reservations')
?>
<div class="esp-ligne">
    <div class="esp-heure">
        <strong><?= e($r->getHeure()) ?></strong>
        <span><?= e($r->getDuree()) ?></span>
    </div>
    <div class="esp-info">
        <strong><?= e($r->getActivite()) ?></strong>
        <span class="muted"><?= e(jourRelatif($r->getDate())) ?> · <?= e($r->getSalle()) ?></span>
    </div>
    <form method="POST" action="<?= url('/espace/annuler') ?>" onsubmit="return confirm('Annuler ce cours ?');">
        <?= csrfField() ?>
        <input type="hidden" name="_method" value="PATCH">
        <input type="hidden" name="id" value="<?= $r->getId() ?>">
        <input type="hidden" name="retour" value="<?= e($retour) ?>">
        <button type="submit" class="btn-ghost btn-danger">Annuler</button>
    </form>
</div>
