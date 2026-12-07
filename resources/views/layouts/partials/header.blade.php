<header class="header header-layout1">
    <div class="header-topbar">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-12">
                    <div class="d-flex align-items-center justify-content-between">
                        <ul class="contact-list d-flex flex-wrap align-items-center list-unstyled mb-0">
                            <li>
                                <i class="icon-location color-secondary" aria-hidden="true"></i>
                                {{-- Le lien pointe vers la page du sanctuaire, avec une ancre #acces --}}
                                <a href="{{ route('a-propos.sanctuaire') }}#acces">
                                    <span class="color-secondary">Sanctuaire: </span> <span>Doudoua, Zone Nago, Bénin</span>
                                </a>
                            </li>
                            <li>
                                <i class="icon-email color-secondary" aria-hidden="true"></i>
                                <a href="mailto:{{ \App\Models\Setting::get('contact_email', 'contact@erabaong.com') }}">
                                    <span class="color-secondary">Email: </span> <span>{{ \App\Models\Setting::get('contact_email', 'contact@erabaong.com') }}</span>
                                </a>
                            </li>
                        </ul><!-- /.contact-list -->
                        <div class="d-flex align-items-center">
                            <ul class="header-topbar-links d-flex list-unstyled mb-0 mr-10">
                                <li><a href="{{ route('a-propos.sanctuaire') }}">Le Sanctuaire</a></li>
                                <li><a href="{{ route('soutenir.don') }}">Nous Soutenir</a></li>
                                <li><a href="{{ route('faq') }}">FAQ</a></li>
                            </ul><!-- /.header-topbar-links -->
                            @include('layouts.partials.social-links')
                        </div>
                    </div>
                </div><!-- /.col-12 -->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </div><!-- /.header-top -->
    <nav class="navbar navbar-expand-lg sticky-navbar" aria-label="Navigation principale">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('home') }}">
                <img width="480" height="150" src="{{ asset('assets/images/logo/eraba-logo.webp') }}" srcset="{{ asset('assets/images/logo/eraba-logo-280.webp') }} 280w, {{ asset('assets/images/logo/eraba-logo.webp') }} 480w" sizes="(min-width: 1440px) 160px, 140px" alt="Logo de l'ONG ERABA" title="ERABA - Accueil">
            </a>
            <button class="navbar-toggler" type="button" aria-label="Ouvrir le menu" aria-controls="mainNavigation" aria-expanded="false">
                <span class="menu-lines"><span></span></span>
            </button>
            <div class="collapse navbar-collapse justify-content-center" id="mainNavigation">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a href="{{ route('home') }}" class="nav-item-link {{ request()->routeIs('home') ? 'active' : '' }}">Accueil</a>
                    </li><!-- /.nav-item -->
                    <li class="nav-item has-dropdown">
                        <a href="#" data-bs-toggle="dropdown" aria-haspopup="true" class="dropdown-toggle nav-item-link {{ request()->routeIs('a-propos.*') ? 'active' : '' }}">À Propos</a>
                        <ul class="dropdown-menu">
                            <li class="nav-item"><a href="{{ route('a-propos.mission') }}" class="nav-item-link">Notre Mission</a></li>
                            <li class="nav-item"><a href="{{ route('a-propos.histoire') }}" class="nav-item-link">Notre Histoire</a></li>
                            <li class="nav-item"><a href="{{ route('a-propos.guide') }}" class="nav-item-link">Le Guide Edomahoussi</a></li>
                            <li class="nav-item"><a href="{{ route('a-propos.sanctuaire') }}" class="nav-item-link">Le Sanctuaire SOCLOGBO</a></li>
                            <li class="nav-item"><a href="{{ route('a-propos.temoignages') }}" class="nav-item-link">Témoignages</a></li>
                            <li class="nav-item"><a href="{{ route('a-propos.galerie') }}" class="nav-item-link">Galerie</a></li>
                            <li class="nav-item"><a href="{{ route('soutenir.initie') }}" class="nav-item-link">Devenir Initié</a></li>
                        </ul><!-- /.dropdown-menu -->
                    </li><!-- /.nav-item -->
                    <li class="nav-item has-dropdown has-dropdown">
                    <a href="#" data-bs-toggle="dropdown" aria-haspopup="true" class="dropdown-toggle nav-item-link {{ request()->routeIs('enseignements.*') ? 'active' : '' }}">Nos Enseignements</a>
                    <ul class="dropdown-menu wide-dropdown-menu">
                      <li class="nav-item">
                        <div class="row mx-0">
                          <div class="col-sm-6 dropdown-menu-col">
                            <a href="{{ route('enseignements.guidance') }}" class="dropdown-title">Guidance Spirituelle</a>
                            <ul class="nav flex-column">
                              <li class="nav-item"><a href="{{ route('enseignements.consultation') }}" class="nav-item-link">Consultation Personnelle</a></li>
                              <li class="nav-item"><a href="{{ route('enseignements.bain-de-purification') }}" class="nav-item-link">Bain de Purification</a></li>
                              <li class="nav-item"><a href="{{ route('enseignements.rituels-de-benediction') }}" class="nav-item-link">Rituels de Bénédiction</a></li>
                              <li class="nav-item"><a href="{{ route('enseignements.desenvoutement') }}" class="nav-item-link">Désenvoûtement</a></li>
                            </ul>
                          </div>
                          <div class="col-sm-6 dropdown-menu-col">
                            <a href="{{ route('enseignements.principes') }}" class="dropdown-title">Les Principes</a>
                            <ul class="nav flex-column">
                              <li class="nav-item"><a href="{{ route('enseignements.les-16-principes') }}" class="nav-item-link">Les 16 Principes de Mahou</a></li>
                              <li class="nav-item"><a href="{{ route('enseignements.vodoun-parole-vivante') }}" class="nav-item-link">Le Vodoun, Parole Vivante</a></li>
                              <li class="nav-item"><a href="{{ route('enseignements.creer-son-paradis') }}" class="nav-item-link">Créer son Paradis sur Terre</a></li>
                            </ul>
                          </div>
                        </div>
                      </li>
                    </ul>
                    </li>
                    <li class="nav-item has-dropdown">
                        <a href="#" data-bs-toggle="dropdown" aria-haspopup="true" class="dropdown-toggle nav-item-link {{ request()->routeIs('soutenir.*') ? 'active' : '' }}">Nous Soutenir</a>
                        <ul class="dropdown-menu">
                            <li class="nav-item"><a href="{{ route('soutenir.don') }}" class="nav-item-link">Faire un Don</a></li>
                            <li class="nav-item"><a href="{{ route('soutenir.initie') }}" class="nav-item-link">Devenir Initié</a></li>
                            <li class="nav-item"><a href="{{ route('soutenir.visite') }}" class="nav-item-link">Organiser une Visite</a></li>
                        </ul><!-- /.dropdown-menu -->
                    </li><!-- /.nav-item -->
                    <li class="nav-item">
                        <a href="{{ route('actualites') }}" class="nav-item-link {{ request()->routeIs('actualites') ? 'active' : '' }}">Actualités</a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('contact') }}" class="nav-item-link {{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a>
                    </li><!-- /.nav-item -->
                </ul><!-- /.navbar-nav -->
                <ul class="header-actions d-flex align-items-center position-relative list-unstyled mb-0">
                      <li>
                        {{-- MODIFICATION ICI --}}
                        <a href="{{ route('cart.index') }}" class="action-btn action-btn-cart" aria-label="Panier : {{ Cart::getContent()->count() }} article(s)" title="Panier">
                          <i class="icon-cart" aria-hidden="true"></i>
                          <span class="cart-counter" aria-hidden="true">{{ Cart::getContent()->count() }}</span>
                        </a>
                        
                        <div class="cart-minipopup">
                            @if(Cart::isEmpty())
                                <p class="text-center" style="color: white">Votre panier est vide.</p>
                            @else
                                <ul class="list-unstyled">
                                    @foreach(Cart::getContent()->take(2) as $item)
                                    <li class="d-flex mb-2">
                                        <div class="cart-minipopup-img"><img src="{{ asset('storage/' . $item->attributes->image) }}" width="60" height="60" alt="{{ $item->name }}" title="{{ $item->name }}" loading="lazy" decoding="async"></div>
                                        <div class="cart-minipopup-body">
                                            <p class="h6"><a href="{{ route('products.show', $item->attributes->slug) }}">{{ $item->name }}</a></p>
                                            <p>{{ $item->quantity }} x {{ number_format($item->price, 2, ',', ' ') }} €</p>
                                        </div>
                                    </li>
                                    @endforeach
                                </ul>
                                <div class="cart-minipopup-total">
                                    <p>Total: {{ number_format(Cart::getTotal(), 2, ',', ' ') }} €</p>
                                </div>
                            @endif
                          <a href="{{ route('cart.index') }}" class="btn btn-primary btn-block">
                            <span>Voir le Panier</span>
                            <i class="icon-arrow-right-up" aria-hidden="true"></i>
                          </a>
                        </div>
                      </li>
                    </ul>
                <button type="button" class="close-mobile-menu d-block d-lg-none" aria-label="Fermer le menu"><i class="fas fa-times" aria-hidden="true"></i></button>
            </div><!-- /.navbar-collapse -->
            <div class="contact-area d-none d-xl-flex align-items-center h-100 ml-30">
                <a href="{{ route('soutenir.don') }}" class="btn btn-white btn-contact mr-20">Faire un Don</a>
                @php($headerPhone = \App\Models\Setting::get('contact_phone', '+229 01 96 72 08 74'))
                <a class="contact-phone d-flex align-items-center" href="https://wa.me/{{ preg_replace('/\D+/', '', $headerPhone) }}">
                    <div class="contact-icon"><i class="icon-phone" aria-hidden="true"></i></div>
                    <div>
                        <span class="d-block color-gray">Besoin d'aide ?</span>
                        <span class="phone-number d-block">{{ $headerPhone }}</span>
                    </div>
                </a>
            </div>
        </div><!-- /.container -->
    </nav><!-- /.navabr -->
</header>