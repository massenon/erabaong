/*--------------------------------------------------------------------------
    ERABA : extensions jQuery du site public (module « jq », chargé seulement par les pages qui en ont besoin)

    Contenu du module (voir scripts/build-front-assets.mjs) : jQuery 3.7.1, Nice Select, Slick, Magnific Popup
    et ce fichier. Il est chargé :
      - par une balise <script defer> dans les vues dont la liste, le carrousel ou la fenêtre est visible dès
        l'ouverture (layouts/partials/jq-assets.blade.php) ;
      - sinon à la demande par core.js (à l'approche d'un carrousel, après le chargement de la page).

    Sommaire
    09- Carrousels Slick accessibles (pause, mouvement réduit, ARIA) ; le diaporama d'accueil est natif (hero-slider.js)
    10- Magnific Popup (vidéo, galerie) et Nice Select
--------------------------------------------------------------------------*/
jQuery(function ($) {

    "use strict";

    var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // Corrige les rôles ARIA posés par Slick (listbox/option/tablist) qui n'ont pas de sens ici :
    // une diapositive est un groupe, les points sont de simples boutons, les diapositives masquées sont inertes.
    function fixSlickA11y($slider) {
        var $slides = $slider.find('.slick-slide:not(.slick-cloned)');
        var total = $slides.length;
        $slider.find('.slick-track').removeAttr('role').removeAttr('aria-label');
        $slider.find('.slick-slide').each(function () {
            var $s = $(this);
            $s.removeAttr('role').removeAttr('aria-describedby').removeAttr('aria-selected');
            if (!$s.hasClass('slick-cloned')) {
                var i = parseInt($s.attr('data-slick-index'), 10);
                if (!isNaN(i)) {
                    $s.attr({ role: 'group', 'aria-roledescription': 'diapositive', 'aria-label': (i + 1) + ' sur ' + total });
                }
            }
            // « inert » retire du clavier et des lecteurs d'écran les liens des diapositives hors champ
            $s.removeAttr('aria-hidden');
            if ($s.hasClass('slick-active')) { $s.removeAttr('inert'); } else { $s.attr('inert', ''); }
        });
        var $dots = $slider.find('.slick-dots');
        $dots.removeAttr('role').attr('aria-label', 'Choisir une diapositive');
        $dots.children('li').each(function (i) {
            var $li = $(this);
            $li.removeAttr('role').removeAttr('aria-hidden').removeAttr('aria-selected').removeAttr('aria-controls').removeAttr('id');
            var $b = $li.children('button');
            $b.removeAttr('role').removeAttr('aria-selected').removeAttr('aria-controls').removeAttr('id')
                .attr('aria-label', 'Aller à la diapositive ' + (i + 1));
            if ($li.hasClass('slick-active')) { $b.attr('aria-current', 'true'); } else { $b.removeAttr('aria-current'); }
        });
        $slider.find('.slick-prev, .slick-next').removeAttr('aria-label').removeAttr('role').removeAttr('data-role');
        var auto = ($slider.data('slick') || {}).autoplay === true;
        $slider.find('.slick-list').attr('aria-live', auto ? 'off' : 'polite');
    }

    // Bouton pause/lecture (WCAG 2.2.2) pour tout carrousel qui défile seul
    function addPauseButton($slider) {
        var paused = false;
        var $btn = $('<button type="button" class="carousel-pause" aria-pressed="false" aria-label="Mettre le diaporama en pause">' +
            '<span class="carousel-pause-icon" aria-hidden="true"></span></button>');
        $slider.parent().css('position', 'relative').append($btn);
        $btn.on('click', function () {
            paused = !paused;
            $slider.slick(paused ? 'slickPause' : 'slickPlay');
            $btn.attr('aria-pressed', paused ? 'true' : 'false')
                .attr('aria-label', paused ? 'Reprendre le défilement du diaporama' : 'Mettre le diaporama en pause')
                .toggleClass('is-paused', paused);
        });
    }

    // Flèches : le texte visible est celui du bouton (« label dans le nom », WCAG 2.5.3), masqué visuellement
    var arrowPrev = '<button type="button" class="slick-prev"><span class="visually-hidden">Diapositive précédente</span></button>';
    var arrowNext = '<button type="button" class="slick-next"><span class="visually-hidden">Diapositive suivante</span></button>';

    // Slick réécrit ses attributs ARIA à chaque changement de diapositive : un observateur réapplique la correction.
    function watchSlickA11y($slider) {
        if (!window.MutationObserver) { return; }
        var busy = false;
        var observer = new MutationObserver(function () {
            if (busy) { return; }
            busy = true;
            window.requestAnimationFrame(function () {
                fixSlickA11y($slider);
                observer.takeRecords(); // ignore les modifications que l'on vient de faire
                busy = false;
            });
        });
        observer.observe($slider[0], { subtree: true, childList: true, attributes: true,
            attributeFilter: ['role', 'aria-hidden', 'aria-selected', 'aria-controls', 'aria-describedby', 'class'] });
    }

    function initCarousel($slider) {
        var opts = $slider.data('slick') || {};
        var wantsAutoplay = opts.autoplay === true;
        $slider.on('init reInit afterChange', function () { fixSlickA11y($slider); });
        // Les options data-slick l'emportent sur celles passées à slick() : on les corrige à la source
        // pour respecter « prefers-reduced-motion » (pas de défilement automatique).
        if (reduceMotion) { $slider.data('slick', $.extend({}, opts, { autoplay: false })); }
        $slider.slick({ accessibility: true, pauseOnFocus: true, pauseOnHover: true, prevArrow: arrowPrev, nextArrow: arrowNext });
        if (wantsAutoplay && !reduceMotion) { addPauseButton($slider); }
        fixSlickA11y($slider);
        watchSlickA11y($slider);
    }

    // Carrousels : initialisés à l'approche de la zone visible (400 px avant), ce qui évite de travailler pour des
    // blocs que le visiteur n'atteindra peut-être jamais. Sans IntersectionObserver : initialisation immédiate.
    $('.slick-carousel').each(function () {
        var $slider = $(this);
        if (!('IntersectionObserver' in window)) { initCarousel($slider); return; }
        var io = new IntersectionObserver(function (entries) {
            if (entries[0].isIntersecting) { io.disconnect(); initCarousel($slider); }
        }, { rootMargin: '400px 0px' });
        io.observe(this);
    });

    if ($('.slider-has-navs, .slider-nav-thumbnails').length) {
        $('.slider-has-navs').slick({
            autoplay: false, slidesToScroll: 1, slidesToShow: 1, arrows: true, dots: false,
            asNavFor: '.slider-nav-thumbnails', prevArrow: arrowPrev, nextArrow: arrowNext
        });
        $('.slider-nav-thumbnails').slick({
            autoplay: false, slidesToShow: 2, slidesToScroll: 1, asNavFor: '.slider-has-navs',
            dots: true, focusOnSelect: true, variableWidth: true
        });
        $('.slider-has-navs, .slider-nav-thumbnails').each(function () { fixSlickA11y($(this)); watchSlickA11y($(this)); });
    }

    /*==========  10- Magnific Popup + Nice Select  ==========*/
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


    $('select').niceSelect();
});

// Prévient core.js : jQuery et ses extensions sont prêts
if (window.erabaJqLoaded) { window.erabaJqLoaded(); }
