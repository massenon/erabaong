{{-- Carte KPI. Variables : $label, $value, $delta (float|null), $icon, $color, $lowerIsBetter (bool), $sub (texte secondaire) --}}
@php
    $lowerIsBetter = $lowerIsBetter ?? false;
    $improving = $delta === null ? true : ($lowerIsBetter ? $delta <= 0 : $delta >= 0);
@endphp
<div class="card h-100">
    <div class="card-body">
        <div class="d-flex">
            <div class="flex-grow-1">
                <span class="text-muted text-uppercase fs-12 fw-bold">{{ $label }}</span>
                <h3 class="mb-1 mt-1">{{ $value }}</h3>
                <div class="fs-13">
                    @if($delta === null)
                        <span class="text-muted">Nouveau (pas de données avant)</span>
                    @elseif($delta == 0)
                        <span class="text-muted">= stable vs période préc.</span>
                    @else
                        <span class="{{ $improving ? 'text-success' : 'text-danger' }} fw-semibold">
                            {{ $delta > 0 ? '▲ +' : '▼ ' }}{{ number_format($delta, 1, ',', ' ') }}%
                        </span>
                        <span class="text-muted">vs période préc.</span>
                    @endif
                </div>
                @if(!empty($sub))
                    <div class="text-muted fs-12 mt-1">{{ $sub }}</div>
                @endif
            </div>
            <div class="align-self-start flex-shrink-0"><i data-feather="{{ $icon }}" class="icon-lg icon-dual-{{ $color ?? 'primary' }}"></i></div>
        </div>
    </div>
</div>
