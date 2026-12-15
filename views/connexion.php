<?php
include VIEWS . 'partials/header.php';
$flashes = pullFlash();
?>
<body>
<style>
    .connexion-wrap { min-height: 100vh; display: flex; justify-content: center; align-items: center; padding: 100px 20px 40px; }
    .connexion-card { width: 100%; max-width: 400px; background: var(--noir2); border: 1px solid var(--bordure); border-radius: 6px; padding: 34px; }
    .connexion-card h1 { font-size: 26px; margin-bottom: 6px; }
    .connexion-card .petit { display: block; margin-bottom: 24px; }
    .connexion-card label { display: block; font-size: 12px; color: var(--gris); margin: 14px 0 6px; }
    .connexion-card input { width: 100%; padding: 12px; background: var(--champ); border: 1px solid var(--bordure-champ); color: var(--texte); border-radius: 4px; font: inherit; }
    .connexion-card input:focus { outline: none; border-color: var(--accent); }
    .connexion-card .btn { width: 100%; margin-top: 22px; }
    .msg { padding: 10px 14px; border-radius: 4px; margin-bottom: 14px; font-size: 14px; border: 1px solid var(--bordure-champ); }
    .msg-error { border-color: #ff4444; color: #d93636; }
    .msg-success { border-color: var(--accent); color: var(--accent); }
</style>

<div class="connexion-wrap">
    <div class="connexion-card">
        <h1>Connexion</h1>
        <span class="petit">Adhérent, employé ou administrateur : entre ton identifiant (ex : jdupont).</span>

        <?php foreach ($flashes as $f): ?>
            <div class="msg msg-<?= e($f['type']) ?>" role="alert"><?= e($f['message']) ?></div>
        <?php endforeach; ?>

        <form method="POST" action="<?= url('/connexion') ?>">
            <?= csrfField() ?>
            <label for="login">Identifiant</label>
            <input type="text" id="login" name="login" value="<?= e(old('login')) ?>" placeholder="ex : jdupont" maxlength="30" autocomplete="username" autocapitalize="off" spellcheck="false" required autofocus>
            <label for="mdp">Mot de passe</label>
            <input type="password" id="mdp" name="mdp" required>
            <button type="submit" class="btn btn-lime">Se connecter</button>
        </form>
    </div>
</div>
</body>
</html>
