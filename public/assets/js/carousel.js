/*--------------------------------------------------------------------------
    ERABA : carrousels du site public, en JavaScript natif (remplacent Slick et jQuery)

    Chargé (defer) par les seules pages qui ont un bloc .slick-carousel : accueil, mission, témoignages, visite.
    Même balisage et mêmes classes que Slick (.slick-list, .slick-track, .slick-slide, .slick-active, .slick-dots,
    .slick-prev/.slick-next) : les feuilles de style restent valables. Options lues dans data-slick :
    slidesToShow, responsive, arrows, dots, autoplay, autoplaySpeed, infinite. Boucle infinie par clones.
--------------------------------------------------------------------------*/
(function () {
    'use strict';

    var doc = document;
    var reduceMotion = !!(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);
    function $$(sel, ctx) { return Array.prototype.slice.call((ctx || doc).querySelectorAll(sel)); }
    function on(el, type, fn, opts) { if (el) { el.addEventListener(type, fn, opts); } }
    function ready(fn) {
        if (doc.readyState === 'loading') { doc.addEventListener('DOMContentLoaded', fn); } else { fn(); }
    }

    function initCarousel(el) {
        if (el.classList.contains('slick-initialized')) { return; }
        var cfg = {};
        try { cfg = JSON.parse(el.getAttribute('data-slick') || '{}'); } catch (e) { cfg = {}; }
        var items = Array.prototype.slice.call(el.children);
        var count = items.length;
        if (!count) { return; }
        var infinite = cfg.infinite !== false;
        var wantsAuto = cfg.autoplay === true;
        var auto = wantsAuto && !reduceMotion;
        var speed = cfg.autoplaySpeed || 3000;
        var list = doc.createElement('div');
        var track = doc.createElement('div');
        var n = 0, idx = 0, step = 0, slider = false, all = items.slice(), extras = [];
        var timer = 0, userPaused = false, hovered = false, focused = false;
        list.className = 'slick-list';
        track.className = 'slick-track';
        list.appendChild(track);
        items.forEach(function (it, i) {
            it.classList.add('slick-slide');
            it.setAttribute('data-slick-index', i);
            track.appendChild(it);
        });
        el.appendChild(list);
        el.classList.add('slick-initialized', 'slick-slider');
        list.setAttribute('aria-live', wantsAuto ? 'off' : 'polite');
        var prev = null, next = null, dots = null;

        function perView() {
            var v = cfg.slidesToShow || 1, w = window.innerWidth, best = null;
            (cfg.responsive || []).forEach(function (r) {
                if (w < r.breakpoint && r.settings && r.settings.slidesToShow && (!best || r.breakpoint < best.breakpoint)) { best = r; }
            });
            return best ? best.settings.slidesToShow : v;
        }
        function make(tag, cls, attrs) {
            var e = doc.createElement(tag);
            if (cls) { e.className = cls; }
            if (attrs) { Object.keys(attrs).forEach(function (k) { e.setAttribute(k, attrs[k]); }); }
            return e;
        }
        function set(i, animate) {
            idx = i;
            track.style.transition = animate && !reduceMotion ? 'transform .3s ease' : 'none';
            track.style.transform = 'translate3d(' + (-i * step) + 'px,0,0)';
            render();
        }
        function render() {
            var li = idx % count;
            all.forEach(function (s, p) {
                var on = p >= idx && p < idx + n;
                s.classList.toggle('slick-active', on);
                s.classList.toggle('slick-current', p === idx);
                if (on && !s.classList.contains('slick-cloned')) { s.removeAttribute('inert'); } else { s.setAttribute('inert', ''); }
            });
            if (dots) {
                Array.prototype.forEach.call(dots.children, function (li2, i) {
                    var active = i === li;
                    li2.classList.toggle('slick-active', active);
                    if (active) { li2.firstChild.setAttribute('aria-current', 'true'); } else { li2.firstChild.removeAttribute('aria-current'); }
                });
            }
            if (!infinite && prev) {
                prev.classList.toggle('slick-disabled', idx <= 0);
                next.classList.toggle('slick-disabled', idx >= count - n);
            }
        }
        function move(dir) {
            if (!slider) { return; }
            var to = idx + dir;
            if (infinite) {
                if (to < 0) { set(count, false); track.getBoundingClientRect(); to = count - 1; }
                set(to, true);
                if (to === count) {
                    var snap = function () { track.removeEventListener('transitionend', snap); if (idx === count) { set(0, false); } };
                    track.addEventListener('transitionend', snap);
                    if (reduceMotion) { snap(); } else { window.setTimeout(snap, 400); }
                }
            } else if (to >= 0 && to <= count - n) { set(to, true); }
        }
        function goTo(i) { if (slider && i !== idx % count) { set(i, true); } }
        function rebuild() {
            extras.forEach(function (e) { e.remove(); });
            extras = [];
            all = items.slice();
            slider = count > n;
            el.classList.toggle('slick-dotted', slider && cfg.dots === true);
            if (idx > (infinite ? count - 1 : count - n) || !slider) { idx = 0; }
            items.forEach(function (s, i) {
                s.setAttribute('role', 'group');
                s.setAttribute('aria-roledescription', 'diapositive');
                s.setAttribute('aria-label', (i + 1) + ' sur ' + count);
            });
            if (slider && infinite) {
                for (var i = 0; i < n; i++) {
                    var c = items[i].cloneNode(true);
                    c.classList.add('slick-cloned');
                    c.removeAttribute('data-slick-index');
                    c.removeAttribute('role');
                    c.removeAttribute('aria-roledescription');
                    c.removeAttribute('aria-label');
                    c.setAttribute('aria-hidden', 'true');
                    track.appendChild(c);
                    extras.push(c);
                    all.push(c);
                }
            }
            if (slider && cfg.arrows !== false) {
                if (!prev) {
                    prev = make('button', 'slick-prev slick-arrow', { type: 'button' });
                    next = make('button', 'slick-next slick-arrow', { type: 'button' });
                    prev.innerHTML = '<span class="visually-hidden">Diapositive précédente</span>';
                    next.innerHTML = '<span class="visually-hidden">Diapositive suivante</span>';
                    on(prev, 'click', function () { move(-1); });
                    on(next, 'click', function () { move(1); });
                    el.insertBefore(prev, list);
                    el.appendChild(next);
                }
            } else if (prev) { prev.remove(); next.remove(); prev = next = null; }
            if (dots) { dots.remove(); dots = null; }
            if (slider && cfg.dots === true) {
                dots = make('ul', 'slick-dots', { 'aria-label': 'Choisir une diapositive' });
                for (var d = 0, nd = infinite ? count : count - n + 1; d < nd; d++) {
                    var li = doc.createElement('li');
                    var b = make('button', '', { type: 'button', 'aria-label': 'Aller à la diapositive ' + (d + 1) });
                    b.addEventListener('click', goTo.bind(null, d));
                    li.appendChild(b);
                    dots.appendChild(li);
                }
                el.appendChild(dots);
            }
        }
        function layout() {
            var v = perView();
            if (v !== n) { n = v; rebuild(); }
            var w = list.clientWidth;
            step = w / n;
            var cs = window.getComputedStyle(items[0]);
            var m = (parseFloat(cs.marginLeft) || 0) + (parseFloat(cs.marginRight) || 0);
            all.forEach(function (s) { s.style.width = (step - m) + 'px'; });
            track.style.width = (all.length * step) + 'px';
            set(idx, false);
        }
        layout();
        var raf = 0;
        window.addEventListener('resize', function () {
            if (!raf) { raf = window.requestAnimationFrame(function () { raf = 0; layout(); }); }
        });
        // Balayage au doigt ou à la souris, flèches du clavier
        var x0 = null;
        on(list, 'pointerdown', function (e) { x0 = e.clientX; });
        on(list, 'pointerup', function (e) {
            if (x0 !== null && Math.abs(e.clientX - x0) > 40) { move(e.clientX < x0 ? 1 : -1); }
            x0 = null;
        });
        on(list, 'pointercancel', function () { x0 = null; });
        on(el, 'keydown', function (e) {
            if (e.key === 'ArrowLeft') { move(-1); } else if (e.key === 'ArrowRight') { move(1); }
        });
        // Défilement automatique : pause au survol et au focus, bouton pause/lecture (WCAG 2.2.2)
        if (auto && count > 1) {
            var btn = make('button', 'carousel-pause', { type: 'button', 'aria-pressed': 'false', 'aria-label': 'Mettre le diaporama en pause' });
            btn.innerHTML = '<span class="carousel-pause-icon" aria-hidden="true"></span>';
            if (el.parentNode) { el.parentNode.style.position = 'relative'; el.parentNode.appendChild(btn); }
            on(btn, 'click', function () {
                userPaused = !userPaused;
                btn.setAttribute('aria-pressed', userPaused ? 'true' : 'false');
                btn.setAttribute('aria-label', userPaused ? 'Reprendre le défilement du diaporama' : 'Mettre le diaporama en pause');
                btn.classList.toggle('is-paused', userPaused);
            });
            on(el, 'mouseenter', function () { hovered = true; });
            on(el, 'mouseleave', function () { hovered = false; });
            on(el, 'focusin', function () { focused = true; });
            on(el, 'focusout', function () { focused = false; });
            timer = window.setInterval(function () {
                if (!userPaused && !hovered && !focused && !doc.hidden) { move(1); }
            }, speed);
        }
    }
    (function () {
        var sliders = $$('.slick-carousel');
        if (!sliders.length) { return; }
        // Initialisés à l'approche de la zone visible (400 px avant) ; sans IntersectionObserver : tout de suite.
        function run() {
            if (!('IntersectionObserver' in window)) { sliders.forEach(initCarousel); return; }
            var io = new IntersectionObserver(function (entries) {
                entries.forEach(function (en) { if (en.isIntersecting) { io.unobserve(en.target); initCarousel(en.target); } });
            }, { rootMargin: '400px 0px' });
            sliders.forEach(function (s) { io.observe(s); });
        }
        ready(run);
    })();
})();
