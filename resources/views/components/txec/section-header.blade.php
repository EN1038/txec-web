@props([
    'title',
    'subtitle' => null,
    'eyebrow' => null,
    'accent' => null,
    'center' => false,
    'centered' => false // Support both
])

@php
    $isCentered = $center || $centered;
    
    // If accent is provided, we'll try to highlight it in the title
    $displayTitle = $title;
    if ($accent) {
        $displayTitle = str_replace($accent, '<span class="accent">' . $accent . '</span>', $title);
    }
@endphp

<div {{ $attributes->merge(['class' => 'tx-section-header ' . ($isCentered ? 'centered' : '')]) }}>
    @if($eyebrow)
        <span class="tx-section-eyebrow">{{ $eyebrow }}</span>
    @endif
    
    <h2 class="tx-section-title">{!! $displayTitle !!}</h2>
    
    @if($subtitle)
        <p class="tx-section-subtitle">{{ $subtitle }}</p>
    @endif
</div>
