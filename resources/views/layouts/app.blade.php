<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta http-equiv="X-UA-Compatible" content="ie=edge" />
  <link href="{{ asset('assets/images/eraba-favicon.png') }}" rel="icon">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  @include('layouts.partials.seo')

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

  <link rel="stylesheet"
    href="https://fonts.googleapis.com/css2?family=Fira+Sans:wght@300;400;500;700&family=Roboto:wght@400;700&display=swap">
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.1/css/all.css">
  <link rel="stylesheet" href="{{ asset('assets/css/libraries.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/rich-content.css') }}">
  @stack('styles')
</head>

<body>
  <div class="wrapper">
    <div class="preloader">
      <div class="loading"><span></span><span></span><span></span><span></span></div>
    </div><!-- /.preloader -->

    <!-- =========================
        Header
    =========================== -->
    @include('layouts.partials.header')
    <!-- /.Header -->

    <!-- Contenu principal de la page -->
    <main>
        @yield('content')
    </main>

    <!-- ========================
      Footer
    ========================== -->
    @include('layouts.partials.footer')
    <!-- /.Footer -->

    <div class="search-popup">
      <button type="button" class="search-popup-close"><i class="fas fa-times"></i></button>
      <form class="search-popup-form">
        <input type="text" class="search-popup-form-input" placeholder="Rechercher sur le site...">
        <button class="search-popup-btn"><i class="icon-search"></i></button>
      </form>
    </div><!-- /.search-popup -->
  </div><!-- /.wrapper -->

  <script src="{{ asset('assets/js/jquery-3.5.1.min.js') }}" defer></script>
  <script src="{{ asset('assets/js/plugins.js') }}" defer></script>
  <script src="{{ asset('assets/js/main.js') }}" defer></script>
  <script src="{{ asset('assets/js/tracking.js') }}" data-track-endpoint="{{ route('track.click') }}" defer></script>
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