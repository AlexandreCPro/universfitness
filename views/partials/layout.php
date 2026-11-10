<?php $flashes = pullFlash(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Univers Fitness</title>
<<<<<<< HEAD
    <link rel="icon" href="data:,">
=======
>>>>>>> f16181d5900e3cf11c98ac20281bd9c22c8fa4e2
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
    <!-- Styles jQuery UI et Tabulator -->
    <link rel="stylesheet" href="<?= asset('assets/jquery-ui/jquery-ui.min.css') ?>">
    <link rel="stylesheet" href="<?= asset('assets/tabulator/tabulator_midnight.min.css') ?>">
</head>
<body>
    <header class="navbar">
<<<<<<< HEAD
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
=======
        <div class="logo">UNIVERS FITNESS</div>
        <nav>
            <a href="<?= url('/adherent') ?>" class="<?= isActive(['/adherent', '/adherent/show', '/adherent/new', '/adherent/edit']) ?>">Adhérents</a>
        </nav>
        <a href="<?= url('/adherent') ?>" class="btn-neon">ACCÈS ESPACE</a>
    </header>
    <main>
        <?php if ($flashes): ?>
        <div class="container" style="margin-bottom: 0;">
            <?php foreach ($flashes as $f): ?>
                <div class="alert alert-<?= e($f['type']) ?>"><?= e($f['message']) ?></div>
>>>>>>> f16181d5900e3cf11c98ac20281bd9c22c8fa4e2
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        <?= $_content ?>
    </main>
<<<<<<< HEAD
    <footer class="footer">
=======
    <footer style="text-align: center; padding: 40px; color: var(--text-gray); border-top: 1px solid #222; margin-top: 60px;">
>>>>>>> f16181d5900e3cf11c98ac20281bd9c22c8fa4e2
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
<<<<<<< HEAD
    <!-- 5. Autocomplétion des communes (formulaire adhérent) -->
    <script src="<?= asset('js/commune.js') ?>"></script>
=======
>>>>>>> f16181d5900e3cf11c98ac20281bd9c22c8fa4e2
</body>
</html>
