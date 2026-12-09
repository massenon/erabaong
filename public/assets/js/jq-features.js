/*--------------------------------------------------------------------------
    ERABA : extensions jQuery du site public (module « jq », chargé seulement par les pages qui en ont besoin)

    Contenu du module (voir scripts/build-front-assets.mjs) : jQuery 3.7.1, Magnific Popup et ce fichier.
    Il est chargé à la demande par core.js : à l'approche d'une fenêtre d'images ou de vidéos, ou à la première
    interaction. Les carrousels (core.js) et les listes déroulantes (HTML natif) n'en ont plus besoin.

    Sommaire
    10- Magnific Popup (vidéo, galerie)
--------------------------------------------------------------------------*/
jQuery(function ($) {

    "use strict";

    /*==========  10- Magnific Popup  ==========*/
    $('.popup-video').magnificPopup({
        mainClass: 'mfp-fade',
        removalDelay: 0,
        preloader: false,
        fixedContentPos: false,
        type: 'iframe',
        iframe: {
            markup: '<div class="mfp-iframe-scaler">' +
                '<button type="button" class="mfp-close" aria-label="Fermer la vidéo"></button>' +
                '<iframe class="mfp-iframe" title="Lecteur vidéo" frameborder="0" allowfullscreen></iframe>' +
                '</div>',
            patterns: {
                youtube: { index: 'youtube.com/', id: 'v=', src: '//www.youtube.com/embed/%id%?autoplay=1' }
            },
            srcAction: 'iframe_src'
        }
    });
    $('.popup-gallery-item').magnificPopup({
        type: 'image',
        tLoading: 'Chargement de l\'image %curr%…',
        tClose: 'Fermer (Échap)',
        mainClass: 'mfp-img-mobile',
        gallery: {
            enabled: true,
            navigateByImgClick: true,
            preload: [0, 1],
            tPrev: 'Précédente',
            tNext: 'Suivante',
            tCounter: '%curr% sur %total%'
        },
        image: {
            tError: '<a href="%url%">L\'image %curr%</a> est introuvable.'
        }
    });

});

// Prévient core.js : jQuery et ses extensions sont prêts
if (window.erabaJqLoaded) { window.erabaJqLoaded(); }
