<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="robots" content="noindex,nofollow">
    <title>@yield('title') | ERABA Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="{{ asset('admin-assets/images/eraba-favicon.png') }}">
    <link href="{{ asset('admin-assets/css/app.min.css') }}" rel="stylesheet" type="text/css" id="app-style" />
    <link href="{{ asset('admin-assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <script src="{{ asset('admin-assets/js/head.js') }}"></script>

     <link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">


    @stack('styles')
</head>

<body data-menu-color="light" data-sidebar="default">
    <div id="app-layout">
        
        {{-- Inclusion du Topbar --}}
        @include('admin.partials.topbar')

        {{-- Inclusion de la Sidebar --}}
        @include('admin.partials.sidebar')

        <div class="content-page">
            <div class="content">
                <!-- Contenu dynamique de la page -->
                @yield('content')
            </div>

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
    
</body>
</html>