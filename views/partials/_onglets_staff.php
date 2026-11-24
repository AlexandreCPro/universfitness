<nav class="onglets">
    <a href="<?= url('/employe') ?>" class="<?= isActive(['/employe', '/employe/new', '/employe/edit']) ?>">Employés</a>
    <a href="<?= url('/administrateur') ?>" class="<?= isActive(['/administrateur', '/administrateur/new', '/administrateur/edit']) ?>">Administrateurs</a>
    <a href="<?= url('/role') ?>" class="<?= isActive(['/role', '/role/new', '/role/edit']) ?>">Rôles</a>
</nav>
