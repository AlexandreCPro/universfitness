<?php $flashes = pullFlash(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Univers Fitness</title>
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
    <!-- Styles jQuery UI et Tabulator -->
    <link rel="stylesheet" href="/assets/jquery-ui/jquery-ui.min.css">
    <link rel="stylesheet" href="/assets/tabulator/tabulator.min.css">
</head>
<body>
    <header class="navbar">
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
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        <?= $_content ?>
    </main>
    <footer style="text-align: center; padding: 40px; color: var(--text-gray); border-top: 1px solid #222; margin-top: 60px;">
        <p>&copy; <?= date('Y') ?> Univers Fitness.</p>
    </footer>
    <!-- 1. jQuery (indispensable pour faire tourner jQuery UI et DataTables) -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- 2. Script jQuery UI -->
    <script src="/assets/jquery-ui/jquery-ui.min.js"></script>
    <!-- 3. Script Tabulator -->
    <script type="text/javascript" src="/assets/tabulator/tabulator.min.js"></script>
</body>
</html>
