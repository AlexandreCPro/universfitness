<div class="container container-narrow">
    <p><a href="<?= url('/materiel') ?>" class="link-muted">&larr; Retour à la liste</a></p>
    <div class="card">
        <h3 class="card-title"><?= e($item->getNom()) ?> <span class="muted">(n° <?= $item->getId() ?>)</span></h3>
        <dl class="details">
            <dt>Catégorie</dt><dd><?= e($item->getCategorie()) ?></dd>
            <dt>Modèle</dt><dd><?= e($item->getModele()) ?></dd>
            <dt>Marque</dt><dd><?= e($item->getMarque()) ?></dd>
            <dt>Salle</dt><dd><?= e($item->getSalle()) ?></dd>
            <dt>État</dt><dd><?= e($item->getEtat()) ?></dd>
            <dt>Date d'achat</dt><dd><?= e(dateFr($item->getDateAchat()) ?: '—') ?></dd>
            <dt>Prix d'achat</dt><dd><?= $item->getPrixAchat() !== null ? e(number_format((float)$item->getPrixAchat(), 2, ',', ' ')) . ' €' : '—' ?></dd>
            <dt>Dernière maintenance</dt><dd><?= e(dateFr($item->getDateMaintenance()) ?: '—') ?></dd>
        </dl>
        <p><a href="<?= url('/materiel/edit') ?>?id=<?= $item->getId() ?>" class="btn-edit">Modifier</a></p>
    </div>
</div>
