/**
 * Ajoute une icône « œil » à droite de chaque champ mot de passe :
 * un clic affiche le mot de passe en clair, un second clic le recache.
 * Aucun changement dans les formulaires : le script enveloppe les <input type="password"> existants.
 */
(function () {
    var OEIL = '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg>';
    var OEIL_BARRE = '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 19c-7 0-11-7-11-7a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 7 11 7a18.5 18.5 0 0 1-2.16 3.19M14.12 14.12a3 3 0 1 1-4.24-4.24"/><path d="M1 1l22 22"/></svg>';

    var style = document.createElement('style');
    style.textContent =
        '.champ-mdp{position:relative;display:block}' +
        '.champ-mdp input{padding-right:46px !important}' +
        '.champ-mdp .btn-oeil{position:absolute;top:0;right:0;bottom:0;width:44px;display:flex;align-items:center;justify-content:center;' +
        'background:none;border:0;padding:0;cursor:pointer;opacity:.6;transition:opacity .15s}' +
        '.champ-mdp .btn-oeil:hover,.champ-mdp .btn-oeil:focus-visible{opacity:1}' +
        '.champ-mdp .btn-oeil:focus-visible{outline:2px solid currentColor;outline-offset:-4px;border-radius:4px}';
    document.head.appendChild(style);

    function equiper(input) {
        if (input.dataset.oeil) { return; }
        input.dataset.oeil = '1';

        var enveloppe = document.createElement('span');
        enveloppe.className = 'champ-mdp';
        input.parentNode.insertBefore(enveloppe, input);
        enveloppe.appendChild(input);

        var bouton = document.createElement('button');
        bouton.type = 'button';                       // ne soumet jamais le formulaire
        bouton.className = 'btn-oeil';
        bouton.style.color = getComputedStyle(input).color;
        bouton.innerHTML = OEIL;
        enveloppe.appendChild(bouton);

        function majEtat(visible) {
            input.type = visible ? 'text' : 'password';
            bouton.innerHTML = visible ? OEIL_BARRE : OEIL;
            bouton.setAttribute('aria-pressed', visible ? 'true' : 'false');
            bouton.setAttribute('aria-label', visible ? 'Masquer le mot de passe' : 'Afficher le mot de passe');
            bouton.title = visible ? 'Masquer le mot de passe' : 'Afficher le mot de passe';
        }
        majEtat(false);

        bouton.addEventListener('click', function () {
            majEtat(input.type === 'password');
            input.focus();
        });
        // Par sécurité, on recache le mot de passe quand le formulaire part
        if (input.form) {
            input.form.addEventListener('submit', function () { majEtat(false); });
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('input[type="password"]').forEach(equiper);
    });
})();
