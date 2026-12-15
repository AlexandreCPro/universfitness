<div class="container container-narrow">
    <div class="card">
        <h3 class="card-title">Reçu de paiement (simulé)</h3>
        <dl class="details">
            <dt>Adhérent</dt><dd><?= e($adh->getNomComplet()) ?> (n°<?= $adh->getNumAdh() ?>)</dd>
            <dt>Formule</dt><dd><?= e($formule->getLibelle()) ?></dd>
            <dt>Montant</dt><dd><?= e($formule->getPrixAffiche()) ?></dd>
            <dt>Date du paiement</dt><dd><?= e(date('d-m-Y')) ?></dd>
            <dt>Valable jusqu'au</dt><dd><?= e($adh->getDateFinAdhFr()) ?></dd>
        </dl>
        <p class="muted">Document de démonstration : aucun paiement réel n'a été effectué.</p>
        <div class="form-actions">
            <button type="button" class="btn-neon" onclick="window.print()">Imprimer</button>
            <a href="<?= url('/espace/adherent') ?>" class="link-muted">Retour à mon espace</a>
        </div>
    </div>
</div>
