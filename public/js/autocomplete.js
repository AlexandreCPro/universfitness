// Autocomplétion RÉUTILISABLE (même principe que l'exemple du prof : attente avant d'appeler le serveur,
// annulation de l'ancienne requête, liste cliquable). Elle sert pour les communes, les adhérents, etc.
//
// HTML attendu (généré par champAutocomplete() en PHP) :
//   <div class="recherche-auto" data-url="..." data-min="3" data-cible="idHidden" data-message="idMessage"> <input type="text"> <div class="resultats"> </div>
// Le serveur renvoie du JSON : [{ "id": ..., "libelle": "...", "detail": "..." }]
(function () {
    document.querySelectorAll('.recherche-auto').forEach(initialiser);

    function initialiser(zone) {
        const champ   = zone.querySelector('input[type="text"]');
        const liste   = zone.querySelector('.resultats');
        const cible   = document.getElementById(zone.dataset.cible);   // champ caché : c'est lui qui part au serveur
        const message = document.getElementById(zone.dataset.message);
        const url     = zone.dataset.url;
        const MIN     = parseInt(zone.dataset.min, 10) || 3; // nombre de lettres avant de lancer la recherche

        let timer;
        let controleur;
        let derniereRecherche = 0;
        let choix = -1; // élément surligné au clavier

        function fermerListe() {
            liste.replaceChildren();
            liste.hidden = true;
            champ.setAttribute('aria-expanded', 'false');
            choix = -1;
        }

        function selectionner(element) {
            champ.value = element.libelle;
            cible.value = element.id;
            message.textContent = 'Sélectionné.';
            fermerListe();
        }

        function surligner(index) {
            const items = Array.from(liste.children);
            if (items.length === 0) return;

            choix = (index + items.length) % items.length;
            items.forEach((item, i) => item.classList.toggle('actif', i === choix));
            items[choix].scrollIntoView({ block: 'nearest' });
        }

        champ.addEventListener('input', () => {
            clearTimeout(timer);
            const numero = ++derniereRecherche;

            if (controleur) {
                controleur.abort();
                controleur = null;
            }

            // La sélection précédente n'est plus valide dès qu'on retape.
            cible.value = '';
            fermerListe();

            const texte = champ.value.trim();

            if (texte.length < MIN) {
                message.textContent = texte.length === 0 ? '' : 'Tape encore ' + (MIN - texte.length) + ' lettre(s)…';
                return;
            }

            message.textContent = 'Recherche en cours…';

            timer = setTimeout(async () => {
                const c = new AbortController();
                controleur = c;

                try {
                    const reponse = await fetch(url + '?q=' + encodeURIComponent(texte), { signal: c.signal });
                    if (!reponse.ok) {
                        throw new Error('Erreur HTTP');
                    }

                    const resultats = await reponse.json();

                    // Ignore les réponses d'une ancienne recherche.
                    if (numero !== derniereRecherche) return;

                    if (resultats.length === 0) {
                        message.textContent = 'Aucun résultat.';
                        return;
                    }

                    message.textContent = '';

                    resultats.forEach(element => {
                        const item = document.createElement('div');
                        item.className = 'item';
                        item.setAttribute('role', 'option');

                        // textContent (et pas innerHTML) : le texte reçu ne peut pas injecter de HTML
                        const titre = document.createElement('div');
                        titre.textContent = element.libelle;

                        const detail = document.createElement('div');
                        detail.className = 'ville';
                        detail.textContent = element.detail;

                        item.append(titre, detail);
                        item.addEventListener('click', () => selectionner(element));
                        liste.appendChild(item);
                    });

                    liste.hidden = false;
                    champ.setAttribute('aria-expanded', 'true');
                } catch (e) {
                    if (e.name !== 'AbortError' && numero === derniereRecherche) {
                        message.textContent = 'Erreur lors de la recherche.';
                    }
                }
            }, 300);
        });

        // Navigation au clavier : flèches, Entrée pour choisir, Échap pour fermer
        champ.addEventListener('keydown', event => {
            if (event.key === 'ArrowDown') {
                event.preventDefault();
                surligner(choix + 1);
            } else if (event.key === 'ArrowUp') {
                event.preventDefault();
                surligner(choix <= 0 ? liste.children.length - 1 : choix - 1);
            } else if (event.key === 'Enter' && choix >= 0) {
                event.preventDefault(); // ne pas envoyer le formulaire
                liste.children[choix].click();
            } else if (event.key === 'Escape') {
                fermerListe();
            }
        });

        // Du texte tapé sans avoir choisi dans la liste : on prévient avant l'envoi
        champ.form.addEventListener('submit', event => {
            if (champ.value.trim() !== '' && cible.value === '') {
                event.preventDefault();
                message.textContent = 'Choisis dans la liste proposée.';
                champ.focus();
            }
        });

        document.addEventListener('click', event => {
            if (!event.target.closest('.recherche-auto') || event.target.closest('.recherche-auto') !== zone) {
                fermerListe();
            }
        });
    }
})();
