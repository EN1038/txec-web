@props([
    'title',
    'desc',
    'color' => 'blue'
])

@php
    $colorClass = match($color) {
        'blue' => 'vi-blue',
        'green' => 'vi-green',
        'orange' => 'vi-orange',
        default => 'vi-blue'
    };
@endphp

<div class="value-card">
    <div class="value-icon {{ $colorClass }}">
        {{ $icon ?? '' }}
    </div>
    <div class="value-title">{{ $title }}</div>
    <div class="value-desc">{{ $desc }}</div>
</div>
