<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta http-equiv="X-UA-Compatible" content="ie=edge" />
  @include('layouts.partials.favicon')
  <meta name="csrf-token" content="{{ csrf_token() }}">
  @include('layouts.partials.seo')

  @stack('preload')
  {{-- Polices auto-hébergées, préchargées après l'image principale : les quatre graisses utilisées au-dessus de la ligne de
       flottaison arrivent ensemble (font-display: block), donc aucun changement de police ni recalcul de mise en page après la première peinture --}}
  <link rel="preload" href="{{ asset('assets/fonts/web/FiraSans-700.woff2') }}" as="font" type="font/woff2" crossorigin>
  <link rel="preload" href="{{ asset('assets/fonts/web/Roboto-400.woff2') }}" as="font" type="font/woff2" crossorigin>
  <link rel="preload" href="{{ asset('assets/fonts/web/FiraSans-500.woff2') }}" as="font" type="font/woff2" crossorigin>
  <link rel="preload" href="{{ asset('assets/fonts/web/Roboto-700.woff2') }}" as="font" type="font/woff2" crossorigin>
  {{-- Polices d'icônes (icomoon : en-tête, pied de page ; Font Awesome : icône de fermeture du menu) : sans préchargement elles arrivent
       après la première mise en page, qui est refaite à leur arrivée (mesuré : première mise en page 70-130 ms -> 20-50 ms) --}}
  <link rel="preload" href="{{ asset('assets/fonts/icomoon-subset.woff2') }}" as="font" type="font/woff2" crossorigin>
  <link rel="preload" href="{{ asset('assets/fonts/web/fa-solid-900.woff2') }}" as="font" type="font/woff2" crossorigin>
  {{-- Découverte par les agents (Agentic Resource Discovery) --}}
  <link rel="ard" type="application/json" href="{{ asset('.well-known/ard.json') }}">
  @php
    $cssUrl = asset('assets/css/app.min.css').'?v='.@filemtime(public_path('assets/css/app.min.css'));
    // Feuille de style sur mesure de la page (scripts/build-critical-css.mjs), insérée en ligne : aucune requête bloquante.
    // Une page affichée avec un message (erreur de validation, confirmation) ou sans fichier dédié garde la feuille complète.
    $pageCssFile = ($routeName = request()->route()?->getName()) ? public_path('assets/css/pages/'.$routeName.'.css') : null;
    $hasMessage = $errors->any() || session()->hasOldInput() || session()->has('success') || session()->has('error') || session()->has('status') || session()->has('newsletter_success') || isset($override);
    $pageCss = ($pageCssFile && ! $hasMessage && is_file($pageCssFile)) ? str_replace('url(/assets/', 'url('.asset('assets').'/', (string) file_get_contents($pageCssFile)) : null;
  @endphp
  @if($pageCss)
  <style>{!! $pageCss !!}</style>
  @else
  <link rel="stylesheet" href="{{ $cssUrl }}">
  @endif
  @stack('styles')
</head>

<body>
  <a class="skip-link" href="#contenu">Aller au contenu</a>
  <div class="wrapper">

    {{-- =========================
        Header
    =========================== --}}
    @include('layouts.partials.header')
    {{-- /.Header --}}

    {{-- Contenu principal de la page --}}
    <main id="contenu" tabindex="-1">
        @yield('content')
        @include('layouts.partials.related-links')
    </main>

    {{-- ========================
      Footer
    ========================== --}}
    @include('layouts.partials.footer')
    {{-- /.Footer --}}

  </div>{{-- /.wrapper --}}

  <script src="{{ asset('assets/js/app.min.js') }}?v={{ @filemtime(public_path('assets/js/app.min.js')) }}" nonce="{{ $cspNonce ?? '' }}" defer></script>
  <script src="{{ asset('assets/js/tracking.js') }}" data-track-endpoint="{{ route('track.click') }}" nonce="{{ $cspNonce ?? '' }}" defer></script>
  @if(\App\Models\Setting::get('ga_measurement_id') || \App\Models\Setting::get('meta_pixel_id') || (\App\Models\Setting::get('tawk_property_id') && \App\Models\Setting::get('tawk_widget_id', 'default')))
  <div id="consent-banner" role="dialog" aria-live="polite" aria-label="Gestion des cookies" hidden
       style="position:fixed;left:16px;right:16px;bottom:16px;z-index:9999;max-width:560px;margin:0 auto;background:#1c1c1c;color:#fff;padding:16px 20px;border-radius:8px;box-shadow:0 4px 24px rgba(0,0,0,.35);font-size:14px;line-height:1.5;">
    <p style="margin:0 0 12px;">Nous utilisons des outils de mesure d'audience et de chat en direct qui déposent des cookies. Acceptez-vous leur utilisation ? <a href="{{ route('legal.confidentialite') }}" style="color:#fff;text-decoration:underline;">En savoir plus</a></p>
    <div style="display:flex;gap:8px;justify-content:flex-end;">
      <button type="button" data-consent-choice="refused" style="background:transparent;color:#fff;border:1px solid #fff;padding:6px 16px;border-radius:4px;cursor:pointer;">Refuser</button>
      <button type="button" data-consent-choice="accepted" style="background:#fff;color:#1c1c1c;border:1px solid #fff;padding:6px 16px;border-radius:4px;cursor:pointer;font-weight:700;">Accepter</button>
    </div>
  </div>
  @endif
  @stack('scripts')
</body>

</html>