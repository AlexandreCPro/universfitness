<?php
$rows = array_map(fn($a) => [
    'id'     => $a->getIdPer(),
    'num'    => $a->getNumAdh(),
    'nom'    => $a->getNomAdh(),
    'prenom' => $a->getPrenomAdh(),
    'email'  => $a->getEmailAdh(),
    'tel'    => $a->getTelAdh(),
    'statut' => $a->getLibelleStatutAdh(),
], $items);
$urls = [
    'show'    => url('/adherent/show'),
    'edit'    => url('/adherent/edit'),
    'destroy' => url('/adherent/destroy'),
];
$json = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE;
?>
<div class="container">

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; padding-bottom: 20px; border-bottom: 1px solid #222;">
        <div>
            <h2 style="margin: 0;">Adhérents</h2>
            <p style="color: var(--text-gray); margin: 5px 0 0 0;">Univers Fitness — <?= date('d/m/Y') ?></p>
        </div>
        <div style="background: var(--card-bg); padding: 15px 25px; border-radius: 4px; text-align: center;">
            <div style="color: var(--neon-green); font-size: 1.8rem; font-weight: bold;"><?= count($items) ?></div>
            <div style="color: var(--text-gray); font-size: 0.8rem;">Adhérents</div>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 30px;">

        <div style="background: var(--card-bg); padding: 25px; border-radius: 4px; border: 1px solid #222;">
            <h4 style="margin-top: 0; color: var(--neon-green);">+ Nouvel Adhérent</h4>
            <form method="POST" action="<?= url('/adherent/store') ?>">
                <div class="form-group">
                    <label>Numéro Adhérent</label>
                    <input type="number" name="num" class="form-control" placeholder="ex: 12345" required>
                </div>
                <div class="form-group">
                    <label>Nom</label>
                    <input type="text" name="nom" class="form-control" maxlength="50" required>
                </div>
                <div class="form-group">
                    <label>Prénom</label>
                    <input type="text" name="prenom" class="form-control" maxlength="50" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" maxlength="50">
                </div>
                <div class="form-group">
                    <label>Téléphone</label>
                    <input type="tel" name="tel" class="form-control" maxlength="15">
                </div>
                <div class="form-group">
                    <label>Date d'inscription</label>
                    <input type="text" name="dateIns" value="<?= date('d-m-Y') ?>" class="form-control datepicker" autocomplete="off" placeholder="JJ-MM-AAAA" required>
                </div>
                <div class="form-group">
                    <label>Date de fin d'abonnement</label>
                    <input type="text" name="dateFin" class="form-control datepicker" autocomplete="off" placeholder="JJ-MM-AAAA">
                </div>
                <div class="form-group">
                    <label>Statut</label>
                    <select name="idStatut" class="form-control" required>
                        <option value="">-- Choisir un statut --</option>
                        <?php foreach (Adherent::getStatuts() as $s): ?>
                            <option value="<?= (int)$s['Id_StatutAdh'] ?>"><?= e($s['Libelle_StatutAdh'] ?? '') ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="btn-neon" style="width: 100%;">Ajouter</button>
            </form>
        </div>

        <div style="min-width: 0;">
            <div id="tableAdherents"></div>
        </div>
    </div>

</div>

<script>
// Le script de Tabulator est chargé après cette page : on attend la fin du chargement
document.addEventListener('DOMContentLoaded', function () {
    var adherents = <?= json_encode($rows, $json) ?>;
    var urls = <?= json_encode($urls, $json) ?>;

    new Tabulator('#tableAdherents', {
        data: adherents,
        layout: 'fitColumns',
        pagination: true,
        paginationSize: 10,
        paginationSizeSelector: [10, 25, 50],
        placeholder: 'Aucun adhérent.',
        initialSort: [{ column: 'num', dir: 'desc' }],
        locale: 'fr',
        langs: {
            fr: {
                pagination: {
                    page_size: 'Lignes', first: 'Début', first_title: 'Première page',
                    last: 'Fin', last_title: 'Dernière page', prev: 'Préc.', prev_title: 'Page précédente',
                    next: 'Suiv.', next_title: 'Page suivante', all: 'Tout',
                    counter: { showing: 'Affichage', of: 'sur', rows: 'lignes', pages: 'pages' }
                },
                headerFilters: { default: 'Rechercher...' }
            }
        },
        columns: [
            { title: 'Numéro', field: 'num', width: 110, sorter: 'number', headerFilter: 'input' },
            { title: 'Nom', field: 'nom', headerFilter: 'input' },
            { title: 'Prénom', field: 'prenom', headerFilter: 'input' },
            { title: 'Email', field: 'email', headerFilter: 'input' },
            { title: 'Tél.', field: 'tel', headerSort: false },
            { title: 'Statut', field: 'statut', width: 110, headerFilter: 'input' },
            {
                title: 'Actions', headerSort: false, hozAlign: 'center', width: 250,
                formatter: function (cell) {
                    var id = cell.getRow().getData().id;
                    return '<a href="' + urls.show + '?id=' + id + '" class="btn-show">Voir</a>' +
                           '<a href="' + urls.edit + '?id=' + id + '" class="btn-edit">Modifier</a>' +
                           '<form method="POST" action="' + urls.destroy + '" class="inline-form" onsubmit="return confirm(\'Supprimer cet adhérent ?\')">' +
                           '<input type="hidden" name="_method" value="DELETE">' +
                           '<input type="hidden" name="id" value="' + id + '">' +
                           '<button type="submit" class="btn-delete">Supprimer</button></form>';
                }
            }
        ]
    });
});
</script>
