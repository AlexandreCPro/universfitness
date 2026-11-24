$(function () {
    // Calendrier jQuery UI en français, format JJ-MM-AAAA (converti en AAAA-MM-JJ par le modèle)
    $.datepicker.setDefaults({
        dateFormat: 'dd-mm-yy',
        firstDay: 1,
        changeMonth: true,
        changeYear: true,
        yearRange: '1950:2100',
        closeText: 'Fermer',
        prevText: 'Précédent',
        nextText: 'Suivant',
        currentText: "Aujourd'hui",
        monthNames: ['Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'],
        monthNamesShort: ['Janv.', 'Févr.', 'Mars', 'Avr.', 'Mai', 'Juin', 'Juil.', 'Août', 'Sept.', 'Oct.', 'Nov.', 'Déc.'],
        dayNames: ['Dimanche', 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'],
        dayNamesShort: ['Dim.', 'Lun.', 'Mar.', 'Mer.', 'Jeu.', 'Ven.', 'Sam.'],
        dayNamesMin: ['D', 'L', 'M', 'M', 'J', 'V', 'S'],
        weekHeader: 'Sem.'
    });

    // Tous les champs avec class="datepicker" ouvrent le calendrier
    $('.datepicker').datepicker();
});
