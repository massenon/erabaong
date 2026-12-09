/*--------------------------------------------------------------------------
    ERABA : scripts de base du site public, en JavaScript natif (sans jQuery ni Bootstrap JS)

    Sommaire
    01- Chargement à la demande du module jQuery (carrousels Slick, fenêtres Magnific Popup, listes Nice Select)
    02- Menu mobile (accessible : Échap, focus, aria-expanded)
    03- Menus déroulants et volets repliables (remplacent Bootstrap « dropdown » et « collapse »)
    04- Barre collante et bouton « retour en haut » (un seul écouteur de défilement)
    05- Accordéons
    06- Fenêtre flottante du panier
    07- Icônes animées au survol
    08- Barres de progression et étapes du parcours
    09- Changement de quantité du panier

    Pourquoi sans jQuery : le bundle principal passait de nombreuses ms à s'exécuter sur mobile avant
    la première peinture. jQuery, Slick, Magnific Popup et Nice Select ne sont chargés (module « jq »)
    que par les pages qui en ont besoin, ou à l'approche d'un carrousel.
--------------------------------------------------------------------------*/
(function () {
    'use strict';

    var doc = document;
    var reduceMotion = !!(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);

    // Dossier des scripts : le bundle principal et le module jq vivent côte à côte.
    var self = doc.currentScript;
    var base = (self && self.src) ? self.src.replace(/[^\/]*$/, '') : '/assets/js/';
    var version = (self && self.src && self.src.split('?')[1]) || '';

    // Classe posée une fois la page chargée : le CSS s'en sert pour différer les images purement décoratives
    // (texture du diaporama) afin qu'elles ne concurrencent pas l'image principale.
    if (doc.readyState === 'complete') { doc.documentElement.classList.add('is-loaded'); }
    else { window.addEventListener('load', function () { doc.documentElement.classList.add('is-loaded'); }); }

    function $$(sel, ctx) { return Array.prototype.slice.call((ctx || doc).querySelectorAll(sel)); }
    function on(el, type, fn, opts) { if (el) { el.addEventListener(type, fn, opts); } }
    function ready(fn) {
        if (doc.readyState === 'loading') { doc.addEventListener('DOMContentLoaded', fn); } else { fn(); }
    }

    /*==========  01- Module jQuery à la demande  ==========*/
    var jqState = null; // null : pas demandé ; sinon { ready, cbs }
    window.erabaWithJq = function (fn) {
        if (window.erabaJqReady) { fn(); return; }
        if (!jqState) {
            jqState = { cbs: [] };
            // Les pages qui déclarent le module par une balise <script defer> le reçoivent déjà : on ne le recharge pas.
            if (!$$('script[src*="/jq.min.js"]').length) {
                var el = doc.createElement('script');
                el.src = base + 'jq.min.js' + (version ? '?' + version : '');
                el.onerror = function () { jqState.cbs.length = 0; }; // le site reste utilisable sans ces extensions
                doc.head.appendChild(el);
            }
        }
        jqState.cbs.push(fn);
    };
    // Appelé par jq.min.js quand tout est prêt
    window.erabaJqLoaded = function () {
        window.erabaJqReady = true;
        if (jqState) { jqState.cbs.splice(0).forEach(function (f) { f(); }); }
    };

    ready(function () {
        // Le module jq (≈ 150 Ko) n'est chargé que lorsqu'un de ses éléments (liste Nice Select, fenêtre Magnific Popup,
        // carrousel Slick) approche de l'écran, ou à la première interaction de l'utilisateur : une page qui n'en montre
        // aucun au chargement ne l'exécute pas, ce qui préserve le temps de blocage du fil principal.
        var targets = $$('select, .popup-video, .popup-gallery-item, .slider-has-navs, .slider-nav-thumbnails, .slick-carousel');
        if (!targets.length) { return; }
        var started = false;
        function start() {
            if (started) { return; }
            started = true;
            if (io) { io.disconnect(); }
            ['pointerdown', 'keydown', 'touchstart'].forEach(function (t) { window.removeEventListener(t, start); });
            window.erabaWithJq(function () {});
        }
        var io = null;
        if (!('IntersectionObserver' in window)) { start(); return; }
        io = new IntersectionObserver(function (entries) {
            if (entries.some(function (e) { return e.isIntersecting; })) { start(); }
        }, { rootMargin: '300px 0px' });
        targets.forEach(function (t) { io.observe(t); });
        ['pointerdown', 'keydown', 'touchstart'].forEach(function (t) { window.addEventListener(t, start, { passive: true, once: true }); });
    });

    /*==========  02- Menu mobile  ==========*/
    var toggler = doc.querySelector('.navbar-toggler');
    var menu = doc.querySelector('.navbar-collapse');
    var body = doc.body;

    function openMenu() {
        if (!menu) { return; }
        menu.classList.add('menu-opened');
        if (toggler) { toggler.setAttribute('aria-expanded', 'true'); }
        body.classList.add('menu-lock');
        var close = menu.querySelector('.close-mobile-menu');
        if (close) { close.focus(); }
    }
    function closeMenu(returnFocus) {
        if (!menu) { return; }
        menu.classList.remove('menu-opened');
        if (toggler) { toggler.setAttribute('aria-expanded', 'false'); }
        body.classList.remove('menu-lock');
        if (returnFocus && toggler) { toggler.focus(); }
    }
    on(toggler, 'click', openMenu);
    $$('.close-mobile-menu').forEach(function (b) { on(b, 'click', function () { closeMenu(true); }); });
    // Un clic sur un lien de destination ferme le menu (les liens « # » des sous-menus restent ouverts)
    on(menu, 'click', function (e) {
        var a = e.target.closest && e.target.closest('a[href]:not([href="#"]):not(.dropdown-toggle)');
        if (a && menu.contains(a)) { closeMenu(false); }
    });

    /*==========  03- Menus déroulants et volets repliables  ==========
       Sur ordinateur les sous-menus s'ouvrent au survol (CSS). Le clic ouvre ou ferme le sous-menu : indispensable
       dans le menu mobile. Comme Bootstrap : un seul sous-menu ouvert par niveau, fermeture par clic extérieur et Échap. */
    function menuOf(toggle) {
        var m = toggle.nextElementSibling;
        while (m && !m.classList.contains('dropdown-menu')) { m = m.nextElementSibling; }
        return m;
    }
    function setDropdown(toggle, open) {
        var m = menuOf(toggle);
        if (!m) { return; }
        toggle.classList.toggle('show', open);
        m.classList.toggle('show', open);
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    }
    function closeDropdowns(except) {
        $$('[data-bs-toggle="dropdown"].show').forEach(function (t) {
            var m = menuOf(t);
            // On ne ferme pas les menus parents de celui qu'on ouvre
            if (except && m && m.contains(except)) { return; }
            if (t !== except) { setDropdown(t, false); }
        });
    }

    // Volets (accordéons « data-bs-toggle=collapse »), avec le même enchaînement de classes que Bootstrap
    function collapseTo(panel, show) {
        if (!panel || panel.classList.contains('collapsing')) { return; }
        var isShown = panel.classList.contains('show');
        if (isShown === show) { return; }
        var triggers = $$('[data-bs-toggle="collapse"][data-bs-target="#' + panel.id + '"], [data-bs-toggle="collapse"][href="#' + panel.id + '"]');
        triggers.forEach(function (t) {
            t.classList.toggle('collapsed', !show);
            t.setAttribute('aria-expanded', show ? 'true' : 'false');
        });
        if (reduceMotion) { panel.classList.toggle('show', show); return; }
        panel.classList.remove('collapse');
        panel.classList.add('collapsing');
        if (show) {
            panel.style.height = '0px';
            void panel.offsetHeight;
            panel.style.height = panel.scrollHeight + 'px';
        } else {
            panel.style.height = panel.getBoundingClientRect().height + 'px';
            void panel.offsetHeight;
            panel.style.height = '0px';
        }
        var finish = function () {
            panel.removeEventListener('transitionend', finish);
            panel.classList.remove('collapsing');
            panel.classList.add('collapse');
            panel.classList.toggle('show', show);
            panel.style.height = '';
        };
        panel.addEventListener('transitionend', finish);
        window.setTimeout(finish, 450); // filet de sécurité si la transition ne se déclenche pas
    }

    on(doc, 'click', function (e) {
        var t = e.target.closest && e.target.closest('[data-bs-toggle]');
        if (t) {
            var kind = t.getAttribute('data-bs-toggle');
            if (kind === 'dropdown') {
                e.preventDefault();
                var willOpen = !t.classList.contains('show');
                closeDropdowns(t);
                setDropdown(t, willOpen);
                return;
            }
            if (kind === 'collapse') {
                e.preventDefault();
                var sel = t.getAttribute('data-bs-target') || t.getAttribute('href');
                var panel = sel && doc.querySelector(sel);
                if (!panel) { return; }
                var open = !panel.classList.contains('show');
                var parentSel = panel.getAttribute('data-bs-parent');
                if (open && parentSel) {
                    $$('.collapse.show', doc.querySelector(parentSel)).forEach(function (p) {
                        if (p !== panel && p.getAttribute('data-bs-parent') === parentSel) { collapseTo(p, false); }
                    });
                }
                collapseTo(panel, open);
                return;
            }
        }
        // Clic ailleurs : ferme les sous-menus ouverts
        if (!(e.target.closest && e.target.closest('.dropdown-menu'))) { closeDropdowns(null); }
    });

    /*==========  06- Fenêtre flottante du panier (déclarée avant son utilisation par Échap)  ==========*/
    var cartBtn = doc.querySelector('.action-btn-cart');
    var cartPopup = doc.querySelector('.cart-minipopup');
    function closeCart(returnFocus) {
        if (!cartPopup || !cartPopup.classList.contains('active')) { return; }
        cartPopup.classList.remove('active');
        cartPopup.classList.add('inActive');
        if (cartBtn) { cartBtn.setAttribute('aria-expanded', 'false'); }
        if (returnFocus && cartBtn) { cartBtn.focus(); }
    }
    if (cartBtn) {
        cartBtn.setAttribute('aria-haspopup', 'true');
        cartBtn.setAttribute('aria-expanded', 'false');
        on(cartBtn, 'click', function (e) {
            e.preventDefault();
            var open = !(cartPopup && cartPopup.classList.contains('active'));
            if (cartPopup) { cartPopup.classList.toggle('active', open); cartPopup.classList.toggle('inActive', !open); }
            cartBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    }
    on(doc, 'mouseup', function (e) {
        if (!cartPopup) { return; }
        if (!cartPopup.contains(e.target) && !(cartBtn && cartBtn.contains(e.target))) { closeCart(false); }
    });

    on(doc, 'keydown', function (e) {
        if (e.key === 'Escape') {
            if (menu && menu.classList.contains('menu-opened')) { closeMenu(true); }
            var openToggle = doc.querySelector('[data-bs-toggle="dropdown"].show');
            closeDropdowns(null);
            if (openToggle && !(menu && menu.classList.contains('menu-opened'))) { openToggle.focus(); }
            closeCart(true);
        }
    });

    /*==========  04- Barre collante + retour en haut  ==========*/
    var sticky = doc.querySelector('.sticky-navbar');
    var topBtn = doc.getElementById('scrollTopBtn');
    var ticking = false;
    function onScroll() {
        var y = window.pageYOffset;
        if (sticky && window.innerWidth >= 992) { sticky.classList.toggle('is-sticky', y > 150); }
        if (topBtn) { topBtn.classList.toggle('actived', y > 700); }
        ticking = false;
    }
    window.addEventListener('scroll', function () {
        if (!ticking) { ticking = true; window.requestAnimationFrame(onScroll); }
    }, { passive: true });
    // Pas d'appel initial : lire la position de défilement forcerait un calcul de mise en page pendant le chargement ;
    // le navigateur envoie un événement « scroll » quand il restaure une position.

    on(topBtn, 'click', function () {
        window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' });
    });

    /*==========  05- Accordéons  ==========*/
    $$('.accordion-header').forEach(function (h) {
        on(h, 'click', function () {
            var item = h.parentElement;
            if (!item || !item.classList.contains('accordion-item')) { return; }
            item.classList.toggle('opened');
            if (item.parentElement) {
                Array.prototype.forEach.call(item.parentElement.children, function (s) { if (s !== item) { s.classList.remove('opened'); } });
            }
        });
    });
    $$('.accordion-title').forEach(function (a) { on(a, 'click', function (e) { e.preventDefault(); }); });

    /*==========  07- Icônes animées au survol  ==========*/
    function rotateOnHover(selector, cls) {
        $$(selector).forEach(function (icon) {
            var p = icon.parentElement;
            if (!p) { return; }
            on(p, 'mouseenter', function () { icon.classList.add(cls); });
            on(p, 'mouseleave', function () { icon.classList.remove(cls); });
        });
    }
    rotateOnHover('.icon-arrow-right-up', 'rotate-right-45');
    rotateOnHover('.icon-arrow-left-up', 'rotate-left-45');

    /*==========  08- Barres de progression + étapes du parcours  ==========*/
    var progress = doc.querySelector('.animated-Progressbars');
    var steps = $$('.work-process-text');
    if (progress || steps.length) {
        var progressDone = false;
        var top = function (el) { return el.getBoundingClientRect().top + (window.pageYOffset || doc.documentElement.scrollTop); };
        var check = function () {
            var viewportTop = window.pageYOffset || doc.documentElement.scrollTop;
            if (progress && !progressDone) {
                var skillsOffset = top(progress) - 200;
                if (viewportTop > skillsOffset - 1 && viewportTop < skillsOffset + window.innerHeight - 1) {
                    $$('.progress-bar').forEach(function (bar) { bar.style.width = bar.getAttribute('aria-valuenow') + '%'; });
                    $$('.progress-percentage').forEach(function (p) {
                        var bar = p.closest('.progress-bar');
                        if (bar) { p.textContent = bar.getAttribute('aria-valuenow') + '%'; }
                    });
                    progressDone = true;
                }
            }
            steps.forEach(function (s) {
                if (top(s) <= viewportTop) {
                    var target = s.getAttribute('data-target');
                    $$('.work-process-banner').forEach(function (b) { b.classList.remove('active'); });
                    $$('.work-process-banner[data-target="' + target + '"]').forEach(function (b) { b.classList.add('active'); });
                }
            });
        };
        var ticking2 = false;
        window.addEventListener('scroll', function () {
            if (!ticking2) { ticking2 = true; window.requestAnimationFrame(function () { check(); ticking2 = false; }); }
        }, { passive: true });
    }

    /*==========  09- Quantité du panier : envoi automatique du formulaire  ==========*/
    on(doc, 'change', function (e) {
        var t = e.target;
        if (t && t.hasAttribute && t.hasAttribute('data-autosubmit') && t.form) { t.form.submit(); }
    });
})();
