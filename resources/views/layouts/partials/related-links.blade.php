{{-- Maillage interne : liens contextuels vers les pages proches (voir App\Support\InternalLinks). --}}
@php
    $relatedSections = \App\Support\InternalLinks::sections(
        request()->route()?->getName(),
        $post ?? null,
        $product ?? null
    );
@endphp
@foreach($relatedSections as $section)
<section class="related-links" aria-labelledby="related-title-{{ $loop->index }}">
  <div class="container">
    <h2 class="related-links-title" id="related-title-{{ $loop->index }}">{{ $section['title'] }}</h2>
    <ul class="related-links-list list-unstyled">
      @foreach($section['links'] as $link)
      <li>
        <a href="{{ $link['url'] }}">{{ $link['label'] }}</a>
        @if($link['hint'])<span class="related-links-hint">{{ $link['hint'] }}</span>@endif
      </li>
      @endforeach
    </ul>
  </div>
</section>
@endforeach
