<div class="container container-narrow">
    <p><a href="<?= url('/adherent') ?>" class="link-muted">&larr; Retour à la liste</a></p>
    <div class="card">
        <div class="show-head">
            <div>
                <h3 class="card-title"><?= e($item->getNomComplet()) ?></h3>
                <p class="muted">Adhérent n°<?= $item->getNumAdh() ?></p>
            </div>
            <span class="badge <?= badgeClass($item->getLibelleStatutAdh()) ?>"><?= e($item->getLibelleStatutAdh() ?: '—') ?></span>
        </div>

        <dl class="details">
            <dt>Identifiant</dt><dd><?= e($item->getLoginPer()) ?: '—' ?></dd>
            <dt>Email</dt><dd><?= e($item->getEmailPer()) ?: '—' ?></dd>
            <dt>Téléphone</dt><dd><?= e($item->getTelPer()) ?: '—' ?></dd>
            <dt>Commune</dt><dd><?= e($item->getLibelleCommune()) ?: '—' ?></dd>
            <dt>Abonnement</dt><dd><?= e($item->getLibelleTypeAbo()) ?: '—' ?></dd>
            <dt>Inscription</dt><dd><?= e($item->getDateInsAdhFr()) ?: '—' ?></dd>
            <dt>Fin d'abonnement</dt><dd class="<?= $item->isExpire() ? 'txt-off' : '' ?>"><?= e($item->getDateFinAdhFr()) ?: '—' ?><?= $item->isExpire() ? ' (dépassée)' : '' ?></dd>
        </dl>

        <!-- Abonnement : le personnel encaisse (paiement simulé) et prolonge d'un mois -->
        <h4 class="card-title" style="margin-top:24px">Abonnement</h4>
        <form method="POST" action="<?= url('/abonnement/souscrire') ?>" class="form">
            <?= csrfField() ?>
            <input type="hidden" name="idAdh" value="<?= $item->getNumAdh() ?>">
            <div class="form-row">
                <div class="form-group">
                    <label for="idTypeAbo">Formule</label>
                    <select id="idTypeAbo" name="idTypeAbo" class="form-control" required>
                        <?= options(array_map(fn($f) => ['id' => $f->getId(), 'libelle' => $f->getLibelle() . ' · ' . $f->getPrixAffiche()], $formules), $item->getIdTypeAbo()) ?>
                    </select>
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn-neon">Encaisser et prolonger d'un mois</button>
                <span class="muted">Paiement simulé · nouvelle fin : <?= e(Adherent::sqlVersFr($item->prochaineFin())) ?></span>
            </div>
        </form>

        <h4 class="card-title" style="margin-top:24px">Réservations (<?= $item->getNbReservations() ?>)</h4>
        <?php if ($item->getNbReservations() === 0): ?>
            <p class="muted">Aucune réservation pour cet adhérent.</p>
        <?php else: ?>
            <table class="crud-table">
                <thead><tr><th>Date</th><th>Heure</th><th>Activité</th><th>Salle</th><th>Statut</th></tr></thead>
                <tbody>
                <?php foreach ($item->getReservations() as $r): ?>
                    <tr>
                        <td><?= e(dateFr($r->getDate())) ?></td>
                        <td><?= e($r->getHeure()) ?></td>
                        <td><?= e($r->getActivite()) ?></td>
                        <td><?= e($r->getSalle()) ?></td>
                        <td><span class="badge <?= badgeClass($r->getStatut()) ?>"><?= e($r->getStatut()) ?></span></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
        <p><a href="<?= url('/reservation/new?idAdh=' . $item->getNumAdh() . '&adherent=' . rawurlencode($item->getNomComplet())) ?>" class="link-muted">+ Nouvelle réservation pour cet adhérent</a></p>

        <div class="form-actions">
            <a href="<?= url('/adherent/edit?id=' . $item->getIdPer()) ?>" class="btn-neon">Modifier</a>
            <a href="<?= url('/adherent') ?>" class="link-muted">Retour</a>
        </div>
    </div>
</div>
