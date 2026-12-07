{{-- Module « jq » : jQuery, Nice Select, Slick et Magnific Popup. Chargé seulement par les pages dont une liste déroulante,
     un carrousel ou une fenêtre est visible dès l'ouverture ; les autres pages ne téléchargent ni n'exécutent jQuery
     (core.js le charge à la demande, par exemple à l'approche d'un carrousel plus bas dans la page).
     « defer » : le script s'exécute après le bundle principal, avant DOMContentLoaded. --}}
@push('scripts')
<script src="{{ asset('assets/js/jq.min.js') }}?v={{ @filemtime(public_path('assets/js/jq.min.js')) }}" nonce="{{ $cspNonce ?? '' }}" defer></script>
@endpush
