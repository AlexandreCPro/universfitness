<?php
$tot = totauxMateriel($materiel);
?>
<div class="container container-wide">

    <div class="page-head">
        <div>
            <h2>Tableau de bord</h2>
            <p class="muted">Bonjour <?= e(utilisateur()['nom']) ?> — <?= e(jourLong(date('Y-m-d'))) ?></p>
        </div>
        <div class="stats actions-tete">
            <a href="<?= url('/reservation/new') ?>" class="btn-neon">+ Réservation</a>
            <a href="<?= url('/adherent/new') ?>" class="btn-ghost">+ Adhérent</a>
        </div>
    </div>

    <!-- Chiffres du jour -->
    <section class="dash-cards">
        <div class="dash-card"><span class="valeur"><?= $nbResaAujourdhui ?></span><span class="libelle">Réservations aujourd'hui</span><span class="detail"><?= count($coursJour) ?> cours au planning</span></div>
        <div class="dash-card"><span class="valeur"><?= $remplissage['taux'] ?> %</span><span class="libelle">Taux de remplissage</span><span class="detail">cours des 7 prochains jours</span></div>
        <div class="dash-card"><span class="valeur"><?= $nbActifs ?></span><span class="libelle">Adhérents actifs</span><span class="detail">sur <?= $nbAdherents ?> inscrits</span></div>
        <div class="dash-card"><span class="valeur warn"><?= $nbFinDepassee ?></span><span class="libelle">Abonnements dépassés</span><span class="detail"><a class="link-muted" href="<?= url('/adherent') ?>">voir les adhérents</a></span></div>
    </section>

    <section class="dash-cards">
        <div class="dash-card"><span class="valeur"><?= $tot['dispo'] ?></span><span class="libelle">Matériel disponible</span></div>
        <div class="dash-card"><span class="valeur warn2"><?= $tot['maint'] ?></span><span class="libelle">En maintenance</span></div>
        <div class="dash-card"><span class="valeur warn"><?= $tot['hs'] ?></span><span class="libelle">Hors service</span></div>
        <div class="dash-card"><span class="valeur warn2"><?= $nbAPrevoir ?></span><span class="libelle">Maintenance à prévoir</span><span class="detail">dernière visite &gt; <?= Parametre::valeur('delai_maintenance_mois') ?> mois</span></div>
    </section>

    <!-- Les cours d'aujourd'hui -->
    <section class="card esp-carte">
        <div class="esp-carte-tete">
            <h3 class="card-title">Les cours d'aujourd'hui</h3>
            <a href="<?= url('/creneau') ?>" class="link-muted">Tout le planning</a>
        </div>
        <?php if (!$coursJour): ?>
            <p class="muted">Aucun cours aujourd'hui. <a class="btn-edit" href="<?= url('/reservation/new') ?>">Créer une réservation</a></p>
        <?php else: ?>
        <div class="table-defile">
        <table class="crud-table mini">
            <thead><tr><th>Heure</th><th>Activité</th><th>Salle</th><th>Remplissage</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($coursJour as $c):
                $pct     = $c['places'] > 0 ? min(100, (int)round($c['inscrits'] * 100 / $c['places'])) : 0;
                $complet = $c['inscrits'] >= $c['places'];
                $commence = strtotime($c['Date_Res'] . ' ' . $c['Heure_Res']) < time();
            ?>
                <tr class="<?= $commence ? 'ligne-passee' : '' ?>">
                    <td><strong><?= e(substr($c['Heure_Res'], 0, 5)) ?></strong> <span class="muted">(<?= e($c['Duree_Res']) ?>)</span></td>
                    <td><?= e($c['Nom_Act']) ?></td>
                    <td><?= e($c['Nom_Salle']) ?></td>
                    <td>
                        <span class="barre-piste mini-piste"><span class="barre-rempli <?= $complet ? 'off' : '' ?>" style="width: <?= $pct ?>%"></span></span>
                        <?= $c['inscrits'] ?>/<?= $c['places'] ?>
                        <?= $complet ? '<span class="badge badge-off">Complet</span>' : '' ?>
                    </td>
                    <td>
                        <?php if ($commence): ?><span class="badge badge-neutral">Commencé</span>
                        <?php elseif (!$complet): ?><a class="btn-edit" href="<?= e(lienReserver($c)) ?>">Inscrire un adhérent</a><?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
        <?php endif; ?>
    </section>

    <!-- Graphiques -->
    <section class="dash-grid">
        <div class="card">
            <h3 class="card-title">Réservations par activité</h3>
            <?php if (!$resaParActivite): ?><p class="muted">Aucune activité.</p><?php endif; ?>
            <?php foreach ($resaParActivite as $nom => $nb): ?>
                <div class="barre-ligne">
                    <span class="barre-nom"><?= e((string)$nom) ?></span>
                    <span class="barre-piste"><span class="barre-rempli" style="width: <?= pourcent($nb, $resaParActivite) ?>%"></span></span>
                    <span class="barre-val"><?= $nb ?></span>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="card">
            <h3 class="card-title">Réservations des 7 derniers jours</h3>
            <div class="colonnes">
                <?php foreach ($resaParJour as $jour => $nb): ?>
                    <div class="colonne">
                        <span class="colonne-val"><?= $nb ?></span>
                        <span class="colonne-barre" style="height: <?= $nb > 0 ? max(pourcent($nb, $resaParJour), 4) : 0 ?>%"></span>
                        <span class="colonne-nom"><?= jourCourt($jour) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="card">
            <h3 class="card-title">Matériel par état</h3>
            <?php if (!$materiel): ?><p class="muted">Aucun état de matériel en base.</p><?php endif; ?>
            <?php foreach ($materiel as $libelle => $nb): ?>
                <div class="barre-ligne">
                    <span class="barre-nom"><?= e((string)$libelle) ?></span>
                    <span class="barre-piste"><span class="barre-rempli <?= classeEtat((string)$libelle) ?>" style="width: <?= pourcent($nb, $materiel) ?>%"></span></span>
                    <span class="barre-val"><?= $nb ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Ce qu'il y a à faire -->
    <section class="dash-grid">
        <div class="card">
            <h3 class="card-title">Abonnements qui se terminent (7 jours)</h3>
            <?php if (!$bientotExpires): ?><p class="muted">Aucun abonnement concerné.</p><?php endif; ?>
            <table class="crud-table mini">
                <?php foreach ($bientotExpires as $a): ?>
                    <tr>
                        <td><a class="name-link" href="<?= url('/adherent/show') ?>?id=<?= (int)$a['Num_Adh'] ?>"><?= e($a['Prenom_Per'] . ' ' . $a['Nom_Per']) ?></a></td>
                        <td class="txt-off"><?= e(Adherent::sqlVersFr((string)$a['DateFin_Adh'])) ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>

        <?php include VIEWS . 'partials/_carte_remplissage.php'; ?>
        <?php include VIEWS . 'partials/_carte_maintenances.php'; ?>

        <div class="card">
            <h3 class="card-title">Matériel à surveiller</h3>
            <?php if (!$aPrevoir): ?><p class="muted">Aucune maintenance en retard.</p><?php endif; ?>
            <table class="crud-table mini">
                <?php foreach ($aPrevoir as $m): ?>
                    <tr>
                        <td><a class="name-link" href="<?= url('/materiel/show') ?>?id=<?= (int)$m['Num_Inventaire'] ?>"><?= e($m['Nom_Mat']) ?></a> <span class="muted"><?= e((string)$m['Nom_Salle']) ?></span></td>
                        <td class="txt-off"><?= e(dateFr($m['DateDerniereMaintenance_Mat']) ?: 'jamais') ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
    </section>
</div>
