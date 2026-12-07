<!-- Topbar Start -->
<header class="topbar-custom">
    <div class="container-fluid">
        <div class="d-flex justify-content-between">
            <ul class="list-unstyled topnav-menu mb-0 d-flex align-items-center">
                <li>
                    <button type="button" class="button-toggle-menu nav-link" aria-label="Afficher ou masquer le menu">
                        <i data-feather="menu" class="noti-icon" aria-hidden="true"></i>
                    </button>
                </li>
                <li class="d-none d-lg-block">
                    <h5 class="mb-0">Bonjour, {{ Auth::user()->name }}</h5>
                </li>
            </ul>

            <ul class="list-unstyled topnav-menu mb-0 d-flex align-items-center">
                <li class="d-none d-lg-block">
                    <form class="app-search d-none d-md-block me-auto">
                        <div class="position-relative topbar-search">
                            <input type="text" class="form-control ps-4" placeholder="Rechercher..." />
                            <i class="mdi mdi-magnify fs-16 position-absolute text-muted top-50 translate-middle-y ms-2"></i>
                        </div>
                    </form>
                </li>

                <!-- Fullscreen -->
                <li class="d-none d-sm-flex">
                    <button type="button" class="btn nav-link" data-toggle="fullscreen" aria-label="Plein écran">
                        <i data-feather="maximize" class="align-middle fullscreen noti-icon" aria-hidden="true"></i>
                    </button>
                </li>

                <!-- Light/Dark Mode -->
                <li class="d-none d-sm-flex">
                    <button type="button" class="btn nav-link" id="light-dark-mode" aria-label="Basculer le thème clair ou sombre">
                        <i data-feather="moon" class="align-middle dark-mode"></i>
                        <i data-feather="sun" class="align-middle light-mode"></i>
                    </button>
                </li>

                <!-- Notifications -->
                <li class="dropdown notification-list topbar-dropdown">
                    <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false" aria-label="Notifications">
                        <i data-feather="bell" class="noti-icon" aria-hidden="true"></i>
                        @if(isset($notificationCount) && $notificationCount > 0)
                            <span class="badge bg-danger rounded-circle noti-icon-badge">{{ $notificationCount }}</span>
                        @endif
                    </a>
                    <div class="dropdown-menu dropdown-menu-end dropdown-lg">
                        <!-- Titre -->
                        <div class="dropdown-item noti-title">
                            <h5 class="m-0">
                                <span class="float-end"><a href="#" class="text-dark"><small>Tout marquer comme lu</small></a></span>Notifications
                            </h5>
                        </div>

                        <div class="noti-scroll" data-simplebar>
                            @if(isset($notifications) && $notifications->isNotEmpty())
                                @foreach($notifications as $notification)
                                    {{-- On détecte le type de notification et on affiche le bon message --}}
                                    @if($notification instanceof \App\Models\ContactMessage)
                                        <a href="{{ route('admin.contacts.show', $notification->id) }}" class="dropdown-item notify-item text-muted link-primary">
                                            <div class="notify-icon"><i class="mdi mdi-email-outline"></i></div>
                                            <div class="d-flex align-items-center justify-content-between">
                                                <p class="notify-details">Nouveau Message de Contact</p>
                                                <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                                            </div>
                                            <p class="mb-0 user-msg"><small>De : {{ $notification->name }}</small></p>
                                        </a>
                                    @elseif($notification instanceof \App\Models\Initiation)
                                         <a href="{{ route('admin.initiations.show', $notification->id) }}" class="dropdown-item notify-item text-muted link-primary">
                                            <div class="notify-icon bg-success-subtle"><i class="mdi mdi-account-plus-outline"></i></div>
                                            <div class="d-flex align-items-center justify-content-between">
                                                <p class="notify-details">Nouvelle Demande d'Initiation</p>
                                                <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                                            </div>
                                            <p class="mb-0 user-msg"><small>De : {{ $notification->first_name }}</small></p>
                                        </a>
                                    @endif
                                    {{-- Vous pouvez ajouter des 'elseif' pour les autres types de notifications (Guidance, Visit, Order...) --}}
                                @endforeach
                            @else
                                <p class="text-center text-muted mt-3">Aucune nouvelle notification</p>
                            @endif
                        </div>

                        <!-- Voir tout -->
                        <a href="javascript:void(0);" class="dropdown-item text-center text-primary notify-item notify-all">
                            Voir tout
                            <i class="fe-arrow-right"></i>
                        </a>
                    </div>
                </li>

                <!-- User Dropdown -->
                <li class="dropdown notification-list topbar-dropdown">
                    <a class="nav-link dropdown-toggle nav-user me-0" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                        <img src="{{ asset('admin-assets/images/eraba-logo.png') }}" alt="Logo ERABA" title="{{ Auth::user()->name }}" class="rounded-circle" />
                        <span class="pro-user-name ms-1">{{ Auth::user()->name }} <i class="mdi mdi-chevron-down"></i></span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end profile-dropdown">
                        <div class="dropdown-header noti-title">
                            <h6 class="text-overflow m-0">Bienvenue !</h6>
                        </div>

                        <a href="{{ route('profile.edit') }}" class='dropdown-item notify-item'> 
                            <i class="mdi mdi-account-circle-outline fs-16 align-middle"></i>
                            <span>Mon Compte</span>
                        </a>

                        <div class="dropdown-divider"></div>

                        <!-- Lien de Déconnexion -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <a href="{{ route('logout') }}" 
                               class='dropdown-item notify-item'
                               onclick="event.preventDefault(); this.closest('form').submit();">
                                <i class="mdi mdi-location-exit fs-16 align-middle"></i>
                                <span>Déconnexion</span>
                            </a>
                        </form>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</header>
<!-- end Topbar -->
