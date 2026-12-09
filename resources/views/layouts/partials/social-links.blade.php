{{-- Réseaux sociaux : liens saisis en administration (Paramètres). Un réseau sans adresse n'est pas affiché. --}}
@php
    $socials = array_filter([
        'Facebook' => [\App\Models\Setting::get('social_facebook'), 'fab fa-facebook-f'],
        'Twitter / X' => [\App\Models\Setting::get('social_twitter'), 'fab fa-twitter'],
        'YouTube' => [\App\Models\Setting::get('social_youtube'), 'fab fa-youtube'],
    ], fn ($s) => ! empty($s[0]));
@endphp
@if($socials)
<ul class="social-icons list-unstyled mb-0">
    @foreach($socials as $name => [$url, $icon])
    <li><a href="{{ $url }}" target="_blank" rel="noopener noreferrer" aria-label="ERABA sur {{ $name }} (nouvel onglet)" title="ERABA sur {{ $name }}"><i class="{{ $icon }}" aria-hidden="true"></i></a></li>
    @endforeach
</ul>{{-- /.social-icons --}}
@endif
