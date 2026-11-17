<?php
$flashes  = pullFlash();
$user     = utilisateur();
$estAdmin = ($user['role'] ?? '') === 'admin';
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
</head>
<body class="<?= $estAdmin ? 'avec-sidebar' : '' ?>">
<?php if ($estAdmin): ?>
    <div class="admin-shell">
        <aside class="sidebar">
            <div class="logo">UNIVERS FITNESS</div>
            <p class="sb-user"><?= e($user['nom']) ?><br><span class="muted">Administrateur</span></p>
            <nav class="sb-nav">
                <a href="<?= url('/admin') ?>" class="sb-link <?= isActive(['/admin']) ?>">Tableau de bord</a>
                <a href="<?= url('/adherent') ?>" class="sb-link <?= isActive(['/adherent', '/adherent/show', '/adherent/new', '/adherent/edit']) ?>">Adhérents</a>
                <span class="sb-titre">Bientôt</span>
                <span class="sb-link soon">Activités</span>
                <span class="sb-link soon">Salles</span>
                <span class="sb-link soon">Créneaux</span>
                <span class="sb-link soon">Réservations</span>
                <span class="sb-link soon">Matériel</span>
                <span class="sb-link soon">Utilisateurs &amp; rôles</span>
            </nav>
            <form method="POST" action="<?= url('/deconnexion') ?>" class="sb-logout">
                <?= csrfField() ?>
                <button type="submit" class="btn-neon">Déconnexion</button>
            </form>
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
        <div class="logo">UNIVERS FITNESS</div>
        <nav>
            <?php if (($user['role'] ?? '') === 'employe'): ?>
                <a href="<?= url('/adherent') ?>" class="<?= isActive(['/adherent', '/adherent/show', '/adherent/new', '/adherent/edit']) ?>">Adhérents</a>
            <?php endif; ?>
        </nav>
        <?php if ($user): ?>
            <form method="POST" action="<?= url('/deconnexion') ?>" class="inline-form">
                <?= csrfField() ?>
                <button type="submit" class="btn-neon">Déconnexion</button>
            </form>
        <?php else: ?>
            <a href="<?= url('/connexion') ?>" class="btn-neon">Connexion</a>
        <?php endif; ?>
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
    <!-- 5. Autocomplétion des communes (formulaire adhérent) -->
    <script src="<?= asset('js/commune.js') ?>"></script>
</body>
</html>
