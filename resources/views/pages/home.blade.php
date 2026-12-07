@extends('layouts.app')

@section('title', "ERABA - Royaume d'Amour, de Bonheur et d'Abondance")

@section('content')

    <!-- ============================
        Slider
    ============================== -->
    <section class="slider">
      <div class="slick-carousel carousel-dots-light m-slides-0"
        data-slick='{"slidesToShow": 1,"autoplay": true, "arrows": true, "dots": true, "speed": 700,"fade": true,"cssEase": "linear"}'>
        
        <div class="slide-item bg-overlay align-v-h">
          <div class="bg-img"><img src="{{ asset('assets/images/sliders/2.jpg') }}" alt="Sanctuaire SOCLOGBO au lever du soleil" title="Sanctuaire SOCLOGBO au lever du soleil"></div>
          <div class="container">
            <div class="row align-items-center">
              <div class="col-12 col-xl-6">
                <div class="slide-content">
                  <span class="slide-subtitle">Royaume de Mahou Adimoula</span>
                  <h3 class="slide-title">ERABA : Votre porte vers l'Amour, le Bonheur et l'Abondance.</h3>
                  <p class="slide-desc">ERABA vous accompagne pour révéler le paradis qui est en vous. Le Vodoun est sacré, il contient la parole vivante et les clés pour réussir votre vie sur terre.</p>
                  <div class="d-flex flex-wrap align-items-center">
                    <a href="{{ route('enseignements.guidance') }}" class="btn btn-primary btn-xl btn-xhight mr-30">
                      <span>Découvrir les Enseignements</span>
                      <i class="icon-arrow-right-up"></i>
                    </a>
                    <a href="{{ route('a-propos.histoire') }}" class="btn btn-white btn-xhight">
                      <span>Notre Histoire</span>
                    </a>
                  </div>
                </div><!-- /.slide-content -->
              </div><!-- /.col-xl-7 -->
            </div><!-- /.row -->
          </div><!-- /.container -->
        </div><!-- /.slide-item -->
        <div class="slide-item bg-overlay align-v-h">
          <div class="bg-img"><img src="{{ asset('assets/images/sliders/1.jpg') }}" alt="Guide spirituel Edomahoussi" title="Guide spirituel Edomahoussi"></div>
          <div class="container">
            <div class="row align-items-center">
              <div class="col-12 col-xl-6">
                <div class="slide-content">
                  <span class="slide-subtitle">Le chemin révélé par Mahou-Adimoula</span>
                  <h2 class="slide-title">Le Vodoun est Sacré, Source de Vie pour l'Humanité.</h2>
                  <p class="slide-desc">Les vérités cachées pendant des siècles vous sont enfin révélées. Grâce aux 16 principes, créez sur terre votre propre paradis. Nul n'est voué à l'échec.</p>
                  <div class="d-flex flex-wrap align-items-center">
                    <a href="{{ route('enseignements.principes') }}" class="btn btn-primary btn-xl btn-xhight mr-30">
                      <span>Les 16 Principes</span>
                      <i class="icon-arrow-right-up"></i>
                    </a>
                    <a href="{{ route('contact') }}" class="btn btn-white btn-xhight">
                      <span>Nous Contacter</span>
                    </a>
                  </div>
                </div><!-- /.slide-content -->
              </div><!-- /.col-xl-7 -->
            </div><!-- /.row -->
          </div><!-- /.container -->
        </div>

        <div class="slide-item bg-overlay align-v-h">
          <div class="bg-img"><img src="{{ asset('assets/images/sliders/3.jpg') }}" alt="Sanctuaire SOCLOGBO au lever du soleil" title="Sanctuaire SOCLOGBO au lever du soleil"></div>
          <div class="container">
            <div class="row align-items-center">
              <div class="col-12 col-xl-6">
                <div class="slide-content">
                  <span class="slide-subtitle">Royaume de Mahou Adimoula</span>
                  <h3 class="slide-title">ERABA : Votre porte vers l'Amour, le Bonheur et l'Abondance.</h3>
                  <p class="slide-desc">ERABA vous accompagne pour révéler le paradis qui est en vous. Le Vodoun est sacré, il contient la parole vivante et les clés pour réussir votre vie sur terre.</p>
                  <div class="d-flex flex-wrap align-items-center">
                    <a href="{{ route('enseignements.guidance') }}" class="btn btn-primary btn-xl btn-xhight mr-30">
                      <span>Découvrir les Enseignements</span>
                      <i class="icon-arrow-right-up"></i>
                    </a>
                    <a href="{{ route('a-propos.histoire') }}" class="btn btn-white btn-xhight">
                      <span>Notre Histoire</span>
                    </a>
                  </div>
                </div><!-- /.slide-content -->
              </div><!-- /.col-xl-7 -->
            </div><!-- /.row -->
          </div><!-- /.container -->
        </div><!-- /.slide-item -->
        <div class="slide-item bg-overlay align-v-h">
          <div class="bg-img"><img src="{{ asset('assets/images/sliders/4.jpg') }}" alt="Guide spirituel Edomahoussi" title="Guide spirituel Edomahoussi"></div>
          <div class="container">
            <div class="row align-items-center">
              <div class="col-12 col-xl-6">
                <div class="slide-content">
                  <span class="slide-subtitle">Le chemin révélé par Mahou-Adimoula</span>
                  <h2 class="slide-title">Le Vodoun est Sacré, Source de Vie pour l'Humanité.</h2>
                  <p class="slide-desc">Les vérités cachées pendant des siècles vous sont enfin révélées. Grâce aux 16 principes, créez sur terre votre propre paradis. Nul n'est voué à l'échec.</p>
                  <div class="d-flex flex-wrap align-items-center">
                    <a href="{{ route('enseignements.principes') }}" class="btn btn-primary btn-xl btn-xhight mr-30">
                      <span>Les 16 Principes</span>
                      <i class="icon-arrow-right-up"></i>
                    </a>
                    <a href="{{ route('contact') }}" class="btn btn-white btn-xhight">
                      <span>Nous Contacter</span>
                    </a>
                  </div>
                </div><!-- /.slide-content -->
              </div><!-- /.col-xl-7 -->
            </div><!-- /.row -->
          </div><!-- /.container -->
        </div>

        <!-- /.slide-item -->
      </div><!-- /.carousel -->
    </section><!-- /.slider -->

    <!-- ======================
      fancybox layout3 - Nos Valeurs Fondamentales
      ========================= -->
    <section class="fancybox-layout3 fancybox-light bg-overlay bg-overlay-secondary-gradient pt-70">
      <div class="bg-img"><img src="{{ asset('assets/images/backgrounds/6.jpg') }}" alt="texture de roche naturelle" title="texture de roche naturelle"></div>
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-6 col-sm-6 col-md-3 col-lg-3 col-xl-3 col-xxl-2">
            <div class="fancybox-item">
              <div class="fancybox-icon mb-0"><i class="fas fa-heart"></i></div>
              <h4 class="fancybox-title mb-0">Amour & <br> Compassion</h4>
            </div>
          </div>
          <div class="col-6 col-sm-6 col-md-3 col-lg-3 col-xl-3 col-xxl-2">
            <div class="fancybox-item">
              <div class="fancybox-icon mb-0"><i class="fas fa-key"></i></div>
              <h4 class="fancybox-title mb-0">Vérité & <br> Connaissance</h4>
            </div>
          </div>
          <div class="col-6 col-sm-6 col-md-3 col-lg-3 col-xl-3 col-xxl-2">
            <div class="fancybox-item">
              <div class="fancybox-icon mb-0"><i class="fas fa-leaf"></i></div>
              <h4 class="fancybox-title mb-0">Abondance & <br> Prospérité</h4>
            </div>
          </div>
          <div class="col-6 col-sm-6 col-md-3 col-lg-3 col-xl-3 col-xxl-2">
            <div class="fancybox-item">
              <div class="fancybox-icon mb-0"><i class="fas fa-shield-alt"></i></div>
              <h4 class="fancybox-title mb-0">Protection & <br> Sécurité</h4>
            </div>
          </div>
          <div class="col-6 col-sm-6 col-md-3 col-lg-3 col-xl-3 col-xxl-2">
            <div class="fancybox-item">
              <div class="fancybox-icon mb-0"><i class="fas fa-seedling"></i></div>
              <h4 class="fancybox-title mb-0">Héritage & <br> Pérennité</h4>
            </div>
          </div>
          <div class="col-6 col-sm-6 col-md-3 col-lg-3 col-xl-3 col-xxl-2">
            <div class="fancybox-item">
              <div class="fancybox-icon mb-0"><i class="fas fa-hands-helping"></i></div>
              <h4 class="fancybox-title mb-0">Guidance & <br> Soutien</h4>
            </div>
          </div>
        </div><!-- /.row -->
      </div><!-- /.container -->
      <div class="curve-top-shape">
        <svg class="curve-svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" preserveAspectRatio="none">
          <path class="curve-path" d="M1000,4.3V0H0v4.3C0.9,23.1,126.7,99.2,500,100S1000,22.7,1000,4.3z"></path>
        </svg>
      </div><!-- /.curve -->
    </section><!-- /.fancybox-layout3 -->

    <!-- ========================
      services layout 8 - Nos Piliers
    =========================== -->
        <section class="services-layout8 pt-0 pb-30 border-bottom">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-sm-12 col-md-6 col-lg-4">
            <div class="service-item d-flex">
              <div class=" service-img">
                <img src="{{ asset('assets/images/services/23.jpg') }}" alt="Guidance spirituelle et purification" title="Guidance spirituelle et purification" loading="lazy" decoding="async">
              </div>
              <div class="service-body">
                <h4 class="service-title">Guidance & Purification Personnelle</h4>
                <p class="service-desc">Nous vous accompagnons sur votre chemin de vie pour vous libérer des maux et atteindre le succès.</p>
                <a href="{{ route('enseignements.guidance') }}" class="btn btn-primary btn-link">
                  <span>En savoir plus</span><i class="icon-arrow-right-up"></i>
                </a>
              </div>
            </div>
          </div>
          <div class="col-sm-12 col-md-6 col-lg-4">
            <div class="service-item d-flex">
              <div class=" service-img">
                <img src="{{ asset('assets/images/services/24.jpg') }}" alt="Enseignements et sagesse ancestrale" title="Enseignements et sagesse ancestrale" loading="lazy" decoding="async">
              </div>
              <div class="service-body">
                <h4 class="service-title">Enseignements & Sagesse Ancestrale</h4>
                <p class="service-desc">Découvrez les 16 principes de Mahou-Adimoula et la parole vivante du Vodoun pour transformer votre réalité.</p>
                <a href="{{ route('enseignements.principes') }}" class="btn btn-primary btn-link">
                  <span>Découvrir les principes</span><i class="icon-arrow-right-up"></i>
                </a>
              </div>
            </div>
          </div>
          <div class="col-sm-12 col-md-6 col-lg-4">
            <div class="service-item d-flex">
              <div class=" service-img">
                <img src="{{ asset('assets/images/services/25.jpg') }}" alt="Sanctuaire sacré de SOCLOGBO" title="Sanctuaire sacré de SOCLOGBO" loading="lazy" decoding="async">
              </div>
              <div class="service-body">
                <h4 class="service-title">Visite du Sanctuaire Sacré SOCLOGBO</h4>
                <p class="service-desc">Venez vous ressourcer dans un lieu chargé d'histoire et de bénédictions, protégé depuis 1672.</p>
                <a href="{{ route('soutenir.visite') }}" class="btn btn-primary btn-link">
                  <span>Planifier une visite</span><i class="icon-arrow-right-up"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
        <div class="row align-items-center">
          <div class="col-12 col-xl-6 offset-xl-3 px-xl-4 text-center">
            <p class="px-xl-5 fw-bold mb-0">ERABA est un royaume de vérité qui vous donnera tout ce que vous voulez pour créer votre paradis. Votre paradis se trouve dans votre coeur.
              <a href="{{ route('enseignements.guidance') }}" class="btn btn-primary btn-link btn-underlined">Découvrez Nos Enseignements</a>
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- ========================
      About Layout 1 - Notre Histoire
    =========================== -->
    <section class="about-layout1  overflow-x-hidden pb-90">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-sm-12 col-md-12 col-lg-6 col-xl-7">
            <div class="heading-layout2">
              <h2 class="heading-subtitle">La Naissance d'une Mission Divine
              </h2>
              <h3 class="heading-title mb-50">Guidé par la parole de Dagbo Cica, le 5ème guide spirituel Edomahoussi a fondé ERABA.
              </h3>
            </div><!-- /heading -->
            <div class="about-img">
              <img src="{{ asset('assets/images/about/1.jpg') }}" alt="Illustration de la vision d'Edomahoussi" class="w-100" title="Illustration de la vision d'Edomahoussi" loading="lazy" decoding="async">
              <div class="about-banner">
                <h4 class="banner-text mb-0">"Si tu ne fais pas cette mission, le monde aura du pouvoir sur toi, mais si tu la fais, tu sauveras le monde entier."</h4>
              </div>
            </div>
          </div>
          <div class="col-sm-12 col-md-12 col-lg-6 col-xl-5">
            <div class="about-text">
              <p class="color-primary-200 mb-30">Après des années d'errance et d'épreuves, Edomahoussi reçut en songe un message de Dagbo Cica. Cette révélation fut le point de départ d'une mission divine : la création d'ERABA pour guider l'humanité vers son succès.
              </p>
              <p class="mb-30">En tant que 5ème guide spirituel, j'ai été choisi pour administrer les biens de la divinité SOCLOGBO, une roche mystique source de bénédiction, protection et abondance. Notre mission est de faire pérenniser ce patrimoine en une véritable zone d'éveil spirituel.
              </p>
              <div class="d-flex flex-wrap align-items-center mb-50">
                <a href="{{ route('a-propos.guide') }}" class="btn btn-primary mr-30">
                  <span>Qui est Edomahoussi ?</span>
                  <i class="icon-arrow-right-up"></i>
                </a>
                <div class="d-flex">
                  <div class="author-thumb mr-10">
                    <img src="{{ asset('assets/images/testimonials/thumbs/1.jpg') }}" class="rounded-circle" alt="Portrait du guide spirituel Edomahoussi" title="Portrait du guide spirituel Edomahoussi" loading="lazy" decoding="async">
                  </div>
                  <img src="{{ asset('assets/images/about/signature.png') }}" alt="Signature d'Edomahoussi" style="width: 134px; height: 68px;" title="Signature d'Edomahoussi" loading="lazy" decoding="async">
                </div>
              </div>
              <ul class="features-list-layout3 list-unstyled">
                <li class="feature-item">
                  <h4 class="feature-title mb-0">Guidé par la sagesse ancestrale</h4>
                </li>
                <li class="feature-item">
                  <h4 class="feature-title mb-0">Une mission pour le bonheur de l'humanité</h4>
                </li>
              </ul>
            </div>
          </div>
        </div><!-- /.row -->
      </div><!-- /.container -->
    </section><!-- /.About Layout 1 -->
    
    <!-- ========================
      Section FAQ
    =========================== -->
    <section class="banner-layout1 pt-0 pb-130">
      <div class="container">
        <div class="row">
          <div class="col-sm-12 col-md-12 col-lg-6 col-xl-6">
            <div class="banner-text">
              <div class="heading-layout2 mb-50">
                <h2 class="heading-subtitle">Questions Fréquemment Posées</h2>
                <h3 class="heading-title">Éclaircissements sur notre mission et nos croyances.</h3>
                <p class="heading-desc">Nous répondons ici aux questions les plus courantes pour vous aider à mieux comprendre la voie que propose ERABA et la profondeur de nos enseignements.
                </p>
                <p class="heading-desc">Le Vodoun est une parole vivante, une source de vie pour l'humanité.</p>
              </div><!-- /.heading-layout2 -->
              <nav class="nav custom-accordion-tabs flex-column">
                <a class="accordion-item opened active" data-bs-toggle="tab" href="#faq1">
                  <div class="accordion-header"><h4 class="accordion-title">Qu'est-ce que le Vodoun pour ERABA ?</h4></div>
                  <div class="accordion-body"><p>Pour nous, le Vodoun est sacré. Il contient la parole vivante et les vérités cachées pendant des siècles. Ce n'est pas une magie noire, mais un chemin de connaissance de soi et de connexion au divin pour atteindre le succès et le bonheur.</p></div>
                </a>
                <a class="accordion-item" data-bs-toggle="tab" href="#faq2">
                  <div class="accordion-header"><h4 class="accordion-title">Comment puis-je "créer mon paradis" ?</h4></div>
                  <div class="accordion-body"><p>Votre paradis réside dans votre cœur. Le créer signifie aligner votre vie avec vos désirs les plus profonds d'amour, de bonheur et d'abondance. Les enseignements d'ERABA et les 16 principes sont la clé pour déverrouiller ce potentiel.</p></div>
                </a>
                <a class="accordion-item" data-bs-toggle="tab" href="#faq3">
                  <div class="accordion-header"><h4 class="accordion-title">Quel est le rôle du sanctuaire SOCLOGBO ?</h4></div>
                  <div class="accordion-body"><p>Le sanctuaire est un lieu de pouvoir et de ressourcement. Sa roche, son palmier et son étang sont des sources de bénédictions, de purification et de protection. C'est un patrimoine vivant qui ancre notre spiritualité dans la terre.</p></div>
                </a>
                <a class="accordion-item" data-bs-toggle="tab" href="#faq4">
                  <div class="accordion-header"><h4 class="accordion-title">ERABA est-elle une religion ?</h4></div>
                  <div class="accordion-body"><p>ERABA est une organisation non gouvernementale qui transmet une voie spirituelle et culturelle. Nous accompagnons les hommes sur le chemin de leur succès, quelle que soit leur religion, en se basant sur les principes universels de Mahou-Adimoula.</p></div>
                </a>
                <a class="accordion-item" data-bs-toggle="tab" href="#faq5">
                  <div class="accordion-header"><h4 class="accordion-title">Comment puis-je devenir un initié ?</h4></div>
                  <div class="accordion-body"><p>Le chemin commence par un premier pas sincère. Vous pouvez remplir le formulaire sur notre page <a href="{{ route('soutenir.initie') }}">"Devenir Initié"</a>. Un guide vous contactera pour un entretien confidentiel afin de comprendre votre démarche et vous orienter.</p></div>
                </a>

              </nav>
            </div>
          </div>
          <div class="col-sm-12 col-md-12 col-lg-6 col-xl-6">
            <div class="tab-content">
              <div class="tab-pane fade show active" id="faq1">
                <div class="banner-img">
                  <img src="{{ asset('assets/images/banners/1.jpg') }}" alt="Symboles spirituels du Vodoun" class="w-100 rounded-1" title="Symboles spirituels du Vodoun" loading="lazy" decoding="async">
                </div>
              </div>
              <div class="tab-pane fade" id="faq2">
                <div class="banner-img">
                  <img src="{{ asset('assets/images/banners/1.jpg') }}" alt="Personne en méditation, créant son paradis intérieur" class="w-100 rounded-1" title="Personne en méditation, créant son paradis intérieur" loading="lazy" decoding="async">
                  <div class="cta-banner">
                    <div class="cta-icon"><i class="fas fa-heart"></i></div>
                    <h4 class="cta-title mb-0">Le bonheur et l'abondance sont des droits de naissance accessibles à tous.</h4>
                  </div>
                </div>
              </div>
              <div class="tab-pane fade" id="faq3">
                <div class="banner-img">
                  <img src="{{ asset('assets/images/banners/1.jpg') }}" alt="Le sanctuaire SOCLOGBO, lieu de force et de protection" class="w-100 rounded-1" title="Le sanctuaire SOCLOGBO, lieu de force et de protection" loading="lazy" decoding="async">
                  <div class="cta-banner">
                    <div class="cta-icon"><i class="fas fa-landmark"></i></div>
                    <h4 class="cta-title mb-0">Un héritage ancestral qui sert de refuge et de source de bénédictions.</h4>
                  </div>
                </div>
              </div>
              <div class="tab-pane fade" id="faq4">
                <div class="banner-img">
                  <img src="{{ asset('assets/images/banners/1.jpg') }}" alt="Communauté unie par des valeurs spirituelles" class="w-100 rounded-1" title="Communauté unie par des valeurs spirituelles" loading="lazy" decoding="async">
                  <div class="cta-banner">
                    <div class="cta-icon"><i class="fas fa-globe-africa"></i></div>
                    <h4 class="cta-title mb-0">Une voie universelle pour accompagner tous les êtres humains vers leur succès.</h4>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ========================
     clients - Nos Initiés et Témoins
    =========================== -->
    <section class="clients pt-40 pb-40 border-bottom">
      <div class="container">
        <div class="row text-center mb-40">
          <div class="col-12">
            <h2 class="heading-title">Paroles d'Initiés</h2>
            <p class="heading-desc">Ils ont suivi les enseignements d'ERABA et témoignent de leur transformation.</p>
          </div>
        </div>
        <div class="row align-items-center">
          <div class="col-12" style="margin-top: -125px; margin-bottom: -125px;">
            <div class="slick-carousel"
              data-slick='{"slidesToShow": 6, "arrows": false, "dots": false, "autoplay": true,"autoplaySpeed": 2000, "infinite": true, "responsive": [ {"breakpoint": 992, "settings": {"slidesToShow": 3}}, {"breakpoint": 767, "settings": {"slidesToShow": 2}}, {"breakpoint": 480, "settings": {"slidesToShow": 2}}]}' >
              <div class="client"><img src="{{ asset('assets/images/clients/1.jpg') }}" alt="Symbole de communauté" title="Symbole de communauté" loading="lazy" decoding="async"></div>
              <div class="client"><img src="{{ asset('assets/images/clients/2.jpg') }}" alt="Symbole de famille" title="Symbole de famille" loading="lazy" decoding="async"></div>
              <div class="client"><img src="{{ asset('assets/images/clients/3.jpg') }}" alt="Symbole de sagesse" title="Symbole de sagesse" loading="lazy" decoding="async"></div>
              <div class="client"><img src="{{ asset('assets/images/clients/4.jpg') }}" alt="Symbole de prospérité" title="Symbole de prospérité" loading="lazy" decoding="async"></div>
              <div class="client"><img src="{{ asset('assets/images/clients/5.jpg') }}" alt="Symbole de paix intérieure" title="Symbole de paix intérieure" loading="lazy" decoding="async"></div>
              <div class="client"><img src="{{ asset('assets/images/clients/6.jpg') }}" alt="Symbole d'harmonie" title="Symbole d'harmonie" loading="lazy" decoding="async"></div>
              <div class="client"><img src="{{ asset('assets/images/clients/4.jpg') }}" alt="Symbole de gratitude" title="Symbole de gratitude" loading="lazy" decoding="async"></div>
              <div class="client"><img src="{{ asset('assets/images/clients/7.jpg') }}" alt="Symbole de gratitude" title="Symbole de gratitude" loading="lazy" decoding="async"></div>
              <div class="client"><img src="{{ asset('assets/images/clients/8.jpg') }}" alt="Symbole de gratitude" title="Symbole de gratitude" loading="lazy" decoding="async"></div>
            </div><!-- /.carousel -->
          </div><!-- /.col-xl-8 -->
        </div><!-- /.row -->
      </div><!-- /.container -->
    </section><!-- /.clients -->


    <!-- ========================
      Blog Grid - Nos Actualités
    ========================= -->
    <section class="blog-layout2">
      <div class="container">
        <div class="row">
          <div class="col-12">
            <div class="heading-layout2">
              <h2 class="heading-title mb-50">Nos Dernières Actualités et Réflexions</h2>
            </div>
          </div><!-- /.col-12 -->
        </div><!-- /.row -->
        <div class="row">
          <div class="col-sm-12 col-md-12 col-lg-12 col-xl-7">
            <!-- Post Item featured -->
            <div class="post-item featured-post">
              <div class="bg-img"><img src="{{ asset('assets/images/sliders/6.jpg') }}" alt="Cérémonie de célébration au sanctuaire" title="Cérémonie de célébration au sanctuaire"></div>
              <div class="post-body">
                <div class="post-meta-cat"><a href="#">Communauté</a><a href="#">Célébration</a></div>
                <h4 class="post-title"><a href="#">Célébration annuelle au Sanctuaire SOCLOGBO : un moment de partage et de bénédiction.</a></h4>
                <p class="post-desc">Retour sur notre dernière grande cérémonie, un moment fort qui a rassemblé des centaines de personnes venues chercher la purification, la protection et l'abondance auprès des sources sacrées...</p>
                <div class="post-meta d-flex align-items-center mt-0">
                  <span class="post-meta-date">24 Fév, 2024</span>
                  <a class="post-meta-author" href="#">Edomahoussi</a>
                </div>
              </div><!-- /.post-body -->
            </div><!-- /.post-item -->
          </div><!-- /.col-xl-7 -->
          <div class="col-sm-12 col-md-12 col-lg-12 col-xl-5">
            <div class="posts-wrap">
              <!-- Post Item #1 -->
              <div class="post-item">
                <div class="post-body">
                  <div class="post-meta-cat"><a href="#">Enseignements</a><a href="#">Sagesse</a></div>
                  <h4 class="post-title"><a href="#">Comprendre le 5ème principe de Mahou-Adimoula : La puissance de la parole.</a></h4>
                  <div class="post-meta d-flex align-items-center border-top-0 pt-0 mt-0">
                    <span class="post-meta-date">6 Mai 2024</span><a class="post-meta-author" href="#">ERABA</a>
                  </div>
                </div>
              </div>
              <!-- Post Item #2 -->
              <div class="post-item">
                <div class="post-body">
                  <div class="post-meta-cat"><a href="#">Histoire</a><a href="#">Patrimoine</a></div>
                  <h4 class="post-title"><a href="#">La roche qui protégeait le peuple de Danhomey : l'histoire méconnue de SOCLOGBO.</a></h4>
                  <div class="post-meta d-flex align-items-center border-top-0 pt-0 mt-0">
                    <span class="post-meta-date">27 Jan 2024</span><a class="post-meta-author" href="#">ERABA</a>
                  </div>
                </div>
              </div>
              <!-- Post Item #3 -->
              <div class="post-item">
                <div class="post-meta-cat"><a href="#">Témoignage</a><a href="#">Transformation</a></div>
                <div class="post-body">
                  <h4 class="post-title"><a href="#">Comment j'ai créé mon paradis : Le témoignage émouvant de Aïcha.</a></h4>
                  <div class="post-meta d-flex align-items-center border-top-0 pt-0 mt-0">
                    <span class="post-meta-date">13 Jan 2024</span><a class="post-meta-author" href="#">ERABA</a>
                  </div>
                </div>
              </div>
              <a href="{{ route('actualites') }}" class="btn btn-primary btn-wide ">
                <span>Voir toutes les actualités</span>
                <i class="icon-arrow-right-up rotate-right-45"></i>
              </a>
            </div><!-- /.posts-wrap -->
          </div><!-- /.col-xl-5 -->
        </div><!-- /.row -->
      </div><!-- /.container -->
    </section><!-- /.blog-Grid -->


    <section class="work-process-layout2 section-with-space-start pt-140 pb-0 bg-overlay">
      <div class="bg-img"><img src="{{ asset('assets/images/backgrounds/3.jpg') }}" alt="Texture de roche ancienne" title="Texture de roche ancienne"></div>
      <div class="container-fluid">
        <div class="row">
          <div class="col-sm-12 col-md-12 col-lg-5 col-xl-6">
            <div class="heading heading-layout2 heading-light mb-50">
              <h2 class="heading-subtitle">CONNAIS-TU ERABA ?</h2>
              <h3 class="heading-title">EDOMAHOUSSI : ROYAUME D’AMOUR DU BONHEUR ET DE L’ABONDANCE</h3>
            </div>
          </div>
        </div>
        <div class="row align-items-center">
          <div class="col-sm-12 col-md-12 col-lg-12 col-xl-4">
            <div class="heading heading-layout2 heading-light mw-350">
              <p class="heading-desc fw-bold">L'histoire du sanctuaire remonte à 1672. Il fut un lieu de vie harmonieuse avant que les habitants ne rejoignent la terre en 1800. Son esprit et sa puissance, eux, sont restés intacts, veillés par le Guide Edomahoussi.
              </p>
              <a href="{{ route('a-propos.guide') }}" class="btn btn-white-style2 btn-wide mt-20 mb-30"><span>Le Gardien du Lieu</span><i class="icon-arrow-right-up rotate-right-45"></i></a>
            </div>
          </div>
          <div class="col-sm-12 col-md-12 col-lg-12 col-xl-8">
            <div class="highlights-banner">
              <div class="row align-items-center">
                <div class="col-sm-12 col-md-6">
                  <nav class="nav process-tabs flex-column mw-350">
                    <a class="nav-link active" data-bs-toggle="tab" href="#step1">Organiser votre visite</a>
                    <a class="nav-link" data-bs-toggle="tab" href="#step2">Règles du lieu sacré</a>
                    <a class="nav-link" data-bs-toggle="tab" href="#step3">Comment s'y rendre ?</a>
                    <a class="nav-link" data-bs-toggle="tab" href="#step4">Faire un don pour la pérennisation</a>
                  </nav>
                </div>
                <div class="col-sm-12 col-md-6">
                  <div class="tab-content">
                    <div class="tab-pane fade show active" id="step1">
                      <div class="process-item">
                        <h4 class="process-title">Organiser Votre Visite</h4>
                        <p class="process-desc">Le sanctuaire est ouvert à tous ceux qui viennent avec un cœur pur. Pour les visites de groupe ou les demandes de rituels spécifiques, il est recommandé de nous contacter à l'avance.</p>
                        <a href="{{ route('contact') }}" class="btn btn-white btn-link btn-underlined"><span>Nous Contacter</span><i class="icon-arrow-right-up rotate-right-45"></i></a>
                        <div class="process-icon"><i class="fas fa-calendar-alt"></i></div>
                      </div>
                    </div>
                    <div class="tab-pane fade" id="step2">
                      <div class="process-item">
                        <h4 class="process-title">Règles du Lieu Sacré</h4>
                        <p class="process-desc">Le respect est primordial. Une tenue correcte est exigée. Il est interdit de prélever quoi que ce soit sans autorisation. Le silence et la méditation sont encouragés pour ressentir l'énergie du lieu.</p>
                        <div class="process-icon"><i class="fas fa-hands"></i></div>
                      </div>
                    </div>
                    <div class="tab-pane fade" id="step3">
                      <div class="process-item" id="acces">
                        <h4 class="process-title">Comment s'y Rendre ?</h4>
                        <p class="process-desc">Le sanctuaire est situé dans la zone Nago, à Doudoua, Bénin. Des indications précises peuvent vous être fournies par téléphone. Nous pouvons aider à organiser le transport depuis les villes voisines.</p>
                        <a href="#" class="btn btn-white btn-link btn-underlined"><span>Voir sur une carte</span><i class="icon-arrow-right-up rotate-right-45"></i></a>
                        <div class="process-icon"><i class="fas fa-map-marked-alt"></i></div>
                      </div>
                    </div>
                    <div class="tab-pane fade" id="step4">
                      <div class="process-item">
                        <h4 class="process-title">Soutenir le Sanctuaire</h4>
                        <p class="process-desc">La pérennisation de ce patrimoine est notre priorité. Chaque don contribue à l'entretien du site, à la protection de son écosystème et à la transmission de son histoire.</p>
                        <a href="{{ route('soutenir.don') }}" class="btn btn-white btn-link btn-underlined"><span>Faire un Don</span><i class="icon-arrow-right-up rotate-right-45"></i></a>
                        <div class="process-icon"><i class="fas fa-donate"></i></div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

@endsection