<!-- Left Sidebar Start -->
<div class="app-sidebar-menu">
    <div class="h-100" data-simplebar>

        <!--- Sidemenu -->
        <div id="sidebar-menu">

            <div class="logo-box">
                <a class='logo logo-light' href="{{ route('admin.dashboard') }}">
                    <span class="logo-sm">
                        <img src="{{ asset('assets/images/logo/eraba-logo.png') }}" width="160" height="50" alt="Logo de l'ONG ERABA">
                    </span>
                    <span class="logo-lg">
                        {{-- Vous pouvez mettre votre logo ERABA ici --}}
                        <img src="{{ asset('assets/images/logo/eraba-logo.png') }}" width="160" height="50" alt="Logo de l'ONG ERABA">
                    </span>
                </a>
                <a class='logo logo-dark' href="{{ route('admin.dashboard') }}">
                    <span class="logo-sm">
                        <img src="{{ asset('assets/images/logo/eraba-logo.png') }}" width="160" height="50" alt="Logo de l'ONG ERABA">
                    </span>
                    <span class="logo-lg">
                        {{-- Et ici pour le mode sombre --}}
                        <img src="{{ asset('assets/images/logo/eraba-logo.png') }}" width="160" height="50" alt="Logo de l'ONG ERABA">
                    </span>
                </a>
            </div>

            <ul id="side-menu">

                <li class="menu-title">Menu Principal</li>

                <li>
                    <a href="{{ route('admin.dashboard') }}">
                        <i data-feather="home"></i>
                        <span> Dashboard </span>
                    </a>
                </li>

                <li class="menu-title">Gestion du Contenu</li>

                <li>
                    <a href="#sidebarActualites" data-bs-toggle="collapse">
                        <i data-feather="book-open"></i>
                        <span> Actualités </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="sidebarActualites">
                        <ul class="nav-second-level">
                            <li><a href="{{ route('admin.posts.index') }}">Toutes les actualités</a></li>
                            <li><a href="{{ route('admin.posts.create') }}">Ajouter une actualité</a></li>
                            <li><a href="{{ route('admin.categories.index') }}">Catégories</a></li>
                        </ul>
                    </div>
                </li>

                <li>
                    <a href="{{ route('admin.albums.index') }}">
                        <i data-feather="image"></i>
                        <span> Galerie </span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.static-pages.index') }}">
                        <i data-feather="edit-3"></i>
                        <span> Textes et SEO des pages </span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.cms-pages.index') }}">
                        <i data-feather="file-text"></i>
                        <span> Pages du site </span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.media.index') }}">
                        <i data-feather="image"></i>
                        <span> Médiathèque </span>
                    </a>
                </li>

                <li>
                    <a href="#sidebarBoutique" data-bs-toggle="collapse">
                        <i data-feather="shopping-cart"></i>
                        <span> Boutique </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="sidebarBoutique">
                        <ul class="nav-second-level">
                            {{-- MODIFICATIONS --}}
                            <li><a href="{{ route('admin.products.index') }}">Tous les produits</a></li>
                            <li><a href="{{ route('admin.products.create') }}">Ajouter un produit</a></li>
                            <li><a href="{{ route('admin.product-categories.index') }}">Catégories de produits</a></li>
                            <li><a href="{{ route('admin.orders.index') }}">Commandes</a></li>
                        </ul>
                    </div>
                </li>

                @if(auth()->user()->hasRole('admin'))
                <li class="menu-title">Demandes & Interactions</li>

                <li>
                    <a href="{{ route('admin.contacts.index') }}">
                        <i data-feather="inbox"></i>
                        <span> Messages de Contact </span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.initiations.index') }}">
                        <i data-feather="user-plus"></i>
                        <span> Demandes d'Initiation </span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.guidance.index') }}">
                        <i data-feather="send"></i>
                        <span> Demandes de Guidance </span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.visits.index') }}">
                        <i data-feather="map-pin"></i>
                        <span> Demandes de Visite </span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.donations.index') }}">
                        <i data-feather="gift"></i>
                        <span> Dons Reçus </span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.campaigns.index') }}">
                        <i data-feather="send"></i>
                        <span> Campagnes newsletter </span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.newsletter.index') }}">
                        <i data-feather="mail"></i>
                        <span> Newsletter </span>
                    </a>
                </li>
                @endif

                <li class="menu-title">Administration</li>

                @if(auth()->user()->hasRole('admin'))
                <li>
                    <a href="{{ route('admin.settings.index') }}">
                        <i data-feather="settings"></i>
                        <span> Réglages </span>
                    </a>
                </li>
                @endif

                @if(auth()->user()->isSuperAdmin())
                <li>
                    <a href="#sidebarUsers" data-bs-toggle="collapse">
                        <i data-feather="users"></i>
                        <span> Utilisateurs </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="sidebarUsers">
                        <ul class="nav-second-level">
                            <li><a href="{{ route('admin.users.index') }}">Administrateurs</a></li>
                        </ul>
                    </div>
                </li>

                <li>
                    <a href="{{ route('admin.login-logs.index') }}">
                        <i data-feather="shield"></i>
                        <span> Logs de Connexion </span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.activity.index') }}">
                        <i data-feather="activity"></i>
                        <span> Journal d'activité </span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.backups.index') }}">
                        <i data-feather="database"></i>
                        <span> Sauvegardes </span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.system.index') }}">
                        <i data-feather="cpu"></i>
                        <span> Système </span>
                    </a>
                </li>
                @endif

            </ul>
                    </div>
                </li>

                <li>
                    <a href="{{ route('admin.login-logs.index') }}">
                        <i data-feather="shield"></i>
                        <span> Logs de Connexion </span>
                    </a>
                </li>

            </ul>
        </div>
        <!-- End Sidebar -->

        <div class="clearfix"></div>

    </div>
</div>
<!-- Left Sidebar End -->