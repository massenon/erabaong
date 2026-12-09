/*
 * ERABA : diaporama d'ouverture de l'accueil, en JavaScript natif (sans jQuery ni Slick).
 *
 * Pourquoi : avec Slick, l'image principale (LCP) était déplacée dans le DOM à l'initialisation, après le
 * chargement de tout le JavaScript, ce qui repoussait le « Largest Contentful Paint » de plusieurs secondes.
 * Ici, la première diapositive est affichée par le HTML et le CSS seuls ; ce script ne fait qu'ajouter
 * les flèches, les points, la pause et le défilement automatique, sans jamais déplacer les diapositives.
 *
 * Accessibilité : bouton pause (WCAG 2.2.2), pause au survol et au focus, défilement automatique coupé si
 * l'utilisateur demande moins de mouvement, point actif signalé par aria-current, flèches du clavier.
 */
(function () {
    'use strict';

    var root = document.querySelector('.hero-slider');
    if (!root) { return; }
    var slides = Array.prototype.slice.call(root.children).filter(function (el) { return el.classList.contains('slide-item'); });
    if (slides.length < 2) { return; }

    var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var delay = parseInt(root.getAttribute('data-hero-delay'), 10) || 3000;
    var autoplay = root.getAttribute('data-hero-autoplay') === 'true' && !reduce;
    var current = Math.max(0, slides.findIndex(function (s) { return s.classList.contains('is-active'); }));
    var timer = null;
    var paused = false;       // pause demandée par le visiteur (bouton)
    var hovering = false;     // survol ou focus dans le diaporama

    function el(tag, cls, html) {
        var e = document.createElement(tag);
        if (cls) { e.className = cls; }
        if (html) { e.innerHTML = html; }
        return e;
    }

    // Chaque diapositive est un groupe nommé ; seules les diapositives visibles sont dans l'ordre de lecture
    // (les autres sont en display:none, donc retirées du clavier et des lecteurs d'écran).
    slides.forEach(function (s, i) {
        s.setAttribute('role', 'group');
        s.setAttribute('aria-roledescription', 'diapositive');
        s.setAttribute('aria-label', (i + 1) + ' sur ' + slides.length);
    });
    root.setAttribute('aria-live', autoplay ? 'off' : 'polite');

    // Flèches (mêmes classes que Slick : le style existant s'applique)
    var prev = el('button', 'slick-arrow slick-prev', '<span class="visually-hidden">Diapositive précédente</span>');
    var next = el('button', 'slick-arrow slick-next', '<span class="visually-hidden">Diapositive suivante</span>');
    prev.type = next.type = 'button';
    root.appendChild(prev);
    root.appendChild(next);

    // Points
    var dots = el('ul', 'slick-dots');
    dots.setAttribute('aria-label', 'Choisir une diapositive');
    var dotButtons = slides.map(function (s, i) {
        var li = el('li');
        var b = el('button');
        b.type = 'button';
        b.setAttribute('aria-label', 'Aller à la diapositive ' + (i + 1));
        b.textContent = String(i + 1);
        b.addEventListener('click', function () { go(i, true); });
        li.appendChild(b);
        dots.appendChild(li);
        return li;
    });
    root.appendChild(dots);

    function paintDots() {
        dotButtons.forEach(function (li, i) {
            var on = i === current;
            li.classList.toggle('slick-active', on);
            if (on) { li.firstChild.setAttribute('aria-current', 'true'); } else { li.firstChild.removeAttribute('aria-current'); }
        });
    }

    // L'image d'une diapositive masquée est chargée à la demande : on la demande un peu avant d'en avoir besoin,
    // et on n'affiche la diapositive qu'une fois son image arrivée (sinon le fondu se ferait sur du vide).
    function imageOf(slide) { return slide.querySelector('img'); }
    function prepare(i) {
        var img = imageOf(slides[(i + slides.length) % slides.length]);
        if (img && img.loading === 'lazy') { img.loading = 'eager'; }
    }
    function whenLoaded(slide, cb) {
        var img = imageOf(slide);
        if (!img || (img.complete && img.naturalWidth > 0)) { cb(); return; }
        img.loading = 'eager';
        var done = false;
        function fin() { if (!done) { done = true; cb(); } }
        img.addEventListener('load', fin, { once: true });
        img.addEventListener('error', fin, { once: true });
        window.setTimeout(fin, 2500); // réseau très lent : on affiche quand même
    }

    var switching = false;
    function go(i, fromUser) {
        i = (i + slides.length) % slides.length;
        if (i === current || switching) { return; }
        switching = true;
        whenLoaded(slides[i], function () {
            var from = slides[current], to = slides[i];
            to.classList.add('is-entering');      // visible mais transparente…
            void to.offsetWidth;                  // …puis fondu enchaîné au tour suivant
            to.classList.add('is-active');
            to.classList.remove('is-entering');
            from.classList.remove('is-active');
            from.classList.add('is-leaving');
            window.setTimeout(function () { from.classList.remove('is-leaving'); }, reduce ? 0 : 750);
            current = i;
            paintDots();
            prepare(current + 1);
            switching = false;
            if (fromUser) { restart(); }
        });
    }

    function stop() { if (timer) { window.clearInterval(timer); timer = null; } }
    function start() {
        stop();
        if (autoplay && !paused && !hovering && !document.hidden) {
            timer = window.setInterval(function () { go(current + 1); }, delay);
        }
    }
    function restart() { start(); }

    prev.addEventListener('click', function () { go(current - 1, true); });
    next.addEventListener('click', function () { go(current + 1, true); });

    // Pause au survol et au focus (comme Slick pauseOnHover / pauseOnFocus)
    root.addEventListener('mouseenter', function () { hovering = true; stop(); });
    root.addEventListener('mouseleave', function () { hovering = false; start(); });
    root.addEventListener('focusin', function () { hovering = true; stop(); });
    root.addEventListener('focusout', function (e) {
        if (!root.contains(e.relatedTarget)) { hovering = false; start(); }
    });
    document.addEventListener('visibilitychange', start);

    // Clavier : flèches gauche/droite quand le focus est dans le diaporama
    root.addEventListener('keydown', function (e) {
        if (e.key === 'ArrowLeft') { go(current - 1, true); }
        else if (e.key === 'ArrowRight') { go(current + 1, true); }
    });

    // Balayage tactile
    var x0 = null;
    root.addEventListener('touchstart', function (e) { x0 = e.touches[0].clientX; }, { passive: true });
    root.addEventListener('touchend', function (e) {
        if (x0 === null) { return; }
        var dx = e.changedTouches[0].clientX - x0;
        x0 = null;
        if (Math.abs(dx) > 50) { go(current + (dx < 0 ? 1 : -1), true); }
    }, { passive: true });

    // Bouton pause / lecture (WCAG 2.2.2) : seulement si le diaporama défile seul
    if (autoplay) {
        var btn = el('button', 'carousel-pause', '<span class="carousel-pause-icon" aria-hidden="true"></span>');
        btn.type = 'button';
        btn.setAttribute('aria-pressed', 'false');
        btn.setAttribute('aria-label', 'Mettre le diaporama en pause');
        btn.addEventListener('click', function () {
            paused = !paused;
            btn.setAttribute('aria-pressed', paused ? 'true' : 'false');
            btn.setAttribute('aria-label', paused ? 'Reprendre le défilement du diaporama' : 'Mettre le diaporama en pause');
            btn.classList.toggle('is-paused', paused);
            root.setAttribute('aria-live', paused ? 'polite' : 'off');
            start();
        });
        var host = root.parentNode;
        // (.slider est positionné par le CSS : aucune lecture de style ici, qui forcerait un calcul de mise en page)
        host.appendChild(btn);
    }

    paintDots();

    // La 2e image est demandée quelques secondes après le chargement de la page : elle ne concurrence plus l'image
    // principale (LCP). Les suivantes sont demandées une à une, à chaque changement de diapositive.
    function afterLoad() { window.setTimeout(function () { prepare(current + 1); }, 2500); }
    if (document.readyState === 'complete') { afterLoad(); } else { window.addEventListener('load', afterLoad); }

    start();
})();
