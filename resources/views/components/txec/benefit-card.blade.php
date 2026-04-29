@props([
    'title',
    'desc',
    'color' => 'blue' // red or blue
])

<div {{ $attributes->merge(['class' => 'tx-benefit-card']) }}>
    <div class="tx-benefit-icon {{ $color }}">
        {{ $slot }}
    </div>
    <h3 class="tx-benefit-title">{{ $title }}</h3>
    <p class="tx-benefit-desc">{{ $desc }}</p>
</div>
