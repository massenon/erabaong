/*
 * ERABA : suivi des contacts directs et consentement aux cookies.
 * - Clics WhatsApp, téléphone, e-mail : comptés dans le tableau de bord (données anonymes, sans cookie tiers).
 * - Outils de mesure et de chat tiers (Google Analytics, Pixel Meta, Tawk.to) : chargés seulement après acceptation.
 */
(function () {
    'use strict';

    var script = document.currentScript || document.querySelector('script[data-track-endpoint]');
    var endpoint = script && script.getAttribute('data-track-endpoint');
    var csrf = (document.querySelector('meta[name="csrf-token"]') || {}).content;

    // ---------------------------------------------------------------- Suivi des contacts directs
    function send(type) {
        if (!endpoint || !navigator.sendBeacon) { return; }
        var body = new FormData();
        body.append('type', type);
        body.append('page', location.pathname);
        body.append('_token', csrf || '');
        navigator.sendBeacon(endpoint, body);
    }
    window.erabaTrack = send;

    function typeOf(href) {
        if (!href) { return null; }
        if (/^https?:\/\/(wa\.me|api\.whatsapp\.com|chat\.whatsapp\.com)\//i.test(href) || /^whatsapp:/i.test(href)) { return 'whatsapp'; }
        if (/^tel:/i.test(href)) { return 'phone'; }
        if (/^mailto:/i.test(href)) { return 'email'; }
        return null;
    }

    document.addEventListener('click', function (event) {
        var link = event.target.closest && event.target.closest('a[href]');
        var type = link && (link.getAttribute('data-track') || typeOf(link.getAttribute('href')));
        if (type) { send(type); }
    });

    // ---------------------------------------------------------------- Consentement aux cookies
    var banner = document.getElementById('consent-banner');
    var COOKIE = 'eraba_consent';

    function readConsent() {
        var match = document.cookie.match(new RegExp('(?:^|; )' + COOKIE + '=([^;]*)'));
        return match ? decodeURIComponent(match[1]) : null;
    }

    function saveConsent(value) {
        document.cookie = COOKIE + '=' + value + '; max-age=' + 60 * 60 * 24 * 180 + '; path=/; SameSite=Lax' + (location.protocol === 'https:' ? '; Secure' : '');
    }

    // Réactive les scripts tiers mis en attente par le serveur (type="text/plain" data-consent).
    function activateTrackers() {
        document.querySelectorAll('script[type="text/plain"][data-consent]').forEach(function (placeholder) {
            var live = document.createElement('script');
            if (placeholder.getAttribute('data-src')) {
                live.src = placeholder.getAttribute('data-src');
                live.async = true;
            } else {
                live.text = placeholder.textContent;
            }
            placeholder.parentNode.replaceChild(live, placeholder);
        });
    }

    var consent = readConsent();

    if (consent === 'accepted') {
        activateTrackers();
    } else if (!consent && banner) {
        banner.hidden = false;
    }

    if (banner) {
        banner.addEventListener('click', function (event) {
            var choice = event.target.getAttribute('data-consent-choice');
            if (!choice) { return; }
            saveConsent(choice);
            banner.hidden = true;
            if (choice === 'accepted') { activateTrackers(); }
        });
    }

    var reopen = document.querySelectorAll('[data-consent-reopen]');
    reopen.forEach(function (el) {
        el.addEventListener('click', function (event) {
            event.preventDefault();
            if (banner) { banner.hidden = false; }
        });
    });
})();
