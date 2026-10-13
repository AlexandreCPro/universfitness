<div class="container" style="max-width: 600px;">
    <h2>Adhérent #<?= $item->getIdPer() ?></h2>
    <div style="background: var(--card-bg); padding: 30px; border-radius: 4px; border: 1px solid #222; margin-top: 20px;">
        <p style="color: var(--text-gray); margin-top: 0;">Numéro : <?= $item->getNumAdh() ?></p>
        <p>ID Statut : <span style="color: var(--neon-green); font-weight: bold;"><?= $item->getIdStatutAdh() ?></span></p>
        <div style="display: flex; gap: 15px; align-items: center; margin-top: 25px;">
            <a href="<?= url('/adherent/edit?id=' . $item->getIdPer()) ?>" class="btn-neon">Modifier</a>
            <a href="<?= url('/adherent') ?>" style="color: var(--text-gray); text-decoration: none;">Retour</a>
        </div>
    </div>
</div>
