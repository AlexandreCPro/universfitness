<?php /* Carte « Maintenances en cours » (admin + employé) : attend $maintenances (Stats::maintenancesEnCours) et $nbMaint ; $maintParStatut est facultatif */ ?>
<div class="card">
    <h3 class="card-title">Maintenances en cours <span class="muted">(<?= $nbMaint ?>)</span></h3>
    <?php if (!empty($maintParStatut) && $nbMaint > 0): ?>
        <?php foreach ($maintParStatut as $libelle => $nb): ?>
            <div class="barre-ligne">
                <span class="barre-nom"><?= e((string)$libelle) ?></span>
                <span class="barre-piste"><span class="barre-rempli warn" style="width: <?= pourcent($nb, $maintParStatut) ?>%"></span></span>
                <span class="barre-val"><?= (int)$nb ?></span>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
    <?php if (!$maintenances): ?><p class="muted">Aucune maintenance en cours.</p><?php endif; ?>
    <table class="crud-table mini">
        <?php foreach ($maintenances as $m): ?>
            <tr>
                <td><a class="name-link" href="<?= url('/materiel/show') ?>?id=<?= (int)$m['Num_Inventaire'] ?>"><?= e($m['Nom_Mat']) ?></a> <span class="muted"><?= e((string)$m['Nom_Salle']) ?></span><br><span class="muted"><?= e($m['Probleme_Maint']) ?></span></td>
                <td><span class="badge <?= classePriorite((int)$m['Id_PrioriteMaint']) ?>"><?= e($m['Libelle_PrioriteMaint']) ?></span><br><span class="muted"><?= e($m['Libelle_StatutMaint']) ?></span></td>
            </tr>
        <?php endforeach; ?>
    </table>
    <p><a href="<?= url('/maintenance') ?>" class="link-muted">Voir toutes les interventions &rarr;</a></p>
</div>
