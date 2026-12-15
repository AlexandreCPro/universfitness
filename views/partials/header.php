<?php
// Utilisateur connecté (ou null) : à lire AVANT le premier caractère de HTML, car la session ne peut plus démarrer après
$connecte = utilisateur();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>UNIVERS FITNESS — Plus fort. À votre façon.</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;800&display=swap" rel="stylesheet">
    <style>
        /* Thème sombre par défaut ; le thème clair remplace seulement ces variables (voir public/js/theme.js) */
        :root {
            --noir: #0f0f0f;        /* fond de page */
            --noir2: #181818;       /* fond des blocs */
            --lime: #c8ff1a;
            --accent: #c8ff1a;      /* le vert quand il sert de COULEUR DE TEXTE (lisible sur le fond) */
            --clair: #f4f4ef;       /* sections claires (Pourquoi nous, Tarifs) */
            --carte-claire: #e9e9e3;
            --gris: #9a9a9a;
            --texte: #ffffff;
            --texte-doux: #dddddd;
            --surface: #222222;     /* pastilles, onglets */
            --bordure: #2a2a2a;
            --champ: #0f0f0f;       /* champs de formulaire */
            --bordure-champ: #333333;
            --voile: rgba(0,0,0,.3);/* assombrit la photo du haut de page */
            color-scheme: dark;
        }
        html[data-theme="light"] {
            --noir: #f7f7f3;
            --noir2: #ecece6;
            --accent: #4d6b00;
            --clair: #e4e4dc;
            --carte-claire: #ffffff;
            --gris: #5c5c5c;
            --texte: #111111;
            --texte-doux: #333333;
            --surface: #e2e2da;
            --bordure: #d4d4ca;
            --champ: #ffffff;
            --bordure-champ: #b8b8ae;
            --voile: rgba(255,255,255,.35);
            color-scheme: light;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body { font-family: 'Inter', Arial, sans-serif; background: var(--noir); color: var(--texte); line-height: 1.5; transition: background .2s, color .2s; }
        a { color: inherit; text-decoration: none; }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 24px; }
        section { padding: 80px 0; }
        h1, h2 { text-transform: uppercase; font-weight: 800; line-height: 1.05; }
        h2 { font-size: clamp(28px, 4vw, 44px); }
        small, .petit { color: var(--gris); font-size: 13px; }

        /* Boutons & étiquettes */
        .btn { display: inline-block; padding: 12px 22px; border-radius: 999px; font-size: 12px; font-weight: 800; text-transform: uppercase; border: none; cursor: pointer; }
        .btn-lime { background: var(--lime); color: #000; }
        .btn-blanc { background: var(--texte); color: var(--noir); }
        .btn-noir { background: #000; color: #fff; }
        .tag { display: inline-block; background: var(--surface); color: var(--accent); font-size: 11px; font-weight: 800; text-transform: uppercase; padding: 5px 12px; border-radius: 999px; margin-bottom: 20px; }
        .tag.sombre { background: #000; color: var(--lime); }
        .entete { display: flex; justify-content: space-between; align-items: end; gap: 40px; margin-bottom: 40px; flex-wrap: wrap; }
        .entete p { max-width: 320px; color: var(--gris); font-size: 14px; }

        /* Header */
        header { position: absolute; top: 0; left: 0; right: 0; z-index: 10; padding: 20px 0; }
        header .container { display: flex; justify-content: space-between; align-items: center; max-width: 1600px; padding: 0 48px; }
        .logo { font-weight: 800; font-size: 20px; }
        nav { display: flex; align-items: center; gap: 32px; font-size: 14px; }
        nav a:not(.btn):hover { color: var(--accent); }

        /* Interrupteur clair / sombre */
        .theme-switch { position: relative; width: 58px; height: 30px; border-radius: 999px; border: 1px solid var(--bordure-champ); background: var(--surface); cursor: pointer; padding: 0; flex-shrink: 0; }
        .theme-switch::after { content: ''; position: absolute; top: 3px; left: 3px; width: 22px; height: 22px; border-radius: 50%; background: var(--lime); transition: transform .2s; }
        html[data-theme="light"] .theme-switch::after { transform: translateX(28px); }
        .theme-switch span { position: absolute; top: 50%; transform: translateY(-50%); font-size: 13px; line-height: 1; pointer-events: none; }
        .theme-switch .lune { right: 8px; } .theme-switch .soleil { left: 8px; }
        .theme-switch:focus-visible { outline: 2px solid var(--accent); outline-offset: 3px; }

        /* Hero */
        .hero { min-height: 700px; display: flex; align-items: end; padding: 0 0 80px;
            background: linear-gradient(to top, var(--noir) 5%, var(--voile)), url('<?= e(asset('assets/img/hero.jpg')) ?>') center/cover, var(--surface); }
        .hero h1 { font-size: clamp(44px, 7vw, 80px); margin: 10px 0 20px; }
        .hero p { max-width: 420px; color: var(--texte-doux); margin-bottom: 24px; }
        .hero .btn { margin-right: 10px; }

        /* Chiffres */
        .stats .container { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; }
        .stats strong { font-size: 40px; display: block; }

        /* Disciplines */
        .cartes { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; }
        .carte { color: #fff; height: 380px; border-radius: 6px; padding: 24px; display: flex; flex-direction: column; justify-content: end; position: relative; background-size: cover; background-position: center; background-color: #2a2a2a; }
        .carte .num { position: absolute; top: 20px; left: 24px; font-size: 12px; color: var(--lime); }
        .carte h3 { font-size: 20px; }
        .carte p { font-size: 13px; color: #ccc; }

        /* Pourquoi */
        .pourquoi { display: grid; grid-template-columns: 1fr 1.3fr; padding: 0; background: var(--clair); color: #000; }
        .pourquoi .photo { min-height: 500px; background: url('<?= e(asset('assets/img/coaching.jpg')) ?>') center/cover, #333; }
        .pourquoi .texte { padding: 70px 60px; }
        .pourquoi ul { list-style: none; margin-top: 40px; }
        .pourquoi li { display: flex; gap: 30px; padding: 18px 0; border-bottom: 1px solid #ddd; }
        .pourquoi li span { font-size: 12px; color: #777; }
        .pourquoi li p { color: #666; font-size: 13px; }

        /* Planning */
        .jours { display: flex; gap: 8px; margin-bottom: 30px; flex-wrap: wrap; }
        .jour { background: var(--surface); color: var(--texte); border: none; padding: 8px 16px; border-radius: 999px; font-size: 12px; font-weight: 600; cursor: pointer; }
        .jour.actif { background: var(--lime); color: #000; }
        .ligne { display: grid; grid-template-columns: 120px 1fr 120px 100px; align-items: center; padding: 20px 0; border-top: 1px solid var(--bordure); font-size: 14px; }
        .ligne .heure { color: var(--accent); font-weight: 800; font-size: 18px; }
        .ligne .coach { color: var(--gris); }
        .ligne a { font-size: 11px; font-weight: 800; text-transform: uppercase; text-align: right; }
        #planning { background: linear-gradient(90deg, var(--noir) 0%, var(--noir) 42%, transparent 85%), url('<?= e(asset('assets/img/planning.jpg')) ?>') right center / cover no-repeat, var(--noir); }
        html[data-theme="light"] #planning { background: linear-gradient(90deg, var(--noir) 0%, var(--noir) 42%, rgba(247,247,243,.82) 85%), url('<?= e(asset('assets/img/planning.jpg')) ?>') right center / cover no-repeat, var(--noir); }
        #planning .jours, #planning .liste-jour { max-width: 760px; }
        .liste-jour { display: none; }
        .liste-jour.actif { display: block; }

        /* Coachs */
        .coachs { background: var(--noir2); }
        .coach-photo { height: 340px; border-radius: 6px; background-size: cover; background-position: center; background-color: #2a2a2a; margin-bottom: 12px; }
        .avis { display: flex; gap: 60px; align-items: center; margin-top: 60px; padding-top: 50px; border-top: 1px solid var(--bordure); }
        .avis .note { font-size: 36px; font-weight: 800; color: var(--accent); white-space: nowrap; }
        .avis blockquote { font-size: 24px; font-weight: 600; }

        /* Tarifs */
        .tarifs { background: var(--clair); color: #000; }
        .grille-tarifs { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; align-items: stretch; }
        .tarif { background: var(--carte-claire); border-radius: 6px; padding: 28px; }
        .tarif.populaire { background: var(--lime); }
        .tarif h3 { font-size: 20px; }
        .tarif .prix { font-size: 38px; font-weight: 800; margin: 8px 0 0; }
        .tarif .petit { color: #555; }
        .tarif ul { list-style: none; margin: 20px 0 24px; font-size: 13px; }
        .tarif li::before { content: "✓ "; }
        .badge { font-size: 10px; font-weight: 800; text-transform: uppercase; }

        /* FAQ */
        .faq .container { display: grid; grid-template-columns: 1fr 1.5fr; gap: 60px; }
        .question { width: 100%; background: none; border: none; border-top: 1px solid var(--bordure); color: var(--texte); text-align: left; font-size: 16px; font-weight: 600; padding: 22px 0; cursor: pointer; display: flex; justify-content: space-between; font-family: inherit; }
        .reponse { display: none; color: var(--gris); font-size: 14px; padding-bottom: 20px; }
        .reponse.ouvert { display: block; }

        /* CTA + footer */
        .cta { background: var(--lime); color: #000; }
        .cta .container { display: flex; justify-content: space-between; align-items: end; gap: 30px; flex-wrap: wrap; }
        .cta p { margin-top: 20px; max-width: 420px; }
        footer { padding: 40px 0; font-size: 12px; color: var(--gris); }
        footer .container { display: flex; justify-content: space-between; flex-wrap: wrap; gap: 20px; }
        footer .logo { color: var(--texte); margin-bottom: 8px; }
        footer .liens { display: flex; gap: 24px; }

        /* Mobile */
        @media (max-width: 800px) {
            nav a:not(.btn) { display: none; }
            nav { gap: 14px; }
            header .container { padding: 0 20px; }
            .logo { font-size: 16px; white-space: nowrap; }
            .stats .container, .cartes, .grille-tarifs, .faq .container, .pourquoi { grid-template-columns: 1fr; }
            .pourquoi .texte { padding: 40px 24px; }
            #planning { background: var(--noir); }
            .ligne { grid-template-columns: 70px 1fr 80px; }
            .ligne .coach { display: none; }
            .avis { flex-direction: column; align-items: start; gap: 20px; }
        }
    </style>
    <script src="<?= e(asset('js/theme.js')) ?>"></script>
    <script src="<?= e(asset('js/mdp-oeil.js')) ?>"></script>
</head>


<header>
    <div class="container">
        <a href="<?= url("/") ?>" class="logo">UNIVERS FITNESS</a>
        <nav>
            <a href="#activites">Activités</a>
            <a href="#planning">Planning</a>
            <a href="#coachs">Coachs</a>
            <a href="#tarifs">Tarifs</a>
            <button type="button" class="theme-switch" id="theme-switch" role="switch" aria-checked="false" aria-label="Mode clair">
                <span class="soleil" aria-hidden="true">☀</span><span class="lune" aria-hidden="true">☾</span>
            </button>
            <?php if ($connecte): ?>
                <a href="<?= url(accueilRole($connecte['role'])) ?>" class="btn btn-lime">Mon espace</a>
            <?php else: ?>
                <a href="<?= url("/connexion") ?>" class="btn btn-lime">Connexion</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
