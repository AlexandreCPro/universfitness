// Autocomplétion des communes : même principe que l'exemple du prof
// (attente avant d'appeler le serveur, annulation de l'ancienne requête, liste cliquable).
(function () {
    const zone = document.querySelector('.recherche-commune');
    if (!zone) return;


    const champ     = zone.querySelector('input[type="text"]');
    const liste     = zone.querySelector('.resultats');
    const codeInsee = document.getElementById('codeInsee');
    const message   = document.getElementById('messageCommune');
    const url       = zone.dataset.url;
    const MIN       = 3; // nombre de lettres avant de lancer la recherche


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


    function selectionner(commune) {
        champ.value = commune.nom + ' (' + commune.cp + ')';
        codeInsee.value = commune.code; // c'est ce code qui est envoyé au formulaire
        message.textContent = 'Commune sélectionnée.';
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
        codeInsee.value = '';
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

                const communes = await reponse.json();

                // Ignore les réponses d'une ancienne recherche.
                if (numero !== derniereRecherche) return;

                if (communes.length === 0) {
                    message.textContent = 'Aucune commune trouvée.';
                    return;
                }

                message.textContent = '';

                communes.forEach(commune => {
                    const item = document.createElement('div');
                    item.className = 'item';
                    item.setAttribute('role', 'option');


                    // textContent (et pas innerHTML) : le texte reçu ne peut pas injecter de HTML
                    const nom = document.createElement('div');
                    nom.textContent = commune.nom;

                    const detail = document.createElement('div');
                    detail.className = 'ville';
                    detail.textContent = commune.cp + ' · ' + commune.dep + ' (' + commune.depCode + ')';

                    item.append(nom, detail);
                    item.addEventListener('click', () => selectionner(commune));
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
        if (champ.value.trim() !== '' && codeInsee.value === '') {
            event.preventDefault();
            message.textContent = 'Choisis la commune dans la liste proposée.';
            champ.focus();
        }
    });


    document.addEventListener('click', event => {
        if (!event.target.closest('.recherche-commune')) {
            fermerListe();
        }
    });
})();
