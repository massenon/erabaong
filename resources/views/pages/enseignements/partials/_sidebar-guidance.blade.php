<div class="sidebar has-marign-end sticky-top mb-50">
  <div class="widget widget-categories">
    <h2 class="widget-title">Nos Guidances</h2>
    <div class="widget-content">
      <ul class="list-unstyled mb-0">
        <li><a href="{{ route('enseignements.consultation') }}" class="{{ request()->routeIs('enseignements.consultation') ? 'active' : '' }}"><span class="cat-title">Consultation Personnelle</span><i class="icon-arrow-right-up"></i></a></li>
        <li><a href="{{ route('enseignements.bain-de-purification') }}" class="{{ request()->routeIs('enseignements.bain-de-purification') ? 'active' : '' }}"><span class="cat-title">Bain de Purification</span><i class="icon-arrow-right-up"></i></a></li>
        <li><a href="{{ route('enseignements.rituels-de-benediction') }}" class="{{ request()->routeIs('enseignements.rituels-de-benediction') ? 'active' : '' }}"><span class="cat-title">Rituels de Bénédiction</span><i class="icon-arrow-right-up"></i></a></li>
        <li><a href="{{ route('enseignements.desenvoutement') }}" class="{{ request()->routeIs('enseignements.desenvoutement') ? 'active' : '' }}"><span class="cat-title">Désenvoûtement</span><i class="icon-arrow-right-up"></i></a></li>
      </ul>
    </div>
  </div>
  <div class="widget widget-banner bg-overlay bg-overlay-secondary overflow-hidden rounded-1">
    <div class="bg-img"><img width="548" height="599" loading="lazy" decoding="async" src="{{ asset('assets/images/banners/4.webp') }}" alt="Le Guide Edomahoussi" title="Le Guide Edomahoussi"></div>
    <div class="widget-content">
      <h2 class="widget-title">Pourquoi Consulter ?</h2>
      <p class="widget-desc">Si vous vous sentez bloqué, si vous faites face à un choix difficile, ou si vous cherchez simplement à mieux vous comprendre, une consultation peut apporter la lumière nécessaire pour avancer.</p>
      <a href="{{ route('a-propos.guide') }}" class="btn btn-white-style2 mt-30 btn-block"><span>Rencontrer le Guide</span><i class="icon-arrow-right-up"></i></a>
    </div>
  </div>
  <div class="widget widget-download">
    <h2 class="widget-title">Ressources Utiles</h2>
    <a href="{{ route('enseignements.principes') }}" class="btn btn-primary-200 btn-block"><i class="fas fa-book-open btn-icon"></i><span class="btn-text">Nos Enseignements</span></a>
    <a href="{{ route('faq') }}" class="btn btn-primary-200 btn-block"><i class="fas fa-question-circle btn-icon"></i><span class="btn-text">Consulter la FAQ</span></a>
  </div>
</div>