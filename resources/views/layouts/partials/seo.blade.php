@php
    use App\Models\Setting;
    use App\Support\Seo;

    $override = $seoOverride ?? null;
    // Les valeurs des @section(nom, valeur) sont déjà échappées par Blade : on les décode avant le nouvel échappement de {{ }}
    $pageTitle = html_entity_decode(trim($override?->meta_title ?: $__env->yieldContent('title')), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $siteName = Seo::siteName();
    $fullTitle = $pageTitle && $pageTitle !== $siteName ? $pageTitle . ' | ' . $siteName : $siteName;
    $metaDescription = Seo::description($override?->meta_description ?: $__env->yieldContent('description'));
    $canonical = trim($__env->yieldContent('canonical')) ?: Seo::canonical();
    $ogImage = Seo::imageUrl(($override?->og_image ?: trim($__env->yieldContent('og_image'))) ?: null);
    $ogType = trim($__env->yieldContent('og_type')) ?: 'website';
    $robots = trim($__env->yieldContent('robots')) ?: 'index,follow,max-image-preview:large';
    $searchConsole = Setting::get('search_console_verification');
    $gaId = Setting::get('ga_measurement_id');
    $pixelId = Setting::get('meta_pixel_id');
    $tawkProperty = Setting::get('tawk_property_id');
    $tawkWidget = Setting::get('tawk_widget_id', 'default');
@endphp
<title>{{ $fullTitle }}</title>
<meta name="description" content="{{ $metaDescription }}">
<meta name="keywords" content="@yield('keywords', 'ERABA, ONG, spiritualité, Vodoun, Mahou-Adimoula, Edomahoussi, SOCLOGBO, développement personnel, Afrique, patrimoine culturel')">
<meta name="robots" content="{{ $robots }}">
<link rel="canonical" href="{{ $canonical }}">
@if($searchConsole)
<meta name="google-site-verification" content="{{ $searchConsole }}">
@endif

{{-- Open Graph (Facebook, WhatsApp, LinkedIn) --}}
<meta property="og:locale" content="fr_FR">
<meta property="og:site_name" content="{{ $siteName }}">
<meta property="og:type" content="{{ $ogType }}">
<meta property="og:title" content="{{ $pageTitle ?: $siteName }}">
<meta property="og:description" content="{{ $metaDescription }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:image" content="{{ $ogImage }}">
<meta property="og:image:alt" content="{{ $pageTitle ?: $siteName }}">
@stack('og_meta')

{{-- Twitter Card --}}
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $pageTitle ?: $siteName }}">
<meta name="twitter:description" content="{{ $metaDescription }}">
<meta name="twitter:image" content="{{ $ogImage }}">

{{-- Données structurées JSON-LD --}}
<script type="application/ld+json">{!! Seo::jsonLd([
    Seo::organizationSchema(),
    Seo::websiteSchema(),
    Seo::breadcrumbSchema(Seo::breadcrumbs($pageTitle)),
    request()->routeIs('faq') ? Seo::faqSchema($__env->yieldContent('content')) : null,
]) !!}</script>
@stack('jsonld')

{{-- Outils tiers : mis en attente (type="text/plain") et activés par tracking.js après consentement --}}
@if($gaId)
<script type="text/plain" data-consent data-src="https://www.googletagmanager.com/gtag/js?id={{ $gaId }}" nonce="{{ $cspNonce ?? '' }}"></script>
<script type="text/plain" data-consent nonce="{{ $cspNonce ?? '' }}">window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','{{ $gaId }}',{anonymize_ip:true});</script>
@endif
@if($pixelId)
<script type="text/plain" data-consent nonce="{{ $cspNonce ?? '' }}">!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src='https://connect.facebook.net/en_US/fbevents.js';s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script');fbq('init','{{ $pixelId }}');fbq('track','PageView');</script>
@endif
@if($tawkProperty && $tawkWidget)
<script type="text/plain" data-consent nonce="{{ $cspNonce ?? '' }}">var Tawk_API=Tawk_API||{},Tawk_LoadStart=new Date();Tawk_API.onChatStarted=function(){if(window.erabaTrack){window.erabaTrack('chat');}};(function(){var s1=document.createElement('script'),s0=document.getElementsByTagName('script')[0];s1.async=true;s1.src='https://embed.tawk.to/{{ $tawkProperty }}/{{ $tawkWidget }}';s1.charset='UTF-8';s1.setAttribute('crossorigin','*');s0.parentNode.insertBefore(s1,s0);})();</script>
@endif
