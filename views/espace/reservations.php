<div class="container esp">

    <div class="page-head">
        <div>
            <h2>Mes réservations</h2>
            <p class="muted"><?= count($aVenir) ?> cours à venir.</p>
        </div>
        <a href="<?= url('/espace/planning') ?>" class="btn-neon">Réserver un cours</a>
    </div>

    <section class="card esp-carte">
        <h3 class="card-title">À venir</h3>
        <?php if (!$aVenir): ?>
            <p class="muted">Aucun cours à venir. <a href="<?= url('/espace/planning') ?>" class="btn-edit">Voir le planning</a></p>
        <?php endif; ?>
        <?php foreach ($aVenir as $r): $retour = 'reservations'; include __DIR__ . '/_reservation.php'; endforeach; ?>
    </section>

    <section class="card esp-carte">
        <h3 class="card-title">Historique</h3>
        <?php if (!$passees): ?>
            <p class="muted">Rien pour l'instant.</p>
        <?php else: ?>
            <div class="table-defile">
            <table class="crud-table mini">
                <thead><tr><th>Date</th><th>Heure</th><th>Activité</th><th>Salle</th><th>Statut</th></tr></thead>
                <tbody>
                <?php foreach ($passees as $r): ?>
                    <tr>
                        <td><?= e(dateFr($r->getDate())) ?></td>
                        <td><?= e($r->getHeure()) ?></td>
                        <td><?= e($r->getActivite()) ?></td>
                        <td><?= e($r->getSalle()) ?></td>
                        <?php $libelle = $r->getIdStatut() === Reservation::STATUT_RESERVEE ? 'Passé' : $r->getStatut(); ?>
                        <td><span class="badge <?= $libelle === 'Passé' ? 'badge-neutral' : badgeClass($r->getStatut()) ?>"><?= e($libelle) ?></span></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            </div>
        <?php endif; ?>
    </section>
</div>
