<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>UNIVERS FITNESS — Plus fort. À votre façon.</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --noir: #0f0f0f;
            --noir2: #181818;
            --lime: #c8ff1a;
            --clair: #f4f4ef;
            --gris: #9a9a9a;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body { font-family: 'Inter', Arial, sans-serif; background: var(--noir); color: #fff; line-height: 1.5; }
        a { color: inherit; text-decoration: none; }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 24px; }
        section { padding: 80px 0; }
        h1, h2 { text-transform: uppercase; font-weight: 800; line-height: 1.05; }
        h2 { font-size: clamp(28px, 4vw, 44px); }
        small, .petit { color: var(--gris); font-size: 13px; }

        /* Boutons & étiquettes */
        .btn { display: inline-block; padding: 12px 22px; border-radius: 999px; font-size: 12px; font-weight: 800; text-transform: uppercase; border: none; cursor: pointer; }
        .btn-lime { background: var(--lime); color: #000; }
        .btn-blanc { background: #fff; color: #000; }
        .btn-noir { background: #000; color: #fff; }
        .tag { display: inline-block; background: #222; color: var(--lime); font-size: 11px; font-weight: 800; text-transform: uppercase; padding: 5px 12px; border-radius: 999px; margin-bottom: 20px; }
        .tag.sombre { background: #000; }
        .entete { display: flex; justify-content: space-between; align-items: end; gap: 40px; margin-bottom: 40px; flex-wrap: wrap; }
        .entete p { max-width: 320px; color: var(--gris); font-size: 14px; }

        /* Header */
        header { position: absolute; top: 0; left: 0; right: 0; z-index: 10; padding: 20px 0; }
        header .container { display: flex; justify-content: space-between; align-items: center; }
        .logo { font-weight: 800; font-size: 20px; }
        nav { display: flex; align-items: center; gap: 28px; font-size: 13px; }

        /* Hero */
        .hero { min-height: 700px; display: flex; align-items: end; padding: 0 0 80px;
            background: linear-gradient(to top, var(--noir) 5%, rgba(0,0,0,.3)), url('/assets/img/hero.jpg') center/cover, #222; }
        .hero h1 { font-size: clamp(44px, 7vw, 80px); margin: 10px 0 20px; }
        .hero p { max-width: 420px; color: #ddd; margin-bottom: 24px; }
        .hero .btn { margin-right: 10px; }

        /* Chiffres */
        .stats .container { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; }
        .stats strong { font-size: 40px; display: block; }

        /* Disciplines */
        .cartes { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; }
        .carte { height: 380px; border-radius: 6px; padding: 24px; display: flex; flex-direction: column; justify-content: end; position: relative; background-size: cover; background-position: center; background-color: #2a2a2a; }
        .carte .num { position: absolute; top: 20px; left: 24px; font-size: 12px; color: var(--lime); }
        .carte h3 { font-size: 20px; }
        .carte p { font-size: 13px; color: #ccc; }

        /* Pourquoi */
        .pourquoi { display: grid; grid-template-columns: 1fr 1.3fr; padding: 0; background: var(--clair); color: #000; }
        .pourquoi .photo { min-height: 500px; background: url('/assets/img/coaching.jpg') center/cover, #333; }
        .pourquoi .texte { padding: 70px 60px; }
        .pourquoi ul { list-style: none; margin-top: 40px; }
        .pourquoi li { display: flex; gap: 30px; padding: 18px 0; border-bottom: 1px solid #ddd; }
        .pourquoi li span { font-size: 12px; color: #777; }
        .pourquoi li p { color: #666; font-size: 13px; }

        /* Planning */
        .jours { display: flex; gap: 8px; margin-bottom: 30px; flex-wrap: wrap; }
        .jour { background: #222; color: #fff; border: none; padding: 8px 16px; border-radius: 999px; font-size: 12px; font-weight: 600; cursor: pointer; }
        .jour.actif { background: var(--lime); color: #000; }
        .ligne { display: grid; grid-template-columns: 120px 1fr 120px 100px; align-items: center; padding: 20px 0; border-top: 1px solid #2a2a2a; font-size: 14px; }
        .ligne .heure { color: var(--lime); font-weight: 800; font-size: 18px; }
        .ligne .coach { color: var(--gris); }
        .ligne a { font-size: 11px; font-weight: 800; text-transform: uppercase; text-align: right; }
        .liste-jour { display: none; }
        .liste-jour.actif { display: block; }

        /* Coachs */
        .coachs { background: var(--noir2); }
        .coach-photo { height: 340px; border-radius: 6px; background-size: cover; background-position: center; background-color: #2a2a2a; margin-bottom: 12px; }
        .avis { display: flex; gap: 60px; align-items: center; margin-top: 60px; padding-top: 50px; border-top: 1px solid #2a2a2a; }
        .avis .note { font-size: 36px; font-weight: 800; color: var(--lime); white-space: nowrap; }
        .avis blockquote { font-size: 24px; font-weight: 600; }

        /* Tarifs */
        .tarifs { background: var(--clair); color: #000; }
        .grille-tarifs { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; align-items: stretch; }
        .tarif { background: #e9e9e3; border-radius: 6px; padding: 28px; }
        .tarif.populaire { background: var(--lime); }
        .tarif h3 { font-size: 20px; }
        .tarif .prix { font-size: 38px; font-weight: 800; margin: 8px 0 0; }
        .tarif .petit { color: #555; }
        .tarif ul { list-style: none; margin: 20px 0 24px; font-size: 13px; }
        .tarif li::before { content: "✓ "; }
        .badge { font-size: 10px; font-weight: 800; text-transform: uppercase; }

        /* FAQ */
        .faq .container { display: grid; grid-template-columns: 1fr 1.5fr; gap: 60px; }
        .question { width: 100%; background: none; border: none; border-top: 1px solid #2a2a2a; color: #fff; text-align: left; font-size: 16px; font-weight: 600; padding: 22px 0; cursor: pointer; display: flex; justify-content: space-between; font-family: inherit; }
        .reponse { display: none; color: var(--gris); font-size: 14px; padding-bottom: 20px; }
        .reponse.ouvert { display: block; }

        /* CTA + footer */
        .cta { background: var(--lime); color: #000; }
        .cta .container { display: flex; justify-content: space-between; align-items: end; gap: 30px; flex-wrap: wrap; }
        .cta p { margin-top: 20px; max-width: 420px; }
        footer { padding: 40px 0; font-size: 12px; color: var(--gris); }
        footer .container { display: flex; justify-content: space-between; flex-wrap: wrap; gap: 20px; }
        footer .logo { color: #fff; margin-bottom: 8px; }
        footer .liens { display: flex; gap: 24px; }

        /* Mobile */
        @media (max-width: 800px) {
            nav a:not(.btn) { display: none; }
            .stats .container, .cartes, .grille-tarifs, .faq .container, .pourquoi { grid-template-columns: 1fr; }
            .pourquoi .texte { padding: 40px 24px; }
            .ligne { grid-template-columns: 70px 1fr 80px; }
            .ligne .coach { display: none; }
            .avis { flex-direction: column; align-items: start; gap: 20px; }
        }
    </style>
</head>


<header>
    <div class="container">
        <a href="<?= url("/") ?>" class="logo">UNIVERS FITNESS</a>
        <nav>
            <a href="#activites">Activités</a>
            <a href="#planning">Planning</a>
            <a href="#coachs">Coachs</a>
            <a href="#tarifs">Tarifs</a>
            <a href="<?= url("/connexion") ?>" class="btn btn-lime">Connexion</a>
        </nav>
    </div>
</header>
