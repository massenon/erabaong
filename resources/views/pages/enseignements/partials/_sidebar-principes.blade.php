<div class="sidebar has-marign-end sticky-top mb-50">
  <div class="widget widget-categories">
    <h2 class="widget-title">Les Principes</h2>
    <div class="widget-content">
      <ul class="list-unstyled mb-0">
        <li><a href="{{ route('enseignements.les-16-principes') }}" class="{{ request()->routeIs('enseignements.les-16-principes') ? 'active' : '' }}"><span class="cat-title">Les 16 Principes de Mahou</span><i class="icon-arrow-right-up"></i></a></li>
        <li><a href="{{ route('enseignements.vodoun-parole-vivante') }}" class="{{ request()->routeIs('enseignements.vodoun-parole-vivante') ? 'active' : '' }}"><span class="cat-title">Le Vodoun, Parole Vivante</span><i class="icon-arrow-right-up"></i></a></li>
        <li><a href="{{ route('enseignements.creer-son-paradis') }}" class="{{ request()->routeIs('enseignements.creer-son-paradis') ? 'active' : '' }}"><span class="cat-title">Créer son Paradis sur Terre</span><i class="icon-arrow-right-up"></i></a></li>
      </ul>
    </div>
  </div>
  <div class="widget widget-banner bg-overlay bg-overlay-secondary overflow-hidden rounded-1">
    <div class="bg-img"><img width="548" height="599" loading="lazy" decoding="async" src="{{ asset('assets/images/banners/4.webp') }}" alt="Livre Sacré Vodoun" title="Livre Sacré Vodoun"></div>
    <div class="widget-content">
      <h2 class="widget-title">Le Livre Sacré "Vodoun"</h2>
      <p class="widget-desc">L'explication complète et détaillée des 16 principes se trouve dans le livre inspiré de Mahou-Adimoula, une source de sagesse inestimable pour les initiés.</p>
      <a href="{{ route('soutenir.initie') }}" class="btn btn-white-style2 mt-30 btn-block"><span>Devenir Initié</span><i class="icon-arrow-right-up"></i></a>
    </div>
  </div>
</div>