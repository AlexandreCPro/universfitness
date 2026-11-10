<?php $flashes = pullFlash(); ?>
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
<body>
    <header class="navbar">
        <a href="<?= url('/') ?>" class="logo">UNIVERS FITNESS</a>
        <nav>
            <a href="<?= url('/admin') ?>" class="<?= isActive(['/admin', '/admin/show', '/admin/new', '/admin/edit']) ?>">Adhérents</a>
        </nav>
        <a href="<?= url('/admin') ?>" class="btn-neon">ACCÈS ESPACE</a>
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
