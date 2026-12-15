<div class="container container-narrow">
    <p><a href="<?= url('/maintenance') ?>" class="link-muted">&larr; Retour aux interventions</a></p>
    <div class="card">
        <h3 class="card-title">Déclarer une panne</h3>
        <p class="muted">Le matériel passera automatiquement à l'état « Maintenance ».</p>
        <?php include VIEWS . 'maintenance/_form.php'; ?>
    </div>
</div>
