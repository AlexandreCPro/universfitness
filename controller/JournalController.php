<?php

// Journal d'activité (administrateur, lecture seule : le site ne modifie ni ne supprime jamais le journal)
class JournalController
{
    public static function read(): void
    {
        exigerRole(['admin']);

        $filtres = Journal::filtres($_GET);
        $total   = Journal::compter($filtres);
        $pages   = max(1, (int)ceil($total / Journal::PAR_PAGE));
        $page    = min(max(1, (int)($_GET['page'] ?? 1)), $pages);

        view('journal/index', [
            'items'   => Journal::getPage($filtres, $page),
            'filtres' => $filtres,
            'actions' => Journal::getActions(),
            'total'   => $total,
            'page'    => $page,
            'pages'   => $pages,
            'roles'   => Droits::ROLES,
        ]);
    }
}
