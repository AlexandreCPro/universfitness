// Quand on choisit une activité dans un formulaire de réservation, on pré-remplit sa durée et sa salle
// (si l'activité en a une). Confort seulement : le serveur revérifie tout (Reservation::errors).
// Le formulaire porte l'information dans data-defauts : {"4": {"duree": "1 h", "salle": 3}, ...}
document.querySelectorAll('form[data-defauts]').forEach(function (form) {
    var defauts;
    try { defauts = JSON.parse(form.dataset.defauts); } catch (e) { return; }
    var activite = form.querySelector('[name=idAct]');
    var duree = form.querySelector('[name=duree]');
    var salle = form.querySelector('[name=idSalle]');
    if (!activite) { return; }

    activite.addEventListener('change', function () {
        var d = defauts[activite.value];
        if (!d) { return; }
        if (d.duree && duree) { duree.value = d.duree; }
        if (d.salle && salle) { salle.value = String(d.salle); }
    });
});
