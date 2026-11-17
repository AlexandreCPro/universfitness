<div class="container container-narrow">
    <div class="card">
        <h3 class="card-title">Espace employé</h3>
        <p>Bonjour <?= e(utilisateur()['nom']) ?>.</p>
        <p class="muted">Cet espace sera complété prochainement (créneaux, matériel, maintenance…).</p>
        <p><a href="<?= url('/adherent') ?>" class="btn-neon">Gérer les adhérents</a></p>
    </div>
</div>
