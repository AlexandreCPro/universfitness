<?php
$requete = fn(array $plus = []) => http_build_query(array_filter($filtres + $plus, fn($v) => $v !== '' && $v !== null));
?>
<div class="container container-wide">
    <div class="page-head">
        <div>
            <h2>Journal d'activité</h2>
            <p class="muted"><?= $total ?> ligne<?= $total > 1 ? 's' : '' ?> — qui a fait quoi, et quand. Lecture seule.</p>
        </div>
    </div>

    <form method="GET" action="<?= url('/journal') ?>" class="filtres">
        <select name="action" class="form-control">
            <option value="">Toutes les actions</option>
            <?php foreach ($actions as $a): ?>
                <option value="<?= e($a) ?>" <?= $filtres['action'] === $a ? 'selected' : '' ?>><?= e($a) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="role" class="form-control">
            <option value="">Tous les rôles</option>
            <?php foreach ($roles as $cle => $nom): ?>
                <option value="<?= e($cle) ?>" <?= $filtres['role'] === $cle ? 'selected' : '' ?>><?= e($nom) ?></option>
            <?php endforeach; ?>
        </select>
        <input type="text" name="nom" class="form-control" maxlength="100" placeholder="Nom de la personne" value="<?= e($filtres['nom']) ?>">
        <input type="date" name="debut" class="form-control" title="Du" value="<?= e($filtres['debut']) ?>">
        <input type="date" name="fin" class="form-control" title="Au" value="<?= e($filtres['fin']) ?>">
        <button type="submit" class="btn-edit">Filtrer</button>
        <a href="<?= url('/journal') ?>" class="link-muted">Réinitialiser</a>
    </form>

    <div class="card">
        <?php if (!$items): ?><p class="muted">Aucune ligne pour ces filtres.</p><?php endif; ?>
        <?php if ($items): ?>
        <div class="table-defile">
        <table class="crud-table">
            <thead><tr><th>Date</th><th>Personne</th><th>Rôle</th><th>Action</th><th>Objet</th><th>Détail</th><th>IP</th></tr></thead>
            <tbody>
            <?php foreach ($items as $j): ?>
                <?php $mauvais = in_array($j->getAction(), ['Échec de connexion', 'Accès refusé'], true); ?>
                <tr>
                    <td><?= e(date('d/m/Y H:i:s', strtotime($j->getDateHeure()))) ?></td>
                    <td><?= e($j->getNom() ?: '—') ?></td>
                    <td><?= e($roles[$j->getRole()] ?? ($j->getRole() ?: '—')) ?></td>
                    <td><span class="badge <?= $mauvais ? 'badge-off' : 'badge-neutral' ?>"><?= e($j->getAction()) ?></span></td>
                    <td><?= e($j->getObjet() ?: '—') ?></td>
                    <td><?= e($j->getDetail() ?: '—') ?></td>
                    <td class="muted"><?= e($j->getIp() ?: '—') ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
        <?php endif; ?>
    </div>

    <?php if ($pages > 1): ?>
    <nav class="onglets onglets-sec" aria-label="Pages du journal">
        <?php if ($page > 1): ?><a href="<?= url('/journal') ?>?<?= e($requete(['page' => $page - 1])) ?>">&larr; Plus récent</a><?php endif; ?>
        <a class="active" href="#">Page <?= $page ?> / <?= $pages ?></a>
        <?php if ($page < $pages): ?><a href="<?= url('/journal') ?>?<?= e($requete(['page' => $page + 1])) ?>">Plus ancien &rarr;</a><?php endif; ?>
    </nav>
    <?php endif; ?>
</div>
