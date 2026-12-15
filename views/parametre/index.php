<div class="container container-wide">
    <div class="page-head">
        <div>
            <h2>Droits et paramètres</h2>
            <p class="muted">Ce que chaque rôle peut faire, et les réglages de l'application.</p>
        </div>
    </div>

    <div class="card">
        <h3 class="card-title">Paramètres</h3>
        <p class="muted">Chaque réglage a des limites (minimum / maximum) pour éviter une valeur absurde. Les changements s'appliquent tout de suite.</p>
        <div class="table-defile">
        <table class="crud-table">
            <thead><tr><th>Réglage</th><th class="masque-mobile">Utilité</th><th>Valeur</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($parametres as $p): ?>
                <tr>
                    <td><?= e($p->getLibelle()) ?></td>
                    <td class="muted masque-mobile"><?= e($p->getUsage()) ?></td>
                    <td colspan="2">
                        <form method="POST" action="<?= url('/parametre/update') ?>" class="form-ligne">
                            <?= csrfField() ?>
                            <input type="hidden" name="_method" value="PATCH">
                            <input type="hidden" name="cle" value="<?= e($p->getCle()) ?>">
                            <input type="number" name="valeur" class="form-control champ-court" min="<?= $p->getMin() ?>" max="<?= $p->getMax() ?>" step="1" required
                                   value="<?= $p->getValeur() ?>" aria-label="<?= e($p->getLibelle()) ?>">
                            <span class="muted"><?= e($p->getUnite()) ?> (<?= $p->getMin() ?> à <?= $p->getMax() ?>, défaut <?= $p->getDefaut() ?>)</span>
                            <button type="submit" class="btn-edit">Enregistrer</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    </div>

    <div class="card">
        <h3 class="card-title">Droits par rôle</h3>
        <p class="muted">Les droits sont fixes dans le code : chaque page commence par une vérification du rôle. L'administrateur choisit le rôle de chaque personne (page Utilisateurs &amp; rôles) mais ne crée pas de nouveaux droits. « Ses données » = uniquement les siennes.</p>
        <div class="table-defile">
        <table class="crud-table">
            <thead><tr><th>Fonctionnalité</th><?php foreach ($roles as $nom): ?><th class="centre"><?= e($nom) ?></th><?php endforeach; ?></tr></thead>
            <tbody>
            <?php foreach ($matrice as [$fonction, $admin, $employe, $adherent]): ?>
                <tr>
                    <td><?= e($fonction) ?></td>
                    <?php foreach ([$admin, $employe, $adherent] as $droit): ?>
                        <td class="centre">
                            <?php if ($droit === 'perso'): ?><span class="badge badge-warn">Ses données</span>
                            <?php elseif ($droit): ?><span class="badge badge-ok" aria-label="Autorisé">Oui</span>
                            <?php else: ?><span class="badge badge-neutral" aria-label="Interdit">Non</span><?php endif; ?>
                        </td>
                    <?php endforeach; ?>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    </div>
</div>
