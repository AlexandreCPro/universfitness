<div class="container container-narrow">
    <p><a href="<?= url('/adherent') ?>" class="link-muted">&larr; Retour à la liste</a></p>
    <div class="card">
        <div class="show-head">
            <div>
                <h3 class="card-title"><?= e($item->getNomComplet()) ?></h3>
                <p class="muted">Adhérent n°<?= $item->getNumAdh() ?></p>
            </div>
            <span class="badge <?= badgeClass($item->getLibelleStatutAdh()) ?>"><?= e($item->getLibelleStatutAdh() ?: '—') ?></span>
        </div>

        <dl class="details">
            <dt>Email</dt><dd><?= e($item->getEmailPer()) ?: '—' ?></dd>
            <dt>Téléphone</dt><dd><?= e($item->getTelPer()) ?: '—' ?></dd>
            <dt>Commune</dt><dd><?= e($item->getLibelleCommune()) ?: '—' ?></dd>
            <dt>Abonnement</dt><dd><?= e($item->getLibelleTypeAbo()) ?: '—' ?></dd>
            <dt>Inscription</dt><dd><?= e($item->getDateInsAdhFr()) ?: '—' ?></dd>
            <dt>Fin d'abonnement</dt><dd class="<?= $item->isExpire() ? 'txt-off' : '' ?>"><?= e($item->getDateFinAdhFr()) ?: '—' ?><?= $item->isExpire() ? ' (dépassée)' : '' ?></dd>
        </dl>

        <div class="form-actions">
            <a href="<?= url('/adherent/edit?id=' . $item->getIdPer()) ?>" class="btn-neon">Modifier</a>
            <a href="<?= url('/adherent') ?>" class="link-muted">Retour</a>
        </div>
    </div>
</div>
