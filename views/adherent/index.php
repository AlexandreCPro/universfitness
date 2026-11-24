<?php
$rows = array_map(fn(Adherent $a) => [
    'id'      => $a->getIdPer(),
    'num'     => $a->getNumAdh(),
    'nom'     => $a->getNomPer(),
    'prenom'  => $a->getPrenomPer(),
    'email'   => $a->getEmailPer(),
    'tel'     => $a->getTelPer(),
    'abo'     => $a->getLibelleTypeAbo(),
    'fin'     => $a->getDateFinAdhFr(),
    'finTri'  => $a->getDateFinAdh(),
    'expire'  => $a->isExpire(),
    'statut'  => $a->getLibelleStatutAdh(),
    'badge'   => badgeClass($a->getLibelleStatutAdh()),
], $items);

$nbActifs  = count(array_filter($items, fn(Adherent $a) => mb_strtolower($a->getLibelleStatutAdh()) === 'actif'));
$nbExpires = count(array_filter($items, fn(Adherent $a) => $a->isExpire()));

$urls = [
    'show'    => url('/adherent/show'),
    'edit'    => url('/adherent/edit'),
    'destroy' => url('/adherent/destroy'),
    'token'   => csrfToken(),
];
$json = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE;
?>
<div class="container container-wide">

    <div class="page-head">
        <div>
            <h2>Adhérents</h2>
            <p class="muted">Univers Fitness — <?= date('d/m/Y') ?></p>
        </div>
        <div class="stats">
            <div class="stat"><span class="stat-value"><?= count($items) ?></span><span class="stat-label">Adhérents</span></div>
            <div class="stat"><span class="stat-value"><?= $nbActifs ?></span><span class="stat-label">Actifs</span></div>
            <div class="stat"><span class="stat-value stat-warn"><?= $nbExpires ?></span><span class="stat-label">Fin dépassée</span></div>
        </div>
    </div>

    <section class="card">
        <div class="toolbar">
            <input type="search" id="recherche" class="form-control" placeholder="Rechercher (nom, email, n°, statut…)" aria-label="Rechercher un adhérent">
            <span class="muted" id="compteur"></span>
            <a href="<?= url('/adherent/new') ?>" class="btn-neon">+ Nouvel adhérent</a>
        </div>
        <div id="tableAdherents"></div>
    </section>

</div>

<script>
// Le script de Tabulator est chargé après cette page : on attend la fin du chargement
document.addEventListener('DOMContentLoaded', function () {
    var adherents = <?= json_encode($rows, $json) ?>;
    var urls = <?= json_encode($urls, $json) ?>;

    function esc(t) {
        return String(t == null ? '' : t).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }

    var table = new Tabulator('#tableAdherents', {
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
                }
            }
        },
        columns: [
            { title: 'N°', field: 'num', width: 70, sorter: 'number', hozAlign: 'center' },
            {
                title: 'Adhérent', field: 'nom', minWidth: 160,
                formatter: function (cell) {
                    var d = cell.getRow().getData();
                    return '<a href="' + urls.show + '?id=' + d.id + '" class="name-link">' + esc(d.prenom) + ' ' + esc(d.nom) + '</a>';
                }
            },
            {
                title: 'Contact', field: 'email', minWidth: 190, headerSort: false,
                formatter: function (cell) {
                    var d = cell.getRow().getData();
                    return esc(d.email || '—') + (d.tel ? '<br><span class="muted">' + esc(d.tel) + '</span>' : '');
                }
            },
            { title: 'Abonnement', field: 'abo', width: 135, formatter: function (c) { return esc(c.getValue() || '—'); } },
            {
                title: 'Fin', field: 'finTri', width: 110,
                formatter: function (cell) {
                    var d = cell.getRow().getData();
                    return d.fin ? '<span class="' + (d.expire ? 'txt-off' : '') + '">' + esc(d.fin) + '</span>' : '—';
                }
            },
            {
                title: 'Statut', field: 'statut', width: 110,
                formatter: function (cell) {
                    var d = cell.getRow().getData();
                    return '<span class="badge ' + esc(d.badge) + '">' + esc(d.statut || '—') + '</span>';
                }
            },
            {
                title: 'Actions', headerSort: false, hozAlign: 'center', width: 195,
                formatter: function (cell) {
                    var id = cell.getRow().getData().id;
                    return '<a href="' + urls.edit + '?id=' + id + '" class="btn-edit">Modifier</a>' +
                           '<form method="POST" action="' + urls.destroy + '" class="inline-form" onsubmit="return confirm(\'Supprimer cet adhérent ?\')">' +
                           '<input type="hidden" name="_method" value="DELETE">' +
                           '<input type="hidden" name="_token" value="' + esc(urls.token) + '">' +
                           '<input type="hidden" name="id" value="' + id + '">' +
                           '<button type="submit" class="btn-delete">Supprimer</button></form>';
                }
            }
        ]
    });

    // Recherche instantanée sur tous les champs texte
    var champ = document.getElementById('recherche');
    var compteur = document.getElementById('compteur');

    function majCompteur(n) {
        compteur.textContent = n + ' / ' + adherents.length;
    }

    table.on('tableBuilt', function () { majCompteur(adherents.length); });
    table.on('dataFiltered', function (filters, rows) { majCompteur(rows.length); });

    champ.addEventListener('input', function () {
        var q = champ.value.trim().toLowerCase();
        if (q === '') { table.clearFilter(); return; }
        table.setFilter(function (d) {
            return [d.num, d.nom, d.prenom, d.email, d.tel, d.abo, d.fin, d.statut]
                .join(' ').toLowerCase().indexOf(q) !== -1;
        });
    });
});
</script>
