<nav class="onglets">
    <a href="<?= url('/materiel') ?>" class="<?= isActive(['/materiel', '/materiel/show', '/materiel/new', '/materiel/edit']) ?>">Matériel</a>
    <a href="<?= url('/maintenance') ?>" class="<?= isActive(['/maintenance', '/maintenance/new', '/maintenance/edit']) ?>">Maintenance</a>
    <a href="<?= url('/marque') ?>" class="<?= isActive(['/marque', '/marque/edit']) ?>">Marques</a>
    <a href="<?= url('/modele') ?>" class="<?= isActive(['/modele', '/modele/edit']) ?>">Modèles</a>
    <a href="<?= url('/categorie') ?>" class="<?= isActive(['/categorie', '/categorie/edit']) ?>">Catégories</a>
    <a href="<?= url('/etatmat') ?>" class="<?= isActive(['/etatmat', '/etatmat/edit']) ?>">États</a>
</nav>
