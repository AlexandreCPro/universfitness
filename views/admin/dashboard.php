<?php
// Totaux du matériel pour les 3 cartes
$tot = totauxMateriel($materiel);
$matDispo = $tot['dispo'];
$matMaint = $tot['maint'];
$matHS    = $tot['hs'];
?>
<div class="container container-wide">

    <div class="page-head">
        <div>
            <h2>Tableau de bord</h2>
            <p class="muted">Univers Fitness — <?= date('d/m/Y') ?></p>
        </div>
        <a href="<?= url('/adherent/new') ?>" class="btn-neon">+ Nouvel adhérent</a>
    </div>

    <!-- Chiffres clés -->
    <section class="dash-cards">
        <div class="dash-card"><span class="valeur"><?= $nbActifs ?></span><span class="libelle">Adhérents actifs</span><span class="detail">sur <?= $nbAdherents ?> inscrits</span></div>
        <div class="dash-card"><span class="valeur"><?= $nbResaAujourdhui ?></span><span class="libelle">Réservations aujourd'hui</span></div>
        <div class="dash-card"><span class="valeur"><?= $nbCreneaux ?></span><span class="libelle">Créneaux aujourd'hui</span></div>
        <div class="dash-card"><span class="valeur"><?= $nbActivites ?></span><span class="libelle">Activités</span><span class="detail"><?= $nbSalles ?> salle<?= $nbSalles > 1 ? 's' : '' ?></span></div>
        <div class="dash-card"><span class="valeur warn"><?= $nbFinDepassee ?></span><span class="libelle">Abonnements dépassés</span></div>
        <div class="dash-card"><span class="valeur"><?= e(number_format($revenu, 0, ',', ' ')) ?> €</span><span class="libelle">Revenu mensuel estimé</span><span class="detail">formules des adhérents actifs</span></div>
    </section>

    <section class="dash-cards">
        <div class="dash-card"><span class="valeur"><?= $matDispo ?></span><span class="libelle">Matériel disponible</span></div>
        <div class="dash-card"><span class="valeur warn2"><?= $matMaint ?></span><span class="libelle">En maintenance</span></div>
        <div class="dash-card"><span class="valeur warn"><?= $matHS ?></span><span class="libelle">Hors service</span></div>
        <div class="dash-card"><span class="valeur warn2"><?= $nbMaint ?></span><span class="libelle">Maintenances en cours</span></div>
        <div class="dash-card"><span class="valeur"><?= $remplissage['taux'] ?> %</span><span class="libelle">Taux de remplissage</span><span class="detail">cours des 7 prochains jours</span></div>
    </section>

    <!-- Graphiques (simples barres en CSS, sans bibliothèque) -->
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

        <?php include VIEWS . 'partials/_carte_remplissage.php'; ?>
        <?php include VIEWS . 'partials/_carte_maintenances.php'; ?>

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

        <div class="card">
            <h3 class="card-title">Adhérents actifs par formule</h3>
            <?php foreach ($parFormule as $libelle => $nb): ?>
                <div class="barre-ligne">
                    <span class="barre-nom"><?= e((string)$libelle) ?></span>
                    <span class="barre-piste"><span class="barre-rempli" style="width: <?= pourcent($nb, $parFormule) ?>%"></span></span>
                    <span class="barre-val"><?= $nb ?></span>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="card">
            <h3 class="card-title">Adhérents par statut</h3>
            <?php foreach ($parStatut as $libelle => $nb): ?>
                <div class="barre-ligne">
                    <span class="barre-nom"><?= e((string)$libelle) ?></span>
                    <span class="barre-piste"><span class="barre-rempli" style="width: <?= pourcent($nb, $parStatut) ?>%"></span></span>
                    <span class="barre-val"><?= $nb ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Listes -->
    <section class="dash-grid">
        <div class="card">
            <h3 class="card-title">Derniers inscrits</h3>
            <?php if (!$derniers): ?><p class="muted">Aucun adhérent.</p><?php endif; ?>
            <table class="crud-table mini">
                <?php foreach ($derniers as $a): ?>
                    <tr>
                        <td><a class="name-link" href="<?= url('/adherent/show') ?>?id=<?= (int)$a['Num_Adh'] ?>"><?= e($a['Prenom_Per'] . ' ' . $a['Nom_Per']) ?></a></td>
                        <td class="muted"><?= e(Adherent::sqlVersFr((string)$a['DateIns_Adh'])) ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>

        <div class="card">
            <h3 class="card-title">Abonnements qui se terminent (30 jours)</h3>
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
    </section>
</div>
