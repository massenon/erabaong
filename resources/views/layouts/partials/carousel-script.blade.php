{{-- Carrousels natifs (assets/js/carousel.js) : à inclure dans les seules pages qui ont un bloc .slick-carousel --}}
@push('scripts')
<script src="{{ asset('assets/js/carousel.min.js') }}?v={{ @filemtime(public_path('assets/js/carousel.min.js')) }}" nonce="{{ $cspNonce ?? '' }}" defer></script>
@endpush
