<div class="sidebar has-marign-end sticky-top mb-50">
  <div class="widget widget-categories">
    <h5 class="widget-title">Nos Enseignements</h5>
    <div class="widget-content">
      <ul class="list-unstyled mb-0">
        {{-- Lien vers les Principes --}}
        <li>
            <a href="{{ route('enseignements.principes') }}" class="{{ request()->routeIs('enseignements.principes') ? 'active' : '' }}">
                <span class="cat-title">Les Piliers de la Sagesse</span><i class="icon-arrow-right-up"></i>
            </a>
        </li>
        {{-- Lien vers la Guidance --}}
        <li>
            <a href="{{ route('enseignements.guidance') }}" class="{{ request()->routeIs('enseignements.guidance*') ? 'active' : '' }}">
                <span class="cat-title">Guidance & Rituels</span><i class="icon-arrow-right-up"></i>
            </a>
        </li>
      </ul>
    </div>
  </div>

  <div class="widget widget-banner bg-overlay bg-overlay-secondary overflow-hidden rounded-1">
    <div class="bg-img"><img width="548" height="599" loading="lazy" decoding="async" src="{{ asset('assets/images/banners/4.webp') }}" alt="Le Guide Edomahoussi"></div>
    <div class="widget-content">
      <h4 class="widget-title">Une Parole du Guide</h4>
      <p class="widget-desc">"Votre Paradis n'est pas une destination lointaine à atteindre, c'est une création quotidienne. Je suis là pour vous montrer comment devenir l'architecte de votre propre vie."</p>
      <a href="{{ route('a-propos.guide') }}" class="btn btn-white-style2 mt-30 btn-block"><span>Rencontrer le Guide</span><i class="icon-arrow-right-up"></i></a>
    </div>
  </div>

  <div class="widget widget-download">
    <h5 class="widget-title">Ressources Utiles</h5>
    <a href="{{ route('a-propos.temoignages') }}" class="btn btn-primary-200 btn-block"><i class="fas fa-comments btn-icon"></i><span class="btn-text">Lire les Témoignages</span></a>
    <a href="{{ route('faq') }}" class="btn btn-primary-200 btn-block"><i class="fas fa-question-circle btn-icon"></i><span class="btn-text">Consulter la FAQ</span></a>
  </div>
</div>