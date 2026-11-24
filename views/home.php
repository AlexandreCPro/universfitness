<?php

$stats = [
    ['valeur' => '800 m²', 'label' => "D'espace"],
    ['valeur' => '45',     'label' => 'Cours / semaine'],
    ['valeur' => '12',     'label' => 'Coachs experts'],
    ['valeur' => '7j/7',   'label' => 'De 6h à 22h'],
];

$disciplines = [
    ['num' => '01', 'titre' => 'Force',        'texte' => 'Plateaux libres, racks Eleiko et accompagnement technique.',        'img' => 'force.svg'],
    ['num' => '02', 'titre' => 'Conditioning', 'texte' => 'Des séances intenses pour développer puissance et endurance.',     'img' => 'conditioning.svg'],
    ['num' => '03', 'titre' => 'Mobilité',     'texte' => 'Récupérer, bouger mieux et construire un corps durable.',           'img' => 'mobilite.svg'],
];

$raisons = [
    ['num' => '01', 'titre' => 'Un vrai suivi',         'texte' => 'Bilan initial, objectifs clairs et points de progression réguliers.'],
    ['num' => '02', 'titre' => "Du matériel d'élite",   'texte' => 'Des équipements choisis pour leur précision, leur confort et leur fiabilité.'],
    ['num' => '03', 'titre' => 'Une énergie collective', 'texte' => 'Une communauté motivante, jamais intimidante.'],
];

$planning = [
    'Lun. 21' => [
        ['heure' => '07:00', 'cours' => 'Force & Technique',   'coach' => 'Mehdi'],
        ['heure' => '12:30', 'cours' => 'Conditioning express', 'coach' => 'Lina'],
        ['heure' => '18:00', 'cours' => 'Mobilité & Récup',     'coach' => 'Clara'],
    ],
    'Mar. 22' => [
        ['heure' => '07:30', 'cours' => 'Haltérophilie',        'coach' => 'Mehdi'],
        ['heure' => '12:30', 'cours' => 'Cardio Endurance',     'coach' => 'Lina'],
        ['heure' => '19:00', 'cours' => 'Stretching profond',   'coach' => 'Clara'],
    ],
    'Mer. 23' => [
        ['heure' => '08:00', 'cours' => 'Force & Technique',    'coach' => 'Mehdi'],
        ['heure' => '18:30', 'cours' => 'Conditioning',         'coach' => 'Lina'],
    ],
    'Jeu. 24' => [
        ['heure' => '07:00', 'cours' => 'Powerlifting',         'coach' => 'Mehdi'],
        ['heure' => '12:30', 'cours' => 'Mobilité',             'coach' => 'Clara'],
        ['heure' => '19:00', 'cours' => 'Conditioning',         'coach' => 'Lina'],
    ],
    'Ven. 25' => [
        ['heure' => '07:30', 'cours' => 'Force & Technique',    'coach' => 'Mehdi'],
        ['heure' => '18:00', 'cours' => 'Circuit training',     'coach' => 'Lina'],
    ],
];

$coachs = [
    ['nom' => 'Lina Morel',   'role' => 'Conditioning & endurance', 'img' => 'lina.svg'],
    ['nom' => 'Mehdi Khelifi', 'role' => 'Force & haltérophilie',    'img' => 'mehdi.svg'],
    ['nom' => 'Clara Rios',   'role' => 'Mobilité & récupération',   'img' => 'clara.svg'],
];

$tarifs = [
    ['nom' => 'Essentiel',   'prix' => 20, 'sous' => 'Pour s\'entraîner librement.',   'populaire' => false,
     'avantages' => ['Accès 7j/7', 'Plateaux force & cardio', 'Application UNIVERS FITNESS']],
    ['nom' => 'Performance', 'prix' => 29, 'sous' => 'Pour progresser avec un cadre.', 'populaire' => true,
     'avantages' => ['Tout Essentiel', '8 cours collectifs / mois', 'Bilan trimestriel']],
    ['nom' => 'Illimité',    'prix' => 49, 'sous' => 'Pour faire de UNIVERS FITNESS votre routine.', 'populaire' => false,
     'avantages' => ['Tout Performance', 'Cours collectifs illimités', '1 coaching individuel / mois']],
];

$faq = [
    ['q' => "Puis-je essayer avant m'inscrire ?",
     'r' => "Oui. La première séance découverte est offerte et inclut une visite du club ainsi qu'un échange avec un coach."],
    ['q' => "Y a-t-il un engagement ?",
     'r' => "Non, toutes nos formules sont sans engagement et résiliables à tout moment."],
    ['q' => "Les débutants sont-ils les bienvenus ?",
     'r' => "Bien sûr. Nos coachs adaptent chaque séance à votre niveau."],
    ['q' => "Comment réserver un cours ?",
     'r' => "Depuis l'application UNIVERS FITNESS ou directement à l'accueil du club."],
];
?>
<body>


<!-- ============ HERO ============ -->
<div class="hero">
    <div class="container">
        <small style="color: var(--lime); font-weight: 800;">PARIS · RÉPUBLIQUE</small>
        <h1>Plus fort. à<br>votre façon.</h1>
        <p>Un espace d'entraînement exigeant, des coachs présents et une méthode conçue pour progresser durablement.</p>
        <a href="/essai" class="btn btn-lime">Réserver un essai</a>
        <a href="#activites" class="btn btn-blanc">Découvrir le club</a>
    </div>
</div>

<!-- ============ CHIFFRES ============ -->
<section class="stats">
    <div class="container">
        <?php foreach ($stats as $s): ?>
            <div>
                <strong><?= e($s['valeur']) ?></strong>
                <small><?= e($s['label']) ?></small>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- ============ DISCIPLINES ============ -->
<section id="activites">
    <div class="container">
        <div class="entete">
            <div>
                <span class="tag">Nos disciplines</span>
                <h2>Entraînez tout.<br>Négligez rien.</h2>
            </div>
            <p>Trois espaces complémentaires, un seul objectif : vous rendre plus capable, séance après séance.</p>
        </div>
        <div class="cartes">
            <?php foreach ($disciplines as $d): ?>
                <div class="carte" style="background-image: linear-gradient(to top, rgba(0,0,0,.85), transparent 60%), url('<?= e(asset('assets/img/' . $d['img'])) ?>');">
                    <span class="num"><?= e($d['num']) ?></span>
                    <h3><?= e($d['titre']) ?></h3>
                    <p><?= e($d['texte']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============ POURQUOI UNIVERS FITNESS ============ -->
<div class="pourquoi">
    <div class="photo"></div>
    <div class="texte">
        <span class="tag sombre">Pourquoi UNIVERS FITNESS</span>
        <h2>L'exigence, sans l'égo.</h2>
        <ul>
            <?php foreach ($raisons as $r): ?>
                <li>
                    <span><?= e($r['num']) ?></span>
                    <div>
                        <strong><?= e($r['titre']) ?></strong>
                        <p><?= e($r['texte']) ?></p>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</div>

<!-- ============ PLANNING ============ -->
<section id="planning">
    <div class="container">
        <div class="entete">
            <div>
                <span class="tag">Cette semaine</span>
                <h2>Votre prochaine<br>activité commence ici.</h2>
            </div>
            <p>Des formats de 45 à 60 minutes, en petits groupes. Réservation simple depuis l'application.</p>
        </div>

        <div class="jours">
            <?php $i = 0; foreach ($planning as $jour => $cours): ?>
                <button class="jour <?= $i === 0 ? 'actif' : '' ?>" data-jour="<?= $i ?>"><?= e($jour) ?></button>
            <?php $i++; endforeach; ?>
        </div>

        <?php $i = 0; foreach ($planning as $jour => $cours): ?>
            <div class="liste-jour <?= $i === 0 ? 'actif' : '' ?>" id="jour-<?= $i ?>">
                <?php foreach ($cours as $c): ?>
                    <div class="ligne">
                        <span class="heure"><?= e($c['heure']) ?></span>
                        <span><?= e($c['cours']) ?></span>
                        <span class="coach"><?= e($c['coach']) ?></span>
                        <a href="/reservation">Réserver →</a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php $i++; endforeach; ?>

        <br>
        <a href="/planning" class="btn btn-lime">Voir tout le planning</a>
    </div>
</section>

<!-- ============ COACHS + AVIS ============ -->
<section class="coachs" id="coachs">
    <div class="container">
        <div class="entete">
            <div>
                <span class="tag">L'équipe</span>
                <h2>Des coachs qui vous<br>voient vraiment.</h2>
            </div>
            <p>Experts dans leur discipline, engagés dans votre progression et présents sur le terrain.</p>
        </div>
        <div class="cartes">
            <?php foreach ($coachs as $c): ?>
                <div>
                    <div class="coach-photo" style="background-image: url('<?= e(asset('assets/img/' . $c['img'])) ?>');"></div>
                    <strong><?= e($c['nom']) ?></strong><br>
                    <small><?= e($c['role']) ?></small>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="avis">
            <div class="note">4,9 / 5</div>
            <div>
                <blockquote>« Enfin une salle où je me sens accompagné sans être jugé. En six mois, j'ai gagné en force, en confiance et surtout en régularité. »</blockquote>
                <small>THOMAS · MEMBRE DEPUIS 2024</small>
            </div>
        </div>
    </div>
</section>

<!-- ============ TARIFS ============ -->
<section class="tarifs" id="tarifs">
    <div class="container">
        <span class="tag sombre">Abonnements</span>
        <h2 style="margin-bottom: 40px;">Choisissez votre rythme.<br>Nous créons l'élan.</h2>
        <div class="grille-tarifs">
            <?php foreach ($tarifs as $t): ?>
                <div class="tarif <?= $t['populaire'] ? 'populaire' : '' ?>">
                    <?php if ($t['populaire']): ?><span class="badge">Le plus choisi</span><?php endif; ?>
                    <h3><?= e($t['nom']) ?></h3>
                    <div class="prix"><?= (int) $t['prix'] ?> €</div>
                    <span class="petit">par mois · sans engagement</span>
                    <p style="margin-top: 14px; font-size: 13px;"><?= e($t['sous']) ?></p>
                    <ul>
                        <?php foreach ($t['avantages'] as $a): ?>
                            <li><?= e($a) ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <a href="/inscription?formule=<?= urlencode($t['nom']) ?>"
                       class="btn <?= $t['populaire'] ? 'btn-blanc' : 'btn-lime' ?>">Choisir cette formule</a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============ FAQ ============ -->
<section class="faq">
    <div class="container">
        <div>
            <span class="tag">Questions fréquentes</span>
            <h2>Avant de<br>commencer.</h2>
        </div>
        <div>
            <?php foreach ($faq as $f): ?>
                <button class="question"><?= e($f['q']) ?> <span>+</span></button>
                <div class="reponse"><?= e($f['r']) ?></div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============ CTA ============ -->
<section class="cta">
    <div class="container">
        <div>
            <h2 style="font-size: clamp(32px, 5vw, 60px);">Venez comme vous êtes.<br>Repartez plus fort.</h2>
            <p>Réservez votre séance découverte offerte. 60 minutes pour rencontrer l'équipe et trouver votre point de départ.</p>
        </div>
        <a href="/essai" class="btn btn-blanc">Réserver ma séance</a>
    </div>
</section>

<!-- ============ FOOTER ============ -->
<footer>
    <div class="container">
        <div>
            <div class="logo">UNIVERS FITNESS</div>
            24 rue du Faubourg · Paris 11e<br>01 84 90 20 18 · bonjour@UNIVERS FITNESS.club
        </div>
        <div class="liens">
            <a href="#">Instagram</a>
            <a href="/mentions-legales">Mentions légales</a>
            <a href="/contact">Contact</a>
        </div>
        <div>© <?= date('Y') ?> UNIVERS FITNESS</div>
    </div>
</footer>

<script>
    // Onglets du planning
    document.querySelectorAll('.jour').forEach(function (bouton) {
        bouton.addEventListener('click', function () {
            document.querySelectorAll('.jour, .liste-jour').forEach(function (el) { el.classList.remove('actif'); });
            bouton.classList.add('actif');
            document.getElementById('jour-' + bouton.dataset.jour).classList.add('actif');
        });
    });

    // FAQ : ouvrir / fermer une réponse
    document.querySelectorAll('.question').forEach(function (q) {
        q.addEventListener('click', function () {
            var rep = q.nextElementSibling;
            rep.classList.toggle('ouvert');
            q.querySelector('span').textContent = rep.classList.contains('ouvert') ? '–' : '+';
        });
    });
</script>
</body>
</html>