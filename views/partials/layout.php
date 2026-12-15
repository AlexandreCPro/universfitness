<?php
$flashes  = pullFlash();
$user     = utilisateur();
$estAdmin = ($user['role'] ?? '') === 'admin';
$estAdherent = ($user['role'] ?? '') === 'adherent';
$avecMenu = $estAdmin || $estAdherent;   // admin et adhérent ont un menu latéral
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Univers Fitness</title>
    <link rel="icon" href="data:,">
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
    <!-- Styles jQuery UI et Tabulator -->
    <link rel="stylesheet" href="<?= asset('assets/jquery-ui/jquery-ui.min.css') ?>">
    <link rel="stylesheet" href="<?= asset('assets/tabulator/tabulator_midnight.min.css') ?>">
    <!-- Thème clair / sombre : chargé ici pour appliquer le choix AVANT l'affichage (pas de flash) -->
    <script src="<?= asset('js/theme.js') ?>"></script>
    <script src="<?= asset('js/mdp-oeil.js') ?>"></script>
</head>
<body class="<?= $avecMenu ? 'avec-sidebar' : '' ?>">
<?php if ($avecMenu): ?>
    <div class="admin-shell">
        <aside class="sidebar">
            <div class="logo"><a href="<?= url('/') ?>" class="logo-link">UNIVERS FITNESS</a></div>
<?php if ($estAdherent): ?>
            <p class="sb-user"><?= e($user['nom']) ?><br><span class="muted">Adhérent</span></p>
            <nav class="sb-nav">
                <a href="<?= url('/espace/adherent') ?>" class="sb-link <?= isActive(['/espace/adherent']) ?>">Accueil</a>
                <a href="<?= url('/espace/planning') ?>" class="sb-link <?= isActive(['/espace/planning']) ?>">Planning des cours</a>
                <a href="<?= url('/espace/reservations') ?>" class="sb-link <?= isActive(['/espace/reservations']) ?>">Mes réservations</a>
                <a href="<?= url('/espace/activites') ?>" class="sb-link <?= isActive(['/espace/activites']) ?>">Activités</a>
                <a href="<?= url('/espace/abonnement') ?>" class="sb-link <?= isActive(['/espace/abonnement', '/abonnement/choisir', '/abonnement/recu']) ?>">Mon abonnement</a>
                <a href="<?= url('/espace/profil') ?>" class="sb-link <?= isActive(['/espace/profil']) ?>">Mon profil</a>
            </nav>
<?php else: ?>
            <p class="sb-user"><?= e($user['nom']) ?><br><span class="muted">Administrateur</span></p>
            <nav class="sb-nav">
                <a href="<?= url('/admin') ?>" class="sb-link <?= isActive(['/admin']) ?>">Tableau de bord</a>
                <a href="<?= url('/adherent') ?>" class="sb-link <?= isActive(['/adherent', '/adherent/show', '/adherent/new', '/adherent/edit']) ?>">Adhérents</a>
                <a href="<?= url('/activite') ?>" class="sb-link <?= isActive(['/activite', '/activite/new', '/activite/edit']) ?>">Activités</a>
                <a href="<?= url('/salle') ?>" class="sb-link <?= isActive(['/salle', '/salle/show', '/salle/new', '/salle/edit']) ?>">Salles</a>
                <a href="<?= url('/creneau') ?>" class="sb-link <?= isActive(['/creneau']) ?>">Créneaux</a>
                <a href="<?= url('/reservation') ?>" class="sb-link <?= isActive(['/reservation', '/reservation/new', '/reservation/edit']) ?>">Réservations</a>
                <a href="<?= url('/materiel') ?>" class="sb-link <?= isActive(['/materiel', '/materiel/show', '/materiel/new', '/materiel/edit', '/maintenance', '/maintenance/new', '/maintenance/edit', '/marque', '/marque/edit', '/modele', '/modele/edit', '/categorie', '/categorie/edit', '/etatmat', '/etatmat/edit']) ?>">Matériel</a>
                <a href="<?= url('/abonnement') ?>" class="sb-link <?= isActive(['/abonnement', '/abonnement/new', '/abonnement/edit']) ?>">Abonnements</a>
                <a href="<?= url('/journal') ?>" class="sb-link <?= isActive(['/journal']) ?>">Journal d'activité</a>
                <a href="<?= url('/parametre') ?>" class="sb-link <?= isActive(['/parametre']) ?>">Droits &amp; paramètres</a>
                <a href="<?= url('/employe') ?>" class="sb-link <?= isActive(['/employe', '/employe/new', '/employe/edit', '/administrateur', '/administrateur/new', '/administrateur/edit', '/role', '/role/new', '/role/edit']) ?>">Utilisateurs &amp; rôles</a>
            </nav>
<?php endif; ?>
            <div class="sb-actions">
                <?php include VIEWS . 'partials/_theme_switch.php'; ?>
                <form method="POST" action="<?= url('/deconnexion') ?>" class="sb-logout">
                    <?= csrfField() ?>
                    <button type="submit" class="btn-neon">Déconnexion</button>
                </form>
            </div>
        </aside>
        <main class="admin-main">
            <?php if ($flashes): ?>
            <div class="container container-wide flashes">
                <?php foreach ($flashes as $f): ?>
                    <div class="alert alert-<?= e($f['type']) ?>" role="alert"><?= e($f['message']) ?></div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
            <?= $_content ?>
        </main>
    </div>
<?php else: ?>
    <header class="navbar">
        <div class="logo"><a href="<?= url('/') ?>" class="logo-link">UNIVERS FITNESS</a></div>
        <nav>
            <?php if (($user['role'] ?? '') === 'employe'): ?>
                <a href="<?= url('/espace/employe') ?>" class="<?= isActive(['/espace/employe']) ?>">Tableau de bord</a>
                <a href="<?= url('/adherent') ?>" class="<?= isActive(['/adherent', '/adherent/show', '/adherent/new', '/adherent/edit']) ?>">Adhérents</a>
                <a href="<?= url('/activite') ?>" class="<?= isActive(['/activite', '/activite/new', '/activite/edit']) ?>">Activités</a>
                <a href="<?= url('/salle') ?>" class="<?= isActive(['/salle', '/salle/show', '/salle/new', '/salle/edit']) ?>">Salles</a>
                <a href="<?= url('/creneau') ?>" class="<?= isActive(['/creneau']) ?>">Créneaux</a>
                <a href="<?= url('/reservation') ?>" class="<?= isActive(['/reservation', '/reservation/new', '/reservation/edit']) ?>">Réservations</a>
                <a href="<?= url('/materiel') ?>" class="<?= isActive(['/materiel', '/materiel/show', '/materiel/new', '/materiel/edit', '/maintenance', '/maintenance/new', '/maintenance/edit', '/marque', '/marque/edit', '/modele', '/modele/edit', '/categorie', '/categorie/edit', '/etatmat', '/etatmat/edit']) ?>">Matériel</a>
            <?php endif; ?>
        </nav>
        <div class="navbar-actions">
            <?php include VIEWS . 'partials/_theme_switch.php'; ?>
            <?php if ($user): ?>
                <form method="POST" action="<?= url('/deconnexion') ?>" class="inline-form">
                    <?= csrfField() ?>
                    <button type="submit" class="btn-neon">Déconnexion</button>
                </form>
            <?php else: ?>
                <a href="<?= url('/connexion') ?>" class="btn-neon">Connexion</a>
            <?php endif; ?>
        </div>
    </header>
    <main>
        <?php if ($flashes): ?>
        <div class="container container-wide flashes">
            <?php foreach ($flashes as $f): ?>
                <div class="alert alert-<?= e($f['type']) ?>" role="alert"><?= e($f['message']) ?></div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        <?= $_content ?>
    </main>
    <footer class="footer">
        <p>&copy; <?= date('Y') ?> Univers Fitness.</p>
    </footer>
<?php endif; ?>
    <!-- 1. jQuery (fourni dans le zip de jQuery UI, nécessaire à jQuery UI) -->
    <script src="<?= asset('assets/jquery-ui/external/jquery/jquery.js') ?>"></script>
    <!-- 2. jQuery UI -->
    <script src="<?= asset('assets/jquery-ui/jquery-ui.min.js') ?>"></script>
    <!-- 3. Tabulator -->
    <script src="<?= asset('assets/tabulator/tabulator.min.js') ?>"></script>
    <!-- 4. Notre code (datepicker, etc.) -->
    <script src="<?= asset('js/app.js') ?>"></script>
    <!-- 5. Autocomplétion réutilisable (communes, adhérents...) -->
    <script src="<?= asset('js/autocomplete.js') ?>"></script>
    <script src="<?= asset('js/activite-defauts.js') ?>"></script>
</body>
</html>
