/*--------------------------------------------------------------------------
    ERABA : scripts du site public (jQuery 3.7 + Bootstrap 5.3 + Slick + Magnific Popup + Nice Select)

    Sommaire
    02- Menu mobile (accessible : Échap, focus, aria-expanded)
    03- Barre sticky et bouton « retour en haut » (un seul écouteur de défilement)
    04- Fonds d'image (.bg-img) avec texte alternatif conservé
    05- Accordéons
    06- Fenêtres flottantes (panier)
    07- Icônes animées au survol
    08- Barres de progression et étapes du parcours
    09- Carrousels Slick accessibles (pause, mouvement réduit, ARIA)
    10- Magnific Popup (vidéo, galerie) et Nice Select
--------------------------------------------------------------------------*/

$(function () {

    "use strict";

    var $win = $(window);
    var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /*==========  02- Menu mobile  ==========*/
    var $toggler = $('.navbar-toggler');
    var $menu = $('.navbar-collapse');

    function openMenu() {
        $menu.addClass('menu-opened');
        $toggler.attr('aria-expanded', 'true');
        $('body').addClass('menu-lock');
        $menu.find('.close-mobile-menu').trigger('focus');
    }
    function closeMenu(returnFocus) {
        $menu.removeClass('menu-opened');
        $toggler.attr('aria-expanded', 'false');
        $('body').removeClass('menu-lock');
        if (returnFocus) { $toggler.trigger('focus'); }
    }
    $toggler.on('click', openMenu);
    $('.close-mobile-menu').on('click', function () { closeMenu(true); });

    /*==========  06- Fenêtre flottante du panier (déclarée avant son utilisation par Échap)  ==========*/
    var $cartBtn = $('.action-btn-cart');
    var $cartPopup = $('.cart-minipopup');
    function closeCart(returnFocus) {
        if (!$cartPopup.hasClass('active')) { return; }
        $cartPopup.removeClass('active').addClass('inActive');
        $cartBtn.attr('aria-expanded', 'false');
        if (returnFocus) { $cartBtn.trigger('focus'); }
    }
    $cartBtn.attr({ 'aria-haspopup': 'true', 'aria-expanded': 'false' }).on('click', function (e) {
        e.preventDefault();
        var open = !$cartPopup.hasClass('active');
        $cartPopup.toggleClass('active', open).toggleClass('inActive', !open);
        $cartBtn.attr('aria-expanded', open ? 'true' : 'false');
    });
    $(document).on('mouseup', function (e) {
        if (!$cartPopup.is(e.target) && !$cartBtn.is(e.target) && $cartPopup.has(e.target).length === 0 && $cartBtn.has(e.target).length === 0) {
            closeCart(false);
        }
    });

    $(document).on('keydown', function (e) {
        if (e.key === 'Escape') {
            if ($menu.hasClass('menu-opened')) { closeMenu(true); }
            closeCart(true);
        }
    });
    // Un clic sur un lien de destination ferme le menu (les liens « # » des sous-menus restent ouverts)
    $menu.on('click', 'a[href]:not([href="#"]):not(.dropdown-toggle)', function () { closeMenu(false); });

    /*==========  03- Barre sticky + retour en haut  ==========*/
    var $stickyNavbar = $('.sticky-navbar');
    var $scrollTopBtn = $('#scrollTopBtn');
    var ticking = false;
    function onScroll() {
        var y = window.pageYOffset || document.documentElement.scrollTop;
        if (window.innerWidth >= 992) { $stickyNavbar.toggleClass('is-sticky', y > 150); }
        $scrollTopBtn.toggleClass('actived', y > 700);
        ticking = false;
    }
    window.addEventListener('scroll', function () {
        if (!ticking) { ticking = true; window.requestAnimationFrame(onScroll); }
    }, { passive: true });
    onScroll();
    $scrollTopBtn.on('click', function () {
        $('html, body').animate({ scrollTop: 0 }, reduceMotion ? 0 : 500);
    });

    /*==========  04- Fonds d'image (.bg-img)  ==========
       L'image du balisage est transformée en arrière-plan CSS du parent. Le titre est reporté sur le parent. */
    $('.bg-img').each(function () {
        var $img = $(this).children('img');
        var imgSrc = $img.attr('src');
        if (!imgSrc) { return; }
        var $parent = $(this).parent();
        $parent.css({
            'background-image': 'url(' + imgSrc + ')',
            'background-size': 'cover',
            'background-position': 'center'
        }).addClass('bg-img');
        if ($(this).hasClass('background-size-auto')) { $parent.addClass('background-size-auto'); }
        if ($img.attr('title') && !$parent.attr('title')) { $parent.attr('title', $img.attr('title')); }
        $(this).remove();
    });

    /*==========  05- Accordéons  ==========*/
    $('.accordion-header').on('click', function () {
        $(this).parent('.accordion-item').toggleClass('opened');
        $(this).parent('.accordion-item').siblings().removeClass('opened');
    });
    $('.accordion-title').on('click', function (e) { e.preventDefault(); });

    /*==========  07- Icônes animées au survol  ==========*/
    function toggleClassOnHover(element, className) {
        $(element).parent().hover(
            function () { $(element).addClass(className); },
            function () { $(element).removeClass(className); }
        );
    }
    toggleClassOnHover('.icon-arrow-right-up', 'rotate-right-45');
    toggleClassOnHover('.icon-arrow-left-up', 'rotate-left-45');

    /*==========  08- Barres de progression + étapes du parcours  ==========*/
    var $progress = $('.animated-Progressbars');
    var $steps = $('.work-process-text');
    if ($progress.length || $steps.length) {
        var progressDone = false;
        var checkSections = function () {
            var viewportTop = $win.scrollTop();
            if ($progress.length && !progressDone) {
                var skillsOffset = $progress.offset().top - 200;
                if (viewportTop > skillsOffset - 1 && viewportTop < skillsOffset + $win.outerHeight() - 1) {
                    $('.progress-bar').each(function () { $(this).width($(this).attr('aria-valuenow') + '%'); });
                    $('.progress-percentage').each(function () {
                        $(this).text($(this).parent('.progress-bar').attr('aria-valuenow') + '%');
                    });
                    progressDone = true;
                }
            }
            $steps.each(function () {
                var target = $(this).data('target');
                if ($(this).offset().top <= viewportTop) {
                    $('.work-process-banner').removeClass('active');
                    $('.work-process-banner[data-target="' + target + '"]').addClass('active');
                }
            });
        };
        var sectionsTicking = false;
        window.addEventListener('scroll', function () {
            if (!sectionsTicking) {
                sectionsTicking = true;
                window.requestAnimationFrame(function () { checkSections(); sectionsTicking = false; });
            }
        }, { passive: true });
    }

    /*==========  09- Carrousels Slick accessibles  ==========*/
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

    // Diaporama d'ouverture : tout de suite. Autres carrousels : à l'approche de la zone visible (400 px avant),
    // ce qui évite d'initialiser Slick pour des blocs que le visiteur n'atteindra peut-être jamais
    // (moins de travail pendant le chargement). Sans IntersectionObserver : initialisation immédiate.
    $('.slick-carousel').each(function () {
        var $slider = $(this);
        if ($slider.closest('.slider').length || !('IntersectionObserver' in window)) {
            initCarousel($slider);
            return;
        }
        var io = new IntersectionObserver(function (entries) {
            if (entries[0].isIntersecting) { io.disconnect(); initCarousel($slider); }
        }, { rootMargin: '400px 0px' });
        io.observe(this);
    });

    $('.slider-has-navs').slick({
        autoplay: false, slidesToScroll: 1, slidesToShow: 1, arrows: true, dots: false,
        asNavFor: '.slider-nav-thumbnails', prevArrow: arrowPrev, nextArrow: arrowNext
    });
    $('.slider-nav-thumbnails').slick({
        autoplay: false, slidesToShow: 2, slidesToScroll: 1, asNavFor: '.slider-has-navs',
        dots: true, focusOnSelect: true, variableWidth: true
    });
    $('.slider-has-navs, .slider-nav-thumbnails').each(function () { fixSlickA11y($(this)); watchSlickA11y($(this)); });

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

    // Changement de quantité dans le panier : envoi automatique du formulaire (remplace un gestionnaire en ligne)
    $(document).on('change', '[data-autosubmit]', function () { this.form.submit(); });

    $('select').niceSelect();
});
