<div class="container container-narrow">
    <p><a href="<?= url('/adherent') ?>" class="link-muted">&larr; Retour à la liste</a></p>
    <div class="card">
        <h3 class="card-title">Modifier <?= e($item->getNomComplet()) ?> <span class="muted">· adhérent n°<?= $item->getNumAdh() ?></span></h3>
        <?php include VIEWS . 'adherent/_form.php'; ?>
    </div>
</div>
