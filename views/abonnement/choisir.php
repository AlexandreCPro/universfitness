<div class="container container-narrow">
    <p><a href="<?= url('/espace/adherent') ?>" class="link-muted">&larr; Mon espace</a></p>
    <div class="card">
        <h3 class="card-title">Souscrire : <?= e($formule->getLibelle()) ?></h3>

        <dl class="details">
            <dt>Prix</dt><dd><?= e($formule->getPrixAffiche()) ?> par mois · sans engagement</dd>
            <dt>Inclus</dt>
            <dd>
                <?php foreach ($formule->getOffres() as $offre): ?>✓ <?= e($offre->getLibelle()) ?><br><?php endforeach; ?>
            </dd>
            <dt>Abonnement actuel</dt>
            <dd><?= e($adh->getLibelleTypeAbo()) ?: '—' ?> (fin : <?= e($adh->getDateFinAdhFr()) ?: '—' ?>)</dd>
            <dt>Nouvelle fin</dt><dd><?= e(Adherent::sqlVersFr($nouvelleFin)) ?></dd>
        </dl>

        <?php foreach ($erreurs as $message): ?>
            <div class="alert alert-error" role="alert"><?= e($message) ?></div>
        <?php endforeach; ?>

        <p class="muted">Paiement simulé : aucun argent n'est réellement débité.</p>

        <?php if (!$erreurs): ?>
        <form method="POST" action="<?= url('/abonnement/souscrire') ?>" class="form">
            <?= csrfField() ?>
            <!-- Seule la formule est envoyée : le prix et l'adhérent sont retrouvés côté serveur -->
            <input type="hidden" name="idTypeAbo" value="<?= $formule->getId() ?>">
            <div class="form-actions">
                <button type="submit" class="btn-neon">Payer <?= e($formule->getPrixAffiche()) ?> (simulation)</button>
                <a href="<?= url('/espace/adherent') ?>" class="link-muted">Annuler</a>
            </div>
        </form>
        <?php endif; ?>
    </div>
</div>
