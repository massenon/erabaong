<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Erreur 500 | Erreur Serveur</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ asset('admin-assets/images/favicon.ico') }}">
    <!-- App css -->
    <link href="{{ asset('admin-assets/css/app.min.css') }}" rel="stylesheet" type="text/css" id="app-style" />
    <!-- Icons -->
    <link href="{{ asset('admin-assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <script src="{{ asset('admin-assets/js/head.js') }}"></script>
</head>

<body class="maintenance-bg-image">
    <div class="maintenance-pages">
        <div class="container-fluid p-0">
            <div class="row vh-100">
                <div class="col-xl-12 align-self-center">
                    <div class="row">
                        <div class="col-md-5 mx-auto">
                            <div class="text-center">
                                <div class="mb-0">
                                    <h3 class="fw-semibold text-dark text-capitalize">Oups ! Erreur Interne du Serveur</h3>
                                    <p class="text-dark">Une erreur inattendue est survenue. Notre équipe technique a été notifiée. Veuillez réessayer plus tard.</p>
                                </div>

                                {{-- On redirige soit vers le dashboard (si admin) soit vers l'accueil --}}
                                @auth
                                    <a class='btn btn-primary mt-3 me-1' href='{{ route("admin.dashboard") }}'>Retour au Dashboard</a>
                                @else
                                    <a class='btn btn-primary mt-3 me-1' href='{{ route("home") }}'>Retour à l'Accueil</a>
                                @endauth

                                <div class="error-page mt-4">
                                    <img src="{{ asset('admin-assets/images/svg/500-error.svg') }}" class="img-fluid" alt="500 Error">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- END wrapper -->

    <!-- Vendor -->
    <script src="{{ asset('admin-assets/libs/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('admin-assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('admin-assets/libs/feather-icons/feather.min.js') }}"></script>
    <!-- App js-->
    <script src="{{ asset('admin-assets/js/app.js') }}"></script>
</body>
</html>