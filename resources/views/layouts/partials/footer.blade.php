<footer class="footer">
    <div class="footer-primary">
        <div class="container">
            <div class="row">
                <div class="col-12 col-lg-3">
                    <div class="footer-widget-about">
                        <h6 class="footer-widget-title">À Propos d'ERABA</h6>
                        <p class="footer-widget-desc color-gray-400">ERABA est une ONG qui accompagne les hommes sur le chemin de leur succès, en s'appuyant sur la sagesse ancestrale et la parole vivante de Mahou-Adimoula.</p>
                        <ul class="social-icons list-unstyled mb-0">
                            <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                            <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                            <li><a href="#"><i class="fab fa-youtube"></i></a></li>
                        </ul><!-- /.social-icons -->
                    </div><!-- /.footer-widget-about -->
                </div><!-- /.col-lg-3 -->
                <div class="col-6 col-lg-2">
                    <div class="footer-widget-nav">
                        <h6 class="footer-widget-title">Navigation</h6>
                        <nav>
                            <ul class="list-unstyled">
                                <li><a href="{{ route('a-propos.mission') }}">Notre Mission</a></li>
                                <li><a href="{{ route('a-propos.histoire') }}">Notre Histoire</a></li>
                                <li><a href="{{ route('a-propos.sanctuaire') }}">Le Sanctuaire</a></li>
                                <li><a href="{{ route('soutenir.don') }}">Nous Soutenir</a></li>
                            </ul>
                        </nav>
                    </div>
                </div><!-- /.col-lg-2 -->
                <div class="col-6 col-lg-2">
                    <div class="footer-widget-nav">
                        <h6 class="footer-widget-title">Enseignements</h6>
                        <nav>
                            <ul class="list-unstyled">
                                <li><a href="{{ route('enseignements.principes') }}">Les 16 Principes</a></li>
                                <li><a href="{{ route('enseignements.guidance') }}">Le Vodoun Sacré</a></li>
                                <li><a href="{{ route('a-propos.sanctuaire') }}#palmier">Le Palmier d'Abondance</a></li>
                                <li><a href="{{ route('a-propos.sanctuaire') }}#etang">L'Étang de Purification</a></li>
                            </ul>
                        </nav>
                    </div>
                </div><!-- /.col-lg-2 -->
                <div class="col-6 col-lg-2">
                    <div class="footer-widget-nav">
                        <h6 class="footer-widget-title">Liens Utiles</h6>
                        <nav>
                            <ul class="list-unstyled">
                                <li><a href="{{ route('contact') }}">Contact</a></li>
                                <li><a href="{{ route('a-propos.temoignages') }}">Témoignages</a></li>
                                <li><a href="{{ route('a-propos.galerie') }}">Galerie</a></li>
                                <li><a href="{{ route('soutenir.don') }}">Faire un Don</a></li>
                            @foreach(\App\Models\Page::footerLinks() as $footerPage)
                            <li class="nav-item"><a href="{{ route('cms.page', $footerPage->slug) }}">{{ $footerPage->title }}</a></li>
                        @endforeach
                        </ul>
                        </nav>
                    </div>
                </div><!-- /.col-lg-2 -->
                <div class="col-6 col-lg-3">
                    <div class="footer-widget-contact">
                        <h6 class="footer-widget-title">Contact Rapide</h6>
                        <p class="color-gray-400">Pour toute question ou besoin d'aide, n'hésitez pas à nous contacter.</p>
                        <ul class="contact-list list-unstyled">
                            @php
                                $siteEmail = \App\Models\Setting::get('contact_email', 'contact@erabaong.com');
                                $sitePhone = \App\Models\Setting::get('contact_phone', '+229 01 96 72 08 74');
                                $siteHours = \App\Models\Setting::get('opening_hours');
                            @endphp
                            <li>
                                <a href="mailto:{{ $siteEmail }}"><i class="contact-icon icon-email"></i> <span>{{ $siteEmail }}</span></a>
                            </li>
                            <li>
                                <a href="https://wa.me/{{ preg_replace('/\D+/', '', $sitePhone) }}"><i class="contact-icon icon-phone"></i> <span>{{ $sitePhone }}</span></a>
                            </li>
                            <li>
                                <a class="contact-address" href="{{ route('a-propos.sanctuaire') }}#acces">{{ \App\Models\Setting::get('contact_address', 'Sanctuaire SOCLOGBO, Doudoua, Zone Nago, Bénin.') }}</a>
                            </li>
                            @if($siteHours)
                            <li class="color-gray-400"><i class="contact-icon icon-clock"></i> <span>{!! nl2br(e($siteHours)) !!}</span></li>
                            @endif
                        </ul>

                        <form action="{{ route('newsletter.subscribe') }}" method="POST" class="mt-20" novalidate>
                            @csrf
                            <x-honeypot />
                            <label for="newsletter_email" class="footer-widget-title d-block mb-10">Newsletter</label>
                            @if(session('newsletter_success'))
                                <p class="color-gray-400" role="status">{{ session('newsletter_success') }}</p>
                            @endif
                            @error('newsletter_email')
                                <p class="text-danger" role="alert">{{ $message }}</p>
                            @enderror
                            <div class="d-flex">
                                <input type="email" id="newsletter_email" name="newsletter_email" class="form-control" placeholder="Votre e-mail" required autocomplete="email">
                                <button type="submit" class="btn btn-primary ml-10"><span>OK</span></button>
                            </div>
                        </form>
                    </div>
                </div><!-- /.col-lg-3 -->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </div><!-- /.footer-primary -->
    <div class="footer-secondary">
        <div class="container">
            <div class="row">
                <div class="col-12 d-flex flex-column align-items-center text-center">
                    <button class="scroll-btn" id="scrollTopBtn"><i class="btn-icon icon-arrow-up-long"></i><span class="btn-text">Retour en Haut</span></button>
                    <nav>
                        <ul class="list-unstyled footer-copyright-links d-flex flex-wrap justify-content-center">
                            @if(\App\Models\Setting::get('ga_measurement_id') || \App\Models\Setting::get('meta_pixel_id') || \App\Models\Setting::get('tawk_property_id'))
                            <li><a href="#" data-consent-reopen>Gérer les cookies</a></li>
                            @endif
                            <li><a href="{{ route('legal.mentions') }}">Mentions Légales</a></li>
                            <li><a href="{{ route('legal.confidentialite') }}">Politique de Confidentialité</a></li>
                            <li><a href="{{ route('legal.plan-site') }}">Plan du Site</a></li>
                        </ul>
                    </nav>
                    <div class="copyright-text">
                        <span>© 2025 ERABA, Tous Droits Réservés.</span>
                    </div>
                </div><!-- /.col-12 -->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </div><!-- /.footer-secondary -->
</footer>