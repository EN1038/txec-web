@props([
    'step',
    'title',
    'icon' => null
])

@php
    $stepVal = (string)$step;
    $chipClass = match($stepVal) {
        'base' => 'base-chip',
        '1' => 'chip-s1',
        '2' => 'chip-s2',
        '3' => 'chip-s3',
        default => ''
    };
@endphp

<div {{ $attributes->merge(['class' => "step-chip $chipClass"]) }}>
    <span class="step-num">{{ $icon ?? $step }}</span>
    {{ $title }}
</div>
