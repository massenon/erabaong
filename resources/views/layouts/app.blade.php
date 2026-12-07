<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta http-equiv="X-UA-Compatible" content="ie=edge" />
  @include('layouts.partials.favicon')
  <meta name="csrf-token" content="{{ csrf_token() }}">
  @include('layouts.partials.seo')

  {{-- Polices auto-hébergées : préchargées pour éviter le décalage de mise en page et le blocage du rendu --}}
  <link rel="preload" href="{{ asset('assets/fonts/web/FiraSans-700.woff2') }}" as="font" type="font/woff2" crossorigin>
  <link rel="preload" href="{{ asset('assets/fonts/web/Roboto-400.woff2') }}" as="font" type="font/woff2" crossorigin>
  <link rel="preload" href="{{ asset('assets/fonts/web/Roboto-700.woff2') }}" as="font" type="font/woff2" crossorigin>
  @stack('preload')
  <link rel="stylesheet" href="{{ asset('assets/css/app.min.css') }}?v={{ @filemtime(public_path('assets/css/app.min.css')) }}">
  @stack('styles')
</head>

<body>
  <a class="skip-link" href="#contenu">Aller au contenu</a>
  <div class="wrapper">

    <!-- =========================
        Header
    =========================== -->
    @include('layouts.partials.header')
    <!-- /.Header -->

    <!-- Contenu principal de la page -->
    <main id="contenu" tabindex="-1">
        @yield('content')
        @include('layouts.partials.related-links')
    </main>

    <!-- ========================
      Footer
    ========================== -->
    @include('layouts.partials.footer')
    <!-- /.Footer -->

  </div><!-- /.wrapper -->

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