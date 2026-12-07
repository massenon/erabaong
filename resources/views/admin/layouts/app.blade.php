<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8" />
    <meta name="robots" content="noindex,nofollow">
    <title>@yield('title') | ERABA Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('layouts.partials.favicon')
    <link href="{{ asset('admin-assets/css/app.min.css') }}" rel="stylesheet" type="text/css" id="app-style" />
    <link href="{{ asset('admin-assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <script src="{{ asset('admin-assets/js/head.js') }}"></script>
    <link href="{{ asset('admin-assets/css/admin-a11y.css') }}" rel="stylesheet" type="text/css" />

     <link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">


    @stack('styles')
</head>

<body data-menu-color="light" data-sidebar="default">
    <a class="admin-skip-link" href="#contenu">Aller au contenu</a>
    <div id="app-layout">
        
        {{-- Inclusion du Topbar --}}
        @include('admin.partials.topbar')

        {{-- Inclusion de la Sidebar --}}
        @include('admin.partials.sidebar')

        <div class="content-page">
            <main class="content" id="contenu" tabindex="-1">
                <h1 class="visually-hidden">@yield('title')</h1>
                <!-- Contenu dynamique de la page -->
                @yield('content')
            </main>

            {{-- Inclusion du Footer --}}
            @include('admin.partials.footer')
        </div>
    </div>

    <!-- Vendor -->
    <script src="{{ asset('admin-assets/libs/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('admin-assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('admin-assets/libs/simplebar/simplebar.min.js') }}"></script>
    <script src="{{ asset('admin-assets/libs/node-waves/waves.min.js') }}"></script>
    <script src="{{ asset('admin-assets/libs/waypoints/lib/jquery.waypoints.min.js') }}"></script>
    <script src="{{ asset('admin-assets/libs/jquery.counterup/jquery.counterup.min.js') }}"></script>
    <script src="{{ asset('admin-assets/libs/feather-icons/feather.min.js') }}"></script>
    
    <script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>

    <!-- Scripts spécifiques à la page -->
    @stack('scripts')

    <script>
        // Éditeur Quill : les sélecteurs de la barre d'outils n'ont pas de nom accessible par défaut
        (function () {
            var names = { 'ql-header': 'Niveau de titre', 'ql-size': 'Taille du texte', 'ql-font': 'Police', 'ql-color': 'Couleur du texte', 'ql-background': 'Couleur de fond', 'ql-align': 'Alignement' };
            function label() {
                document.querySelectorAll('.ql-picker').forEach(function (picker) {
                    var cls = Object.keys(names).find(function (c) { return picker.classList.contains(c); });
                    var l = picker.querySelector('.ql-picker-label');
                    if (l && !l.getAttribute('aria-label')) { l.setAttribute('aria-label', names[cls] || 'Options de mise en forme'); }
                });
            }
            document.addEventListener('DOMContentLoaded', function () { label(); setTimeout(label, 600); });
        })();
    </script>
    
</body>
</html>