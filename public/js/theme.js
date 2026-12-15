// Thème clair / sombre des pages publiques (accueil, connexion).
// Sombre par défaut. Le choix est gardé dans le navigateur (localStorage) : aucune donnée n'est envoyée au serveur.
// Ce script est chargé dans <head> : on applique le thème AVANT l'affichage de la page, pour éviter un flash blanc.
(function () {
    var racine = document.documentElement;
    var theme = 'dark';
    try { if (localStorage.getItem('theme') === 'light') { theme = 'light'; } } catch (e) { /* stockage bloqué : on reste en sombre */ }
    if (theme === 'light') { racine.setAttribute('data-theme', 'light'); }

    document.addEventListener('DOMContentLoaded', function () {
        var bouton = document.getElementById('theme-switch');
        if (!bouton) { return; }

        function afficher() {
            var clair = racine.getAttribute('data-theme') === 'light';
            bouton.setAttribute('aria-checked', clair ? 'true' : 'false');
            bouton.setAttribute('aria-label', clair ? 'Passer en mode sombre' : 'Passer en mode clair');
        }
        afficher();

        bouton.addEventListener('click', function () {
            var clair = racine.getAttribute('data-theme') === 'light';
            if (clair) { racine.removeAttribute('data-theme'); } else { racine.setAttribute('data-theme', 'light'); }
            try { localStorage.setItem('theme', clair ? 'dark' : 'light'); } catch (e) { /* tant pis, ce ne sera pas mémorisé */ }
            afficher();
        });
    });
})();
